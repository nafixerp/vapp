<?php
/**
 * Simple Router
 */
class Router
{
    private $routes = [];

    public function get($path, $handler)
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, $handler)
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch($route, $method)
    {
        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {
            $regex = $this->patternToRegex($pattern);
            if (preg_match($regex, $route, $matches)) {
                array_shift($matches);
                $this->callHandler($handler, $matches);
                return;
            }
        }
        http_response_code(404);
        View::render('layouts/error', ['code' => 404, 'message' => 'Page Not Found']);
    }

    private function patternToRegex($pattern)
    {
        $regex = preg_replace('/\{(\w+)\}/', '([^/]+)', $pattern);
        return '#^' . $regex . '$#';
    }

    private function callHandler($handler, $params)
    {
        [$controller, $method] = explode('@', $handler);
        $controllerFile = __DIR__ . '/../controllers/' . $controller . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(500);
            echo "Controller not found: {$controller}";
            return;
        }
        require_once $controllerFile;
        $instance = new $controller();
        call_user_func_array([$instance, $method], $params);
    }
}
