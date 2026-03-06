<?php
/**
 * API Router - RESTful endpoints for mobile app
 */

$apiRoute = substr($route, 4); // Remove 'api/' prefix

// API Authentication via token (simple session-based for now)
$publicRoutes = ['login'];
$isPublic = in_array($apiRoute, $publicRoutes);

if (!$isPublic && !Auth::check()) {
    Response::error('Unauthorized', 401);
}

switch ($apiRoute) {
    case 'login':
        if ($method !== 'POST') Response::error('Method not allowed', 405);
        $input = json_decode(file_get_contents('php://input'), true);
        $email = Validator::sanitize($input['email'] ?? '');
        $password = $input['password'] ?? '';
        if (Auth::attempt($email, $password)) {
            $user = Auth::user();
            Response::success(['user' => $user, 'token' => session_id()]);
        } else {
            Response::error('Invalid credentials', 401);
        }
        break;

    case 'user/profile':
        $user = Database::fetch("SELECT id, name, email, phone, address, role FROM users WHERE id = ?", [Auth::id()]);
        Response::success($user);
        break;

    case 'user/kuris':
        $kuris = Database::fetchAll(
            "SELECT km.*, k.name, k.kuri_code, k.total_amount, k.monthly_installment, k.status as kuri_status
             FROM kuri_members km JOIN kuris k ON km.kuri_id = k.id
             WHERE km.user_id = ? AND km.status != 'withdrawn'",
            [Auth::id()]
        );
        Response::success($kuris);
        break;

    case 'user/payments':
        $payments = Database::fetchAll(
            "SELECT p.*, k.name as kuri_name FROM payments p
             JOIN kuri_members km ON p.kuri_member_id = km.id
             JOIN kuris k ON p.kuri_id = k.id
             WHERE km.user_id = ? ORDER BY p.payment_date DESC LIMIT 50",
            [Auth::id()]
        );
        Response::success($payments);
        break;

    case 'user/notifications':
        require_once __DIR__ . '/../services/NotificationService.php';
        $notifications = NotificationService::getUserNotifications(Auth::id());
        Response::success($notifications);
        break;

    case 'user/notifications/read':
        if ($method !== 'POST') Response::error('Method not allowed', 405);
        require_once __DIR__ . '/../services/NotificationService.php';
        NotificationService::markAllRead(Auth::id());
        Response::success(null, 'All notifications marked as read');
        break;

    case 'dashboard/stats':
        if (!Auth::isAdmin()) Response::error('Forbidden', 403);
        $stats = [
            'total_kuris' => Database::fetch("SELECT COUNT(*) as cnt FROM kuris")['cnt'],
            'total_members' => Database::fetch("SELECT COUNT(*) as cnt FROM users WHERE role = 'user'")['cnt'],
            'total_collection' => Database::fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'paid' AND payment_type = 'installment'")['total'],
            'pending_payments' => Database::fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status IN ('pending', 'overdue')")['total'],
        ];
        Response::success($stats);
        break;

    default:
        Response::error('Endpoint not found', 404);
}
