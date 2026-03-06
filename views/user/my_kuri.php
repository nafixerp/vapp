<?php if (empty($kuris)): ?>
    <div class="card mobile-card"><div class="card-body text-center text-muted py-4">You are not a member of any kuri yet</div></div>
<?php endif; ?>

<?php foreach ($kuris as $k): ?>
<a href="<?= View::url("user/kuri/{$k['kuri_id']}") ?>" class="card mobile-card text-decoration-none">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <div class="fw-bold text-dark"><?= htmlspecialchars($k['name']) ?></div>
                <small class="text-muted"><?= htmlspecialchars($k['kuri_code']) ?></small>
            </div>
            <span class="badge bg-<?= $k['status'] === 'active' ? 'success' : ($k['status'] === 'won' ? 'primary' : 'secondary') ?>">
                <?= ucfirst($k['member_status']) ?>
            </span>
        </div>
        <div class="row g-2 text-center mt-2">
            <div class="col-4">
                <div class="small text-muted">Total</div>
                <div class="fw-semibold small"><?= View::formatCurrency($k['total_amount']) ?></div>
            </div>
            <div class="col-4">
                <div class="small text-muted">Installment</div>
                <div class="fw-semibold small"><?= View::formatCurrency($k['monthly_installment']) ?></div>
            </div>
            <div class="col-4">
                <div class="small text-muted">Ticket</div>
                <div class="fw-semibold small">#<?= $k['ticket_number'] ?></div>
            </div>
        </div>
    </div>
</a>
<?php endforeach; ?>
