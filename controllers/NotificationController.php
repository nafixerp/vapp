<?php
/**
 * Admin - Notification Controller
 */
class NotificationController
{
    public function __construct()
    {
        Auth::requireAdmin();
        require_once __DIR__ . '/../services/NotificationService.php';
    }

    public function index()
    {
        $notifications = Database::fetchAll(
            "SELECT n.*, u.name as user_name
             FROM notifications n
             JOIN users u ON n.user_id = u.id
             ORDER BY n.created_at DESC
             LIMIT 100"
        );

        View::adminLayout('admin/notifications/index', [
            'notifications' => $notifications,
            'pageTitle' => 'Notifications',
        ]);
    }

    public function sendReminder()
    {
        CSRF::verify();
        $type = $_POST['type'] ?? 'payment_due';

        if ($type === 'payment_due') {
            // Send payment due reminders to all pending payments
            $pendingPayments = Database::fetchAll(
                "SELECT p.*, km.id as member_id FROM payments p
                 JOIN kuri_members km ON p.kuri_member_id = km.id
                 WHERE p.status IN ('pending', 'overdue')"
            );

            $count = 0;
            foreach ($pendingPayments as $payment) {
                NotificationService::sendPaymentReminder($payment['member_id'], $payment['amount'], $payment['due_date']);
                $count++;
            }
            View::flash('success', "{$count} payment reminders sent.");
        }

        Response::redirect('admin/notifications');
    }
}
