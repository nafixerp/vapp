<!-- Welcome -->
<div class="card mobile-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="card-body">
        <h5 class="mb-1">Welcome, <?= htmlspecialchars(Auth::user()['name']) ?></h5>
        <p class="mb-2 opacity-75">Your kuri overview</p>
        <div class="d-flex justify-content-between">
            <div>
                <div class="opacity-75 small">Total Paid</div>
                <div class="amount-large"><?= View::formatCurrency($totalPaid) ?></div>
            </div>
            <div class="text-end">
                <div class="opacity-75 small">Active Kuris</div>
                <div class="amount-large"><?= count($myKuris) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Payments -->
<?php if (!empty($pendingPayments)): ?>
<h6 class="fw-bold mb-2">Due Payments</h6>
<?php foreach ($pendingPayments as $p): ?>
<div class="card mobile-card">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <div class="fw-semibold"><?= htmlspecialchars($p['kuri_name']) ?></div>
            <small class="text-muted"><?= $p['due_date'] ? 'Due: ' . View::formatDate($p['due_date']) : 'Payment pending' ?></small>
        </div>
        <div class="text-end">
            <div class="fw-bold text-danger"><?= View::formatCurrency($p['amount']) ?></div>
            <a href="<?= View::url("user/pay/{$p['kuri_id']}") ?>" class="btn btn-sm btn-primary mt-1">Pay Now</a>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- My Kuris -->
<h6 class="fw-bold mb-2 mt-3">My Kuris</h6>
<?php if (empty($myKuris)): ?>
    <div class="card mobile-card"><div class="card-body text-center text-muted">No kuri memberships yet</div></div>
<?php endif; ?>
<?php foreach ($myKuris as $k): ?>
<a href="<?= View::url("user/kuri/{$k['kuri_id']}") ?>" class="card mobile-card text-decoration-none">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-bold text-dark"><?= htmlspecialchars($k['name']) ?></div>
                <small class="text-muted"><?= htmlspecialchars($k['kuri_code']) ?> | Ticket #<?= $k['ticket_number'] ?></small>
            </div>
            <span class="badge bg-<?= $k['kuri_status'] === 'active' ? 'success' : 'secondary' ?>"><?= ucfirst($k['kuri_status']) ?></span>
        </div>
        <div class="d-flex justify-content-between mt-2">
            <small class="text-muted">Installment: <?= View::formatCurrency($k['monthly_installment']) ?></small>
            <small class="text-muted">Total: <?= View::formatCurrency($k['total_amount']) ?></small>
        </div>
    </div>
</a>
<?php endforeach; ?>

<!-- Quick Links -->
<div class="row g-2 mt-3">
    <div class="col-6">
        <a href="<?= View::url('user/meetings') ?>" class="card mobile-card text-decoration-none">
            <div class="card-body text-center py-3">
                <i class="bi bi-calendar-event fs-3 text-primary"></i>
                <div class="small fw-semibold text-dark mt-1">Meetings</div>
            </div>
        </a>
    </div>
    <div class="col-6">
        <a href="<?= View::url('user/announcements') ?>" class="card mobile-card text-decoration-none">
            <div class="card-body text-center py-3">
                <i class="bi bi-megaphone fs-3 text-warning"></i>
                <div class="small fw-semibold text-dark mt-1">Announcements</div>
            </div>
        </a>
    </div>
</div>
