<?php
/**
 * Admin Dashboard Controller
 */
class AdminController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function dashboard()
    {
        $stats = [
            'total_kuris' => Database::fetch("SELECT COUNT(*) as cnt FROM kuris")['cnt'],
            'active_kuris' => Database::fetch("SELECT COUNT(*) as cnt FROM kuris WHERE status = 'active'")['cnt'],
            'total_members' => Database::fetch("SELECT COUNT(*) as cnt FROM users WHERE role = 'user'")['cnt'],
            'total_collection' => Database::fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'paid' AND payment_type = 'installment'")['total'],
            'pending_payments' => Database::fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status IN ('pending', 'overdue')")['total'],
            'pending_count' => Database::fetch("SELECT COUNT(*) as cnt FROM payments WHERE status IN ('pending', 'overdue')")['cnt'],
        ];

        // Profit/Loss
        require_once __DIR__ . '/../services/AccountingService.php';
        $profitLoss = AccountingService::getProfitLoss(date('Y-01-01'), date('Y-12-31'));
        $stats['net_profit'] = $profitLoss['net_profit'];

        // Recent payments
        $recentPayments = Database::fetchAll(
            "SELECT p.*, u.name as member_name, k.name as kuri_name
             FROM payments p
             JOIN kuri_members km ON p.kuri_member_id = km.id
             JOIN users u ON km.user_id = u.id
             JOIN kuris k ON p.kuri_id = k.id
             ORDER BY p.created_at DESC LIMIT 10"
        );

        // Upcoming meetings
        $upcomingMeetings = Database::fetchAll(
            "SELECT m.*, k.name as kuri_name FROM meetings m
             LEFT JOIN kuris k ON m.kuri_id = k.id
             WHERE m.meeting_date >= NOW() AND m.status = 'scheduled'
             ORDER BY m.meeting_date ASC LIMIT 5"
        );

        View::adminLayout('admin/dashboard', [
            'stats' => $stats,
            'recentPayments' => $recentPayments,
            'upcomingMeetings' => $upcomingMeetings,
            'pageTitle' => 'Dashboard',
        ]);
    }
}
