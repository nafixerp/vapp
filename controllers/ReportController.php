<?php
/**
 * Admin - Reports Controller
 */
class ReportController
{
    public function __construct()
    {
        Auth::requireAdmin();
        require_once __DIR__ . '/../services/AccountingService.php';
    }

    public function index()
    {
        View::adminLayout('admin/reports/index', ['pageTitle' => 'Reports']);
    }

    public function daily()
    {
        $date = $_GET['date'] ?? date('Y-m-d');

        $collections = Database::fetchAll(
            "SELECT p.*, u.name as member_name, k.name as kuri_name
             FROM payments p
             JOIN kuri_members km ON p.kuri_member_id = km.id
             JOIN users u ON km.user_id = u.id
             JOIN kuris k ON p.kuri_id = k.id
             WHERE p.payment_date = ? AND p.status = 'paid'
             ORDER BY p.created_at",
            [$date]
        );

        $totals = Database::fetch(
            "SELECT
                COALESCE(SUM(CASE WHEN payment_type = 'installment' THEN amount ELSE 0 END), 0) as total_collected,
                COALESCE(SUM(CASE WHEN payment_type = 'prize_payout' THEN amount ELSE 0 END), 0) as total_payout,
                COALESCE(SUM(CASE WHEN payment_type = 'refund' THEN amount ELSE 0 END), 0) as total_refund,
                COUNT(*) as total_transactions
             FROM payments WHERE payment_date = ? AND status = 'paid'",
            [$date]
        );

        View::adminLayout('admin/reports/daily', [
            'date' => $date,
            'collections' => $collections,
            'totals' => $totals,
            'pageTitle' => 'Daily Report - ' . date('d M Y', strtotime($date)),
        ]);
    }

    public function monthly()
    {
        $month = $_GET['month'] ?? date('Y-m');
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        $summary = Database::fetch(
            "SELECT
                COALESCE(SUM(CASE WHEN payment_type = 'installment' AND status = 'paid' THEN amount ELSE 0 END), 0) as collected,
                COALESCE(SUM(CASE WHEN payment_type = 'prize_payout' AND status = 'paid' THEN amount ELSE 0 END), 0) as payouts,
                COALESCE(SUM(CASE WHEN status IN ('pending', 'overdue') THEN amount ELSE 0 END), 0) as pending,
                COUNT(CASE WHEN status = 'paid' THEN 1 END) as paid_count,
                COUNT(CASE WHEN status IN ('pending', 'overdue') THEN 1 END) as pending_count
             FROM payments WHERE payment_date BETWEEN ? AND ?",
            [$startDate, $endDate]
        );

        $kuriWise = Database::fetchAll(
            "SELECT k.name as kuri_name,
                    COALESCE(SUM(CASE WHEN p.status = 'paid' AND p.payment_type = 'installment' THEN p.amount ELSE 0 END), 0) as collected,
                    COALESCE(SUM(CASE WHEN p.status IN ('pending','overdue') THEN p.amount ELSE 0 END), 0) as pending
             FROM kuris k
             LEFT JOIN payments p ON k.id = p.kuri_id AND p.payment_date BETWEEN ? AND ?
             WHERE k.status = 'active'
             GROUP BY k.id, k.name",
            [$startDate, $endDate]
        );

        View::adminLayout('admin/reports/monthly', [
            'month' => $month,
            'summary' => $summary,
            'kuriWise' => $kuriWise,
            'pageTitle' => 'Monthly Report - ' . date('F Y', strtotime($startDate)),
        ]);
    }

    public function profitLoss()
    {
        $startDate = $_GET['start_date'] ?? date('Y-01-01');
        $endDate = $_GET['end_date'] ?? date('Y-12-31');

        $profitLoss = AccountingService::getProfitLoss($startDate, $endDate);
        $trialBalance = AccountingService::getTrialBalance();

        View::adminLayout('admin/reports/profit_loss', [
            'profitLoss' => $profitLoss,
            'trialBalance' => $trialBalance,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'pageTitle' => 'Profit & Loss Statement',
        ]);
    }

    public function kuriReport($kuriId)
    {
        $kuri = Database::fetch("SELECT * FROM kuris WHERE id = ?", [$kuriId]);
        if (!$kuri) {
            Response::redirect('admin/reports');
            return;
        }

        $members = Database::fetchAll(
            "SELECT km.*, u.name,
                    COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.kuri_member_id = km.id AND p.status = 'paid' AND p.payment_type = 'installment'), 0) as total_paid,
                    COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.kuri_member_id = km.id AND p.status IN ('pending','overdue')), 0) as total_pending
             FROM kuri_members km
             JOIN users u ON km.user_id = u.id
             WHERE km.kuri_id = ?
             ORDER BY km.ticket_number",
            [$kuriId]
        );

        $totalCollected = Database::fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE kuri_id = ? AND status = 'paid' AND payment_type = 'installment'",
            [$kuriId]
        )['total'];

        $totalPayout = Database::fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE kuri_id = ? AND status = 'paid' AND payment_type = 'prize_payout'",
            [$kuriId]
        )['total'];

        View::adminLayout('admin/reports/kuri_report', [
            'kuri' => $kuri,
            'members' => $members,
            'totalCollected' => $totalCollected,
            'totalPayout' => $totalPayout,
            'pageTitle' => 'Kuri Report - ' . $kuri['name'],
        ]);
    }

    public function export($type)
    {
        // CSV export
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="report_' . $type . '_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        switch ($type) {
            case 'payments':
                fputcsv($output, ['Date', 'Member', 'Kuri', 'Amount', 'Type', 'Method', 'Status', 'Receipt']);
                $payments = Database::fetchAll(
                    "SELECT p.*, u.name as member_name, k.name as kuri_name
                     FROM payments p
                     JOIN kuri_members km ON p.kuri_member_id = km.id
                     JOIN users u ON km.user_id = u.id
                     JOIN kuris k ON p.kuri_id = k.id
                     ORDER BY p.payment_date DESC"
                );
                foreach ($payments as $p) {
                    fputcsv($output, [$p['payment_date'], $p['member_name'], $p['kuri_name'], $p['amount'], $p['payment_type'], $p['payment_method'], $p['status'], $p['receipt_number']]);
                }
                break;

            case 'members':
                fputcsv($output, ['Name', 'Email', 'Phone', 'Status', 'Joined']);
                $users = Database::fetchAll("SELECT * FROM users WHERE role = 'user' ORDER BY name");
                foreach ($users as $u) {
                    fputcsv($output, [$u['name'], $u['email'], $u['phone'], $u['status'], $u['created_at']]);
                }
                break;

            case 'ledger':
                fputcsv($output, ['Date', 'Entry#', 'Account', 'Description', 'Debit', 'Credit']);
                $items = Database::fetchAll(
                    "SELECT je.entry_date, je.entry_number, a.account_name, ji.description, ji.debit, ji.credit
                     FROM journal_items ji
                     JOIN journal_entries je ON ji.journal_entry_id = je.id
                     JOIN accounts a ON ji.account_id = a.id
                     ORDER BY je.entry_date DESC"
                );
                foreach ($items as $item) {
                    fputcsv($output, [$item['entry_date'], $item['entry_number'], $item['account_name'], $item['description'], $item['debit'], $item['credit']]);
                }
                break;
        }

        fclose($output);
        exit;
    }
}
