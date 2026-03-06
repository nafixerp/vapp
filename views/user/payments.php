<?php if (empty($payments)): ?>
    <div class="card mobile-card"><div class="card-body text-center text-muted py-4">No payment history</div></div>
<?php endif; ?>

<?php foreach ($payments as $p): ?>
<div class="card mobile-card">
    <div class="card-body py-2">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-semibold"><?= htmlspecialchars($p['kuri_name']) ?></div>
                <small class="text-muted"><?= ucfirst(str_replace('_', ' ', $p['payment_type'])) ?> | <?= ucfirst(str_replace('_', ' ', $p['payment_method'])) ?></small>
            </div>
            <div class="text-end">
                <div class="fw-bold <?= $p['payment_type'] === 'prize_payout' ? 'text-success' : '' ?>">
                    <?= $p['payment_type'] === 'prize_payout' ? '+' : '-' ?><?= View::formatCurrency($p['amount']) ?>
                </div>
                <span class="badge bg-<?= $p['status'] === 'paid' ? 'success' : ($p['status'] === 'overdue' ? 'danger' : 'warning') ?>" style="font-size:.65rem">
                    <?= ucfirst($p['status']) ?>
                </span>
            </div>
        </div>
        <div class="d-flex justify-content-between mt-1">
            <small class="text-muted"><?= View::formatDate($p['payment_date']) ?></small>
            <?php if ($p['receipt_number']): ?>
            <small class="text-primary"><?= htmlspecialchars($p['receipt_number']) ?></small>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
