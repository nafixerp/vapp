<div class="card mobile-card" style="background: linear-gradient(135deg, #00b894 0%, #00cec9 100%); color: white;">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <div>
                <div class="opacity-75 small">Total Paid</div>
                <div class="amount-large"><?= View::formatCurrency($totalPaid) ?></div>
            </div>
            <div class="text-end">
                <div class="opacity-75 small">Prize Received</div>
                <div class="amount-large"><?= View::formatCurrency($totalReceived) ?></div>
            </div>
        </div>
        <div class="text-center mt-2">
            <div class="opacity-75 small">Net Balance</div>
            <div class="fw-bold fs-5"><?= View::formatCurrency($totalReceived - $totalPaid) ?></div>
        </div>
    </div>
</div>

<h6 class="fw-bold mb-2">Transaction History</h6>
<?php if (empty($payments)): ?>
    <div class="card mobile-card"><div class="card-body text-center text-muted">No transactions</div></div>
<?php endif; ?>

<?php
$runningBalance = 0;
foreach ($payments as $p):
    if ($p['payment_type'] === 'installment' && $p['status'] === 'paid') {
        $runningBalance -= $p['amount'];
    } elseif ($p['payment_type'] === 'prize_payout' && $p['status'] === 'paid') {
        $runningBalance += $p['amount'];
    }
?>
<div class="card mobile-card">
    <div class="card-body py-2">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-semibold small"><?= htmlspecialchars($p['kuri_name']) ?></div>
                <small class="text-muted"><?= View::formatDate($p['payment_date']) ?> | <?= ucfirst(str_replace('_', ' ', $p['payment_type'])) ?></small>
            </div>
            <div class="text-end">
                <div class="fw-bold <?= $p['payment_type'] === 'prize_payout' ? 'text-success' : 'text-danger' ?>">
                    <?= $p['payment_type'] === 'prize_payout' ? '+' : '-' ?><?= View::formatCurrency($p['amount']) ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
