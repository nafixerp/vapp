<div class="card mobile-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="card-body">
        <h5 class="mb-1"><?= htmlspecialchars($membership['name']) ?></h5>
        <small class="opacity-75"><?= htmlspecialchars($membership['kuri_code']) ?> | Ticket #<?= $membership['ticket_number'] ?></small>
        <div class="row mt-3 text-center">
            <div class="col-4">
                <div class="opacity-75 small">Total</div>
                <div class="fw-bold"><?= View::formatCurrency($membership['total_amount']) ?></div>
            </div>
            <div class="col-4">
                <div class="opacity-75 small">Installment</div>
                <div class="fw-bold"><?= View::formatCurrency($membership['monthly_installment']) ?></div>
            </div>
            <div class="col-4">
                <div class="opacity-75 small">Commission</div>
                <div class="fw-bold"><?= $membership['commission_percent'] ?>%</div>
            </div>
        </div>
    </div>
</div>

<div class="text-center mb-3">
    <a href="<?= View::url("user/pay/{$membership['kuri_id']}") ?>" class="btn btn-primary"><i class="bi bi-cash"></i> Pay Installment</a>
</div>

<!-- Payment History -->
<h6 class="fw-bold mb-2">Payment History</h6>
<?php if (empty($payments)): ?>
    <div class="card mobile-card"><div class="card-body text-center text-muted">No payments yet</div></div>
<?php endif; ?>
<?php foreach ($payments as $p): ?>
<div class="card mobile-card">
    <div class="card-body d-flex justify-content-between align-items-center py-2">
        <div>
            <div class="fw-semibold small"><?= ucfirst(str_replace('_', ' ', $p['payment_type'])) ?></div>
            <small class="text-muted"><?= View::formatDate($p['payment_date']) ?></small>
        </div>
        <div class="text-end">
            <div class="fw-bold <?= $p['payment_type'] === 'prize_payout' ? 'text-success' : '' ?>"><?= View::formatCurrency($p['amount']) ?></div>
            <span class="badge bg-<?= $p['status'] === 'paid' ? 'success' : 'warning' ?>" style="font-size:.65rem"><?= ucfirst($p['status']) ?></span>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Draw History -->
<h6 class="fw-bold mb-2 mt-3">Draw Results</h6>
<?php foreach ($draws as $d): ?>
<div class="card mobile-card">
    <div class="card-body d-flex justify-content-between align-items-center py-2">
        <div>
            <div class="fw-semibold small">Month #<?= $d['month_number'] ?></div>
            <small class="text-muted"><?= htmlspecialchars($d['winner_name'] ?? 'N/A') ?></small>
        </div>
        <div class="text-end">
            <div class="fw-bold"><?= View::formatCurrency($d['prize_amount']) ?></div>
            <small class="text-muted"><?= View::formatDate($d['draw_date']) ?></small>
        </div>
    </div>
</div>
<?php endforeach; ?>
