<?php
/**
 * Authentication Helper
 */
class Auth
{
    public static function attempt($email, $password)
    {
        $user = Database::fetch("SELECT * FROM users WHERE email = ? AND status = 'active'", [$email]);
        if ($user && password_verify($password, $user['password'])) {
            self::setSession($user);
            self::logAudit($user['id'], 'login');
            return true;
        }
        return false;
    }

    private static function setSession($user)
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        session_regenerate_id(true);
    }

    public static function check()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function user()
    {
        if (!self::check()) return null;
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role'],
        ];
    }

    public static function id()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function isAdmin()
    {
        return self::check() && $_SESSION['user_role'] === 'admin';
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: ' . self::url('login'));
            exit;
        }
    }

    public static function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            echo 'Access Denied';
            exit;
        }
    }

    public static function logout()
    {
        if (self::check()) {
            self::logAudit(self::id(), 'logout');
        }
        session_destroy();
        header('Location: ' . self::url('login'));
        exit;
    }

    public static function url($path = '')
    {
        $appConfig = require __DIR__ . '/../config/app.php';
        return rtrim($appConfig['url'], '/') . '/' . ltrim($path, '/');
    }

    private static function logAudit($userId, $action)
    {
        Database::insert('audit_logs', [
            'user_id' => $userId,
            'action' => $action,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
        ]);
    }
}
