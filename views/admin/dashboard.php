<!-- Dashboard Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-collection"></i></div>
                <div>
                    <div class="text-muted small">Total Kuri</div>
                    <div class="fw-bold fs-5"><?= $stats['total_kuris'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-people"></i></div>
                <div>
                    <div class="text-muted small">Total Members</div>
                    <div class="fw-bold fs-5"><?= $stats['total_members'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="text-muted small">Total Collection</div>
                    <div class="fw-bold fs-5"><?= View::formatCurrency($stats['total_collection']) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <div class="text-muted small">Pending</div>
                    <div class="fw-bold fs-5"><?= View::formatCurrency($stats['pending_payments']) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Profit/Loss & Active Kuris -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <div class="text-muted small mb-1">Net Profit (This Year)</div>
                <div class="fw-bold fs-3 <?= $stats['net_profit'] >= 0 ? 'text-success' : 'text-danger' ?>">
                    <?= View::formatCurrency($stats['net_profit']) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <div class="text-muted small mb-1">Active Kuris</div>
                <div class="fw-bold fs-3 text-primary"><?= $stats['active_kuris'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <div class="text-muted small mb-1">Pending Payments</div>
                <div class="fw-bold fs-3 text-warning"><?= $stats['pending_count'] ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Recent Payments -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Payments</h6>
                <a href="<?= View::url('admin/payments') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Member</th><th>Kuri</th><th>Amount</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentPayments)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">No payments yet</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentPayments as $p): ?>
                                <tr>
                                    <td><?= htmlspecialchars($p['member_name']) ?></td>
                                    <td><small><?= htmlspecialchars($p['kuri_name']) ?></small></td>
                                    <td class="fw-semibold"><?= View::formatCurrency($p['amount']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $p['status'] === 'paid' ? 'success' : ($p['status'] === 'overdue' ? 'danger' : 'warning') ?>">
                                            <?= ucfirst($p['status']) ?>
                                        </span>
                                    </td>
                                    <td><small><?= View::formatDate($p['payment_date']) ?></small></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Meetings -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Upcoming Meetings</h6>
            </div>
            <div class="card-body">
                <?php if (empty($upcomingMeetings)): ?>
                    <p class="text-muted text-center">No upcoming meetings</p>
                <?php else: ?>
                    <?php foreach ($upcomingMeetings as $m): ?>
                    <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                        <div class="text-center">
                            <div class="fw-bold text-primary"><?= date('d', strtotime($m['meeting_date'])) ?></div>
                            <small class="text-muted"><?= date('M', strtotime($m['meeting_date'])) ?></small>
                        </div>
                        <div>
                            <div class="fw-semibold"><?= htmlspecialchars($m['title']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($m['location'] ?? '') ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
