<?php
/**
 * View Helper
 */
class View
{
    public static function render($view, $data = [])
    {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "View not found: {$view}";
        }
    }

    public static function partial($view, $data = [])
    {
        self::render('components/' . $view, $data);
    }

    public static function adminLayout($view, $data = [])
    {
        $data['content_view'] = $view;
        self::render('layouts/admin', $data);
    }

    public static function userLayout($view, $data = [])
    {
        $data['content_view'] = $view;
        self::render('layouts/user', $data);
    }

    public static function asset($path)
    {
        $appConfig = require __DIR__ . '/../config/app.php';
        return rtrim($appConfig['url'], '/') . '/assets/' . ltrim($path, '/');
    }

    public static function url($path = '')
    {
        $appConfig = require __DIR__ . '/../config/app.php';
        return rtrim($appConfig['url'], '/') . '/' . ltrim($path, '/');
    }

    public static function formatCurrency($amount)
    {
        return '₹' . number_format((float)$amount, 2);
    }

    public static function formatDate($date, $format = 'd M Y')
    {
        return date($format, strtotime($date));
    }

    public static function flash($key, $value = null)
    {
        if ($value !== null) {
            $_SESSION['flash'][$key] = $value;
        } else {
            $val = $_SESSION['flash'][$key] ?? null;
            unset($_SESSION['flash'][$key]);
            return $val;
        }
    }

    public static function old($key, $default = '')
    {
        return $_SESSION['old'][$key] ?? $default;
    }
}
