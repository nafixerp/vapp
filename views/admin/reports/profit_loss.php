<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="<?= View::url('admin/reports/profit-loss') ?>" class="d-flex gap-2 align-items-end">
            <div>
                <label class="form-label small">From</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="<?= $startDate ?>">
            </div>
            <div>
                <label class="form-label small">To</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="<?= $endDate ?>">
            </div>
            <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i> View</button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Total Income</div>
            <div class="fw-bold fs-4 text-success"><?= View::formatCurrency($profitLoss['total_income']) ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Total Expenses</div>
            <div class="fw-bold fs-4 text-danger"><?= View::formatCurrency($profitLoss['total_expenses']) ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body text-center">
            <div class="text-muted small">Net Profit/Loss</div>
            <div class="fw-bold fs-4 <?= $profitLoss['net_profit'] >= 0 ? 'text-success' : 'text-danger' ?>">
                <?= View::formatCurrency($profitLoss['net_profit']) ?>
            </div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white bg-success bg-opacity-10"><h6 class="mb-0 text-success">Income</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                        <?php foreach ($profitLoss['income'] as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['account_name']) ?></td>
                            <td class="text-end fw-semibold"><?= View::formatCurrency($item['balance']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-success fw-bold">
                            <td>Total Income</td>
                            <td class="text-end"><?= View::formatCurrency($profitLoss['total_income']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white bg-danger bg-opacity-10"><h6 class="mb-0 text-danger">Expenses</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                        <?php foreach ($profitLoss['expenses'] as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['account_name']) ?></td>
                            <td class="text-end fw-semibold"><?= View::formatCurrency($item['balance']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-danger fw-bold">
                            <td>Total Expenses</td>
                            <td class="text-end"><?= View::formatCurrency($profitLoss['total_expenses']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
