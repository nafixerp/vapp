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
            <div class="text-muted small">Members</div>
            <div class="fw-bold fs-5"><?= count($members) ?> / <?= $kuri['total_members'] ?></div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Status</div>
            <span class="badge bg-<?= $kuri['status'] === 'active' ? 'success' : 'info' ?> fs-6"><?= ucfirst($kuri['status']) ?></span>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white"><h6 class="mb-0">Kuri Details</h6></div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><td class="text-muted">Code</td><td class="fw-semibold"><?= htmlspecialchars($kuri['kuri_code']) ?></td></tr>
                    <tr><td class="text-muted">Installment</td><td><?= View::formatCurrency($kuri['monthly_installment']) ?></td></tr>
                    <tr><td class="text-muted">Commission</td><td><?= $kuri['commission_percent'] ?>%</td></tr>
                    <tr><td class="text-muted">Duration</td><td><?= $kuri['duration_months'] ?> months</td></tr>
                    <tr><td class="text-muted">Start Date</td><td><?= View::formatDate($kuri['start_date']) ?></td></tr>
                    <?php if ($kuri['end_date']): ?>
                    <tr><td class="text-muted">End Date</td><td><?= View::formatDate($kuri['end_date']) ?></td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white"><h6 class="mb-0">Draw History</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light"><tr><th>Month</th><th>Winner</th><th>Prize</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php if (empty($draws)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">No draws yet</td></tr>
                        <?php else: ?>
                            <?php foreach ($draws as $d): ?>
                            <tr>
                                <td>#<?= $d['month_number'] ?></td>
                                <td><?= htmlspecialchars($d['winner_name'] ?? 'N/A') ?></td>
                                <td><?= View::formatCurrency($d['prize_amount']) ?></td>
                                <td><small><?= View::formatDate($d['draw_date']) ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Members List -->
<div class="card mt-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Members</h6>
        <a href="<?= View::url("admin/kuri/members/{$kuri['id']}") ?>" class="btn btn-sm btn-outline-primary">Manage</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>#</th><th>Name</th><th>Phone</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= $m['ticket_number'] ?></td>
                    <td><?= htmlspecialchars($m['name']) ?></td>
                    <td><?= htmlspecialchars($m['phone']) ?></td>
                    <td><span class="badge bg-<?= $m['status'] === 'active' ? 'success' : ($m['status'] === 'won' ? 'primary' : 'secondary') ?>"><?= ucfirst($m['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
