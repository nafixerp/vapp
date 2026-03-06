<?php
/**
 * User Panel Controller (Mobile UI)
 */
class UserPanelController
{
    public function __construct()
    {
        Auth::requireLogin();
        require_once __DIR__ . '/../services/NotificationService.php';
        require_once __DIR__ . '/../services/AccountingService.php';
    }

    public function dashboard()
    {
        $userId = Auth::id();

        $myKuris = Database::fetchAll(
            "SELECT km.*, k.name, k.kuri_code, k.total_amount, k.monthly_installment, k.status as kuri_status
             FROM kuri_members km
             JOIN kuris k ON km.kuri_id = k.id
             WHERE km.user_id = ? AND km.status != 'withdrawn'",
            [$userId]
        );

        $pendingPayments = Database::fetchAll(
            "SELECT p.*, k.name as kuri_name FROM payments p
             JOIN kuris k ON p.kuri_id = k.id
             JOIN kuri_members km ON p.kuri_member_id = km.id
             WHERE km.user_id = ? AND p.status IN ('pending', 'overdue')
             ORDER BY p.due_date ASC LIMIT 5",
            [$userId]
        );

        $notificationCount = NotificationService::getUnreadCount($userId);

        $totalPaid = Database::fetch(
            "SELECT COALESCE(SUM(p.amount), 0) as total FROM payments p
             JOIN kuri_members km ON p.kuri_member_id = km.id
             WHERE km.user_id = ? AND p.status = 'paid' AND p.payment_type = 'installment'",
            [$userId]
        )['total'];

        View::userLayout('user/dashboard', [
            'myKuris' => $myKuris,
            'pendingPayments' => $pendingPayments,
            'notificationCount' => $notificationCount,
            'totalPaid' => $totalPaid,
            'pageTitle' => 'Dashboard',
        ]);
    }

    public function profile()
    {
        $user = Database::fetch("SELECT * FROM users WHERE id = ?", [Auth::id()]);
        View::userLayout('user/profile', ['user' => $user, 'pageTitle' => 'My Profile']);
    }

    public function updateProfile()
    {
        CSRF::verify();
        $data = Validator::sanitizeArray($_POST);
        $userId = Auth::id();

        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? '',
        ];

        if (!empty($data['password'])) {
            if (strlen($data['password']) < 6) {
                Response::backWithError('Password must be at least 6 characters.');
                return;
            }
            $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        Database::update('users', $updateData, 'id = ?', [$userId]);
        $_SESSION['user_name'] = $data['name'];
        View::flash('success', 'Profile updated.');
        Response::redirect('user/profile');
    }

    public function myKuri()
    {
        $kuris = Database::fetchAll(
            "SELECT km.*, k.*, km.status as member_status
             FROM kuri_members km
             JOIN kuris k ON km.kuri_id = k.id
             WHERE km.user_id = ? AND km.status != 'withdrawn'
             ORDER BY k.start_date DESC",
            [Auth::id()]
        );

        View::userLayout('user/my_kuri', ['kuris' => $kuris, 'pageTitle' => 'My Kuri']);
    }

    public function kuriDetail($kuriId)
    {
        $userId = Auth::id();
        $membership = Database::fetch(
            "SELECT km.*, k.* FROM kuri_members km
             JOIN kuris k ON km.kuri_id = k.id
             WHERE km.kuri_id = ? AND km.user_id = ?",
            [$kuriId, $userId]
        );

        if (!$membership) {
            Response::redirect('user/kuri');
            return;
        }

        $payments = Database::fetchAll(
            "SELECT * FROM payments WHERE kuri_member_id = ? ORDER BY payment_date DESC",
            [$membership['id']]
        );

        $draws = Database::fetchAll(
            "SELECT kd.*, u.name as winner_name FROM kuri_draws kd
             LEFT JOIN kuri_members km ON kd.winner_member_id = km.id
             LEFT JOIN users u ON km.user_id = u.id
             WHERE kd.kuri_id = ? ORDER BY kd.month_number",
            [$kuriId]
        );

        View::userLayout('user/kuri_detail', [
            'membership' => $membership,
            'payments' => $payments,
            'draws' => $draws,
            'pageTitle' => $membership['name'],
        ]);
    }

    public function payments()
    {
        $payments = Database::fetchAll(
            "SELECT p.*, k.name as kuri_name FROM payments p
             JOIN kuri_members km ON p.kuri_member_id = km.id
             JOIN kuris k ON p.kuri_id = k.id
             WHERE km.user_id = ?
             ORDER BY p.payment_date DESC",
            [Auth::id()]
        );

        View::userLayout('user/payments', ['payments' => $payments, 'pageTitle' => 'Payment History']);
    }

    public function payInstallment($kuriId)
    {
        $userId = Auth::id();
        $membership = Database::fetch(
            "SELECT km.*, k.name, k.monthly_installment FROM kuri_members km
             JOIN kuris k ON km.kuri_id = k.id
             WHERE km.kuri_id = ? AND km.user_id = ?",
            [$kuriId, $userId]
        );

        if (!$membership) {
            Response::redirect('user/kuri');
            return;
        }

        View::userLayout('user/pay_installment', [
            'membership' => $membership,
            'pageTitle' => 'Pay Installment',
        ]);
    }

    public function processPayment()
    {
        CSRF::verify();
        $kuriId = (int)$_POST['kuri_id'];
        $amount = (float)$_POST['amount'];
        $paymentMethod = Validator::sanitize($_POST['payment_method'] ?? 'upi');

        $userId = Auth::id();
        $membership = Database::fetch(
            "SELECT km.* FROM kuri_members km WHERE km.kuri_id = ? AND km.user_id = ?",
            [$kuriId, $userId]
        );

        if (!$membership) {
            Response::backWithError('Invalid kuri.');
            return;
        }

        $receiptNumber = 'RCP-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

        Database::beginTransaction();
        try {
            $paymentId = Database::insert('payments', [
                'kuri_id' => $kuriId,
                'kuri_member_id' => $membership['id'],
                'amount' => $amount,
                'payment_type' => 'installment',
                'payment_method' => $paymentMethod,
                'payment_date' => date('Y-m-d'),
                'reference_number' => Validator::sanitize($_POST['reference_number'] ?? ''),
                'receipt_number' => $receiptNumber,
                'status' => 'pending', // pending until admin confirms for online payments
                'notes' => 'Online payment by member',
            ]);

            AccountingService::recordInstallmentPayment($paymentId, $amount, $paymentMethod);
            Database::commit();

            View::flash('success', "Payment submitted. Receipt: {$receiptNumber}");
        } catch (Exception $e) {
            Database::rollback();
            View::flash('error', 'Payment failed. Please try again.');
        }

        Response::redirect('user/payments');
    }

    public function ledger()
    {
        $userId = Auth::id();
        $payments = Database::fetchAll(
            "SELECT p.*, k.name as kuri_name FROM payments p
             JOIN kuri_members km ON p.kuri_member_id = km.id
             JOIN kuris k ON p.kuri_id = k.id
             WHERE km.user_id = ?
             ORDER BY p.payment_date DESC",
            [$userId]
        );

        $totalPaid = 0;
        $totalReceived = 0;
        foreach ($payments as $p) {
            if ($p['payment_type'] === 'installment' && $p['status'] === 'paid') {
                $totalPaid += $p['amount'];
            } elseif ($p['payment_type'] === 'prize_payout' && $p['status'] === 'paid') {
                $totalReceived += $p['amount'];
            }
        }

        View::userLayout('user/ledger', [
            'payments' => $payments,
            'totalPaid' => $totalPaid,
            'totalReceived' => $totalReceived,
            'pageTitle' => 'My Ledger',
        ]);
    }

    public function notifications()
    {
        $userId = Auth::id();
        $notifications = NotificationService::getUserNotifications($userId, 50);
        NotificationService::markAllRead($userId);

        View::userLayout('user/notifications', [
            'notifications' => $notifications,
            'pageTitle' => 'Notifications',
        ]);
    }

    public function meetings()
    {
        $userId = Auth::id();
        $meetings = Database::fetchAll(
            "SELECT DISTINCT m.*, k.name as kuri_name FROM meetings m
             LEFT JOIN kuris k ON m.kuri_id = k.id
             LEFT JOIN kuri_members km ON m.kuri_id = km.kuri_id
             WHERE (km.user_id = ? OR m.kuri_id IS NULL) AND m.status != 'cancelled'
             ORDER BY m.meeting_date DESC",
            [$userId]
        );

        View::userLayout('user/meetings', ['meetings' => $meetings, 'pageTitle' => 'Meetings']);
    }

    public function announcements()
    {
        $announcements = Database::fetchAll(
            "SELECT a.*, k.name as kuri_name FROM announcements a
             LEFT JOIN kuris k ON a.kuri_id = k.id
             WHERE a.status = 'active' AND a.target IN ('all', 'members')
             ORDER BY a.created_at DESC"
        );

        View::userLayout('user/announcements', ['announcements' => $announcements, 'pageTitle' => 'Announcements']);
    }
}
