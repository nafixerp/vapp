<?php
/**
 * Admin - Payment Controller
 */
class PaymentController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function index()
    {
        $kuriId = $_GET['kuri_id'] ?? '';
        $status = $_GET['status'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';

        $sql = "SELECT p.*, u.name as member_name, k.name as kuri_name
                FROM payments p
                JOIN kuri_members km ON p.kuri_member_id = km.id
                JOIN users u ON km.user_id = u.id
                JOIN kuris k ON p.kuri_id = k.id
                WHERE 1=1";
        $params = [];

        if ($kuriId) {
            $sql .= " AND p.kuri_id = ?";
            $params[] = $kuriId;
        }
        if ($status) {
            $sql .= " AND p.status = ?";
            $params[] = $status;
        }
        if ($dateFrom) {
            $sql .= " AND p.payment_date >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $sql .= " AND p.payment_date <= ?";
            $params[] = $dateTo;
        }

        $sql .= " ORDER BY p.created_at DESC";
        $payments = Database::fetchAll($sql, $params);

        $kuris = Database::fetchAll("SELECT id, name FROM kuris ORDER BY name");

        View::adminLayout('admin/payments/index', [
            'payments' => $payments,
            'kuris' => $kuris,
            'filters' => compact('kuriId', 'status', 'dateFrom', 'dateTo'),
            'pageTitle' => 'Payment Management',
        ]);
    }

    public function collect($kuriId)
    {
        $kuri = Database::fetch("SELECT * FROM kuris WHERE id = ?", [$kuriId]);
        $members = Database::fetchAll(
            "SELECT km.*, u.name, u.phone FROM kuri_members km
             JOIN users u ON km.user_id = u.id
             WHERE km.kuri_id = ? AND km.status IN ('active', 'won')
             ORDER BY km.ticket_number",
            [$kuriId]
        );

        View::adminLayout('admin/payments/collect', [
            'kuri' => $kuri,
            'members' => $members,
            'pageTitle' => 'Collect Payment - ' . $kuri['name'],
        ]);
    }

    public function store()
    {
        CSRF::verify();
        require_once __DIR__ . '/../services/AccountingService.php';

        $kuriId = (int)$_POST['kuri_id'];
        $memberId = (int)$_POST['kuri_member_id'];
        $amount = (float)$_POST['amount'];
        $paymentMethod = Validator::sanitize($_POST['payment_method'] ?? 'cash');

        $receiptNumber = 'RCP-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

        Database::beginTransaction();
        try {
            $paymentId = Database::insert('payments', [
                'kuri_id' => $kuriId,
                'kuri_member_id' => $memberId,
                'amount' => $amount,
                'payment_type' => 'installment',
                'payment_method' => $paymentMethod,
                'payment_date' => date('Y-m-d'),
                'due_date' => $_POST['due_date'] ?? null,
                'reference_number' => Validator::sanitize($_POST['reference_number'] ?? ''),
                'receipt_number' => $receiptNumber,
                'status' => 'paid',
                'notes' => Validator::sanitize($_POST['notes'] ?? ''),
                'collected_by' => Auth::id(),
            ]);

            // Create accounting entry
            AccountingService::recordInstallmentPayment($paymentId, $amount, $paymentMethod);

            Database::commit();
            View::flash('success', "Payment collected. Receipt: {$receiptNumber}");
        } catch (Exception $e) {
            Database::rollback();
            View::flash('error', 'Error recording payment: ' . $e->getMessage());
        }

        Response::redirect("admin/payments?kuri_id={$kuriId}");
    }

    public function dues()
    {
        $dues = Database::fetchAll(
            "SELECT p.*, u.name as member_name, u.phone, k.name as kuri_name
             FROM payments p
             JOIN kuri_members km ON p.kuri_member_id = km.id
             JOIN users u ON km.user_id = u.id
             JOIN kuris k ON p.kuri_id = k.id
             WHERE p.status IN ('pending', 'overdue')
             ORDER BY p.due_date ASC"
        );

        View::adminLayout('admin/payments/dues', [
            'dues' => $dues,
            'pageTitle' => 'Payment Dues',
        ]);
    }

    public function refund()
    {
        CSRF::verify();
        require_once __DIR__ . '/../services/AccountingService.php';

        $paymentId = (int)$_POST['payment_id'];
        $amount = (float)$_POST['refund_amount'];

        Database::beginTransaction();
        try {
            Database::update('payments', ['status' => 'refunded'], 'id = ?', [$paymentId]);
            AccountingService::recordRefund($paymentId, $amount);
            Database::commit();
            View::flash('success', 'Refund processed successfully.');
        } catch (Exception $e) {
            Database::rollback();
            View::flash('error', 'Error processing refund: ' . $e->getMessage());
        }

        Response::redirect('admin/payments');
    }
}
