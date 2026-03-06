<?php
/**
 * Admin - Kuri Draw / Auction Controller
 */
class KuriDrawController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function index($kuriId)
    {
        $kuri = Database::fetch("SELECT * FROM kuris WHERE id = ?", [$kuriId]);
        if (!$kuri) {
            Response::redirect('admin/kuri');
            return;
        }

        $draws = Database::fetchAll(
            "SELECT kd.*, u.name as winner_name
             FROM kuri_draws kd
             LEFT JOIN kuri_members km ON kd.winner_member_id = km.id
             LEFT JOIN users u ON km.user_id = u.id
             WHERE kd.kuri_id = ?
             ORDER BY kd.month_number",
            [$kuriId]
        );

        $eligibleMembers = Database::fetchAll(
            "SELECT km.*, u.name FROM kuri_members km
             JOIN users u ON km.user_id = u.id
             WHERE km.kuri_id = ? AND km.status = 'active'",
            [$kuriId]
        );

        $nextMonth = Database::fetch(
            "SELECT COALESCE(MAX(month_number), 0) + 1 as next FROM kuri_draws WHERE kuri_id = ?",
            [$kuriId]
        )['next'];

        View::adminLayout('admin/kuri/draw', [
            'kuri' => $kuri,
            'draws' => $draws,
            'eligibleMembers' => $eligibleMembers,
            'nextMonth' => $nextMonth,
            'pageTitle' => 'Kuri Draw - ' . $kuri['name'],
        ]);
    }

    public function conduct()
    {
        CSRF::verify();
        require_once __DIR__ . '/../services/AccountingService.php';
        require_once __DIR__ . '/../services/NotificationService.php';

        $kuriId = (int)$_POST['kuri_id'];
        $winnerMemberId = (int)$_POST['winner_member_id'];
        $monthNumber = (int)$_POST['month_number'];
        $prizeAmount = (float)$_POST['prize_amount'];

        $kuri = Database::fetch("SELECT * FROM kuris WHERE id = ?", [$kuriId]);
        $commissionAmount = $prizeAmount * ($kuri['commission_percent'] / 100);
        $netPrize = $prizeAmount - $commissionAmount;
        $dividendPerMember = $commissionAmount / $kuri['total_members'];

        Database::beginTransaction();
        try {
            // Create draw record
            $drawId = Database::insert('kuri_draws', [
                'kuri_id' => $kuriId,
                'month_number' => $monthNumber,
                'draw_date' => date('Y-m-d'),
                'winner_member_id' => $winnerMemberId,
                'prize_amount' => $netPrize,
                'commission_amount' => $commissionAmount,
                'dividend_per_member' => $dividendPerMember,
                'draw_method' => $_POST['draw_method'] ?? 'auction',
                'lowest_bid' => $_POST['lowest_bid'] ?? $prizeAmount,
                'status' => 'completed',
                'notes' => Validator::sanitize($_POST['notes'] ?? ''),
            ]);

            // Update winner status
            Database::update('kuri_members', ['status' => 'won'], 'id = ?', [$winnerMemberId]);

            // Create prize payout payment
            Database::insert('payments', [
                'kuri_id' => $kuriId,
                'kuri_member_id' => $winnerMemberId,
                'draw_id' => $drawId,
                'amount' => $netPrize,
                'payment_type' => 'prize_payout',
                'payment_method' => 'bank_transfer',
                'payment_date' => date('Y-m-d'),
                'status' => 'paid',
                'notes' => "Prize payout for month {$monthNumber}",
                'collected_by' => Auth::id(),
            ]);

            // Accounting entries
            AccountingService::recordPrizePayout($drawId, $netPrize);
            AccountingService::recordCommission($drawId, $commissionAmount);

            // Send notifications
            NotificationService::sendAuctionResult($drawId);

            Database::commit();
            View::flash('success', 'Draw conducted successfully. Prize: ₹' . number_format($netPrize, 2));
        } catch (Exception $e) {
            Database::rollback();
            View::flash('error', 'Error conducting draw: ' . $e->getMessage());
        }

        Response::redirect("admin/kuri/draw/{$kuriId}");
    }
}
