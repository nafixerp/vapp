<?php
/**
 * Response Helper
 */
class Response
{
    public static function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function success($data = null, $message = 'Success')
    {
        self::json(['status' => 'success', 'message' => $message, 'data' => $data]);
    }

    public static function error($message = 'Error', $statusCode = 400)
    {
        self::json(['status' => 'error', 'message' => $message], $statusCode);
    }

    public static function redirect($path)
    {
        header('Location: ' . View::url($path));
        exit;
    }

    public static function back()
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? View::url('');
        header('Location: ' . $referer);
        exit;
    }

    public static function backWithError($message)
    {
        View::flash('error', $message);
        $_SESSION['old'] = $_POST;
        self::back();
    }

    public static function backWithSuccess($message)
    {
        View::flash('success', $message);
        self::back();
    }
}
