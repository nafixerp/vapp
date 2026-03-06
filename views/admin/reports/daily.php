<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="<?= View::url('admin/reports/daily') ?>" class="d-flex gap-2 align-items-end">
            <div>
                <label class="form-label small">Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="<?= $date ?>">
            </div>
            <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i> View</button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Collected</div>
            <div class="fw-bold fs-5 text-success"><?= View::formatCurrency($totals['total_collected']) ?></div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Payouts</div>
            <div class="fw-bold fs-5 text-danger"><?= View::formatCurrency($totals['total_payout']) ?></div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Refunds</div>
            <div class="fw-bold fs-5 text-warning"><?= View::formatCurrency($totals['total_refund']) ?></div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Transactions</div>
            <div class="fw-bold fs-5"><?= $totals['total_transactions'] ?></div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white"><h6 class="mb-0">Transactions</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Member</th><th>Kuri</th><th>Type</th><th>Method</th><th>Amount</th><th>Receipt</th></tr></thead>
            <tbody>
                <?php if (empty($collections)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No transactions on this date</td></tr>
                <?php else: ?>
                    <?php foreach ($collections as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['member_name']) ?></td>
                        <td><?= htmlspecialchars($c['kuri_name']) ?></td>
                        <td><?= ucfirst(str_replace('_', ' ', $c['payment_type'])) ?></td>
                        <td><?= ucfirst(str_replace('_', ' ', $c['payment_method'])) ?></td>
                        <td class="fw-semibold"><?= View::formatCurrency($c['amount']) ?></td>
                        <td><small><?= htmlspecialchars($c['receipt_number'] ?? '-') ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
