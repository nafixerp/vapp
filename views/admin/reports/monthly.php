<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="<?= View::url('admin/reports/monthly') ?>" class="d-flex gap-2 align-items-end">
            <div>
                <label class="form-label small">Month</label>
                <input type="month" name="month" class="form-control form-control-sm" value="<?= $month ?>">
            </div>
            <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i> View</button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Collected (<?= $summary['paid_count'] ?> payments)</div>
            <div class="fw-bold fs-4 text-success"><?= View::formatCurrency($summary['collected']) ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Payouts</div>
            <div class="fw-bold fs-4 text-danger"><?= View::formatCurrency($summary['payouts']) ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Pending (<?= $summary['pending_count'] ?> payments)</div>
            <div class="fw-bold fs-4 text-warning"><?= View::formatCurrency($summary['pending']) ?></div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white"><h6 class="mb-0">Kuri-wise Summary</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Kuri</th><th class="text-end">Collected</th><th class="text-end">Pending</th></tr></thead>
            <tbody>
                <?php foreach ($kuriWise as $kw): ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($kw['kuri_name']) ?></td>
                    <td class="text-end text-success fw-semibold"><?= View::formatCurrency($kw['collected']) ?></td>
                    <td class="text-end text-warning"><?= View::formatCurrency($kw['pending']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
