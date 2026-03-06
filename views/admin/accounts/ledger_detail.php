<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="<?= View::url("admin/ledger/{$account['id']}") ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">From</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="<?= $startDate ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">To</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="<?= $endDate ?>">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filter</button>
            </div>
            <div class="col-md-3 text-end">
                <div class="text-muted small">Current Balance</div>
                <div class="fw-bold fs-5 <?= $balance >= 0 ? 'text-success' : 'text-danger' ?>">
                    <?= View::formatCurrency(abs($balance)) ?> <?= $balance >= 0 ? 'Dr' : 'Cr' ?>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Entry #</th><th>Description</th><th class="text-end">Debit</th><th class="text-end">Credit</th><th class="text-end">Balance</th></tr>
            </thead>
            <tbody>
                <?php
                $runningBalance = 0;
                foreach ($entries as $e):
                    $runningBalance += ($e['debit'] - $e['credit']);
                ?>
                <tr>
                    <td><small><?= View::formatDate($e['entry_date']) ?></small></td>
                    <td><small class="text-primary"><?= htmlspecialchars($e['entry_number']) ?></small></td>
                    <td><?= htmlspecialchars($e['entry_description']) ?></td>
                    <td class="text-end"><?= $e['debit'] > 0 ? View::formatCurrency($e['debit']) : '' ?></td>
                    <td class="text-end"><?= $e['credit'] > 0 ? View::formatCurrency($e['credit']) : '' ?></td>
                    <td class="text-end fw-semibold"><?= View::formatCurrency(abs($runningBalance)) ?> <?= $runningBalance >= 0 ? 'Dr' : 'Cr' ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($entries)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No entries found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
