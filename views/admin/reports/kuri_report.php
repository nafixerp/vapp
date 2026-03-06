<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Total Amount</div>
            <div class="fw-bold fs-5"><?= View::formatCurrency($kuri['total_amount']) ?></div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Collected</div>
            <div class="fw-bold fs-5 text-success"><?= View::formatCurrency($totalCollected) ?></div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Payouts</div>
            <div class="fw-bold fs-5 text-danger"><?= View::formatCurrency($totalPayout) ?></div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Commission</div>
            <div class="fw-bold fs-5"><?= $kuri['commission_percent'] ?>%</div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white"><h6 class="mb-0">Member-wise Report</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Name</th><th>Status</th><th class="text-end">Total Paid</th><th class="text-end">Pending</th></tr>
            </thead>
            <tbody>
                <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= $m['ticket_number'] ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($m['name']) ?></td>
                    <td><span class="badge bg-<?= $m['status'] === 'active' ? 'success' : ($m['status'] === 'won' ? 'primary' : 'secondary') ?>"><?= ucfirst($m['status']) ?></span></td>
                    <td class="text-end text-success fw-semibold"><?= View::formatCurrency($m['total_paid']) ?></td>
                    <td class="text-end text-warning"><?= View::formatCurrency($m['total_pending']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
