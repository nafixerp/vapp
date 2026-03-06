<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="<?= View::url('admin/payments') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Kuri</label>
                <select name="kuri_id" class="form-select form-select-sm">
                    <option value="">All Kuris</option>
                    <?php foreach ($kuris as $k): ?>
                    <option value="<?= $k['id'] ?>" <?= $filters['kuriId'] == $k['id'] ? 'selected' : '' ?>><?= htmlspecialchars($k['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="paid" <?= $filters['status'] === 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="overdue" <?= $filters['status'] === 'overdue' ? 'selected' : '' ?>>Overdue</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">From</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="<?= $filters['dateFrom'] ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small">To</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="<?= $filters['dateTo'] ?>">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filter</button>
                <a href="<?= View::url('admin/payments') ?>" class="btn btn-outline-secondary btn-sm">Clear</a>
                <?php if ($filters['kuriId']): ?>
                <a href="<?= View::url("admin/payments/collect/{$filters['kuriId']}") ?>" class="btn btn-success btn-sm"><i class="bi bi-plus"></i> Collect</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Date</th><th>Receipt</th><th>Member</th><th>Kuri</th><th>Amount</th><th>Type</th><th>Method</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No payments found</td></tr>
                    <?php else: ?>
                        <?php foreach ($payments as $p): ?>
                        <tr>
                            <td><small><?= View::formatDate($p['payment_date']) ?></small></td>
                            <td><small class="text-primary"><?= htmlspecialchars($p['receipt_number'] ?? '-') ?></small></td>
                            <td><?= htmlspecialchars($p['member_name']) ?></td>
                            <td><small><?= htmlspecialchars($p['kuri_name']) ?></small></td>
                            <td class="fw-semibold"><?= View::formatCurrency($p['amount']) ?></td>
                            <td><small><?= ucfirst(str_replace('_', ' ', $p['payment_type'])) ?></small></td>
                            <td><small><?= ucfirst(str_replace('_', ' ', $p['payment_method'])) ?></small></td>
                            <td>
                                <span class="badge bg-<?= $p['status'] === 'paid' ? 'success' : ($p['status'] === 'overdue' ? 'danger' : 'warning') ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
