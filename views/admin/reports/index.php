<div class="row g-3">
    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-day fs-1 text-primary"></i>
                <h6 class="mt-2">Daily Report</h6>
                <p class="text-muted small">View daily collection and transactions</p>
                <a href="<?= View::url('admin/reports/daily') ?>" class="btn btn-primary btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-month fs-1 text-success"></i>
                <h6 class="mt-2">Monthly Report</h6>
                <p class="text-muted small">Monthly financial summary</p>
                <a href="<?= View::url('admin/reports/monthly') ?>" class="btn btn-success btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body text-center">
                <i class="bi bi-graph-up-arrow fs-1 text-info"></i>
                <h6 class="mt-2">Profit & Loss</h6>
                <p class="text-muted small">Income and expense statement</p>
                <a href="<?= View::url('admin/reports/profit-loss') ?>" class="btn btn-info btn-sm text-white">View Report</a>
            </div>
        </div>
    </div>
</div>

<h6 class="mt-4 mb-3">Kuri Reports</h6>
<div class="row g-3">
    <?php
    $kuris = Database::fetchAll("SELECT id, name, kuri_code, status FROM kuris ORDER BY name");
    foreach ($kuris as $k):
    ?>
    <div class="col-md-3 col-6">
        <a href="<?= View::url("admin/reports/kuri/{$k['id']}") ?>" class="card stat-card text-decoration-none h-100">
            <div class="card-body">
                <h6 class="fw-bold text-dark"><?= htmlspecialchars($k['name']) ?></h6>
                <small class="text-muted"><?= htmlspecialchars($k['kuri_code']) ?></small>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<h6 class="mt-4 mb-3">Export Data</h6>
<div class="d-flex gap-2">
    <a href="<?= View::url('admin/reports/export/payments') ?>" class="btn btn-outline-primary"><i class="bi bi-download"></i> Payments CSV</a>
    <a href="<?= View::url('admin/reports/export/members') ?>" class="btn btn-outline-success"><i class="bi bi-download"></i> Members CSV</a>
    <a href="<?= View::url('admin/reports/export/ledger') ?>" class="btn btn-outline-info"><i class="bi bi-download"></i> Ledger CSV</a>
</div>
