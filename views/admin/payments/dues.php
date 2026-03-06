<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0"><?= count($dues) ?> pending payment(s)</h6>
    <form method="POST" action="<?= View::url('admin/notifications/send-reminder') ?>" class="d-inline">
        <?= CSRF::field() ?>
        <input type="hidden" name="type" value="payment_due">
        <button class="btn btn-warning btn-sm"><i class="bi bi-bell"></i> Send All Reminders</button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Member</th><th>Phone</th><th>Kuri</th><th>Amount</th><th>Due Date</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php if (empty($dues)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No pending payments</td></tr>
                <?php else: ?>
                    <?php foreach ($dues as $d): ?>
                    <tr class="<?= $d['status'] === 'overdue' ? 'table-danger' : '' ?>">
                        <td class="fw-semibold"><?= htmlspecialchars($d['member_name']) ?></td>
                        <td><?= htmlspecialchars($d['phone']) ?></td>
                        <td><?= htmlspecialchars($d['kuri_name']) ?></td>
                        <td class="fw-semibold"><?= View::formatCurrency($d['amount']) ?></td>
                        <td><?= $d['due_date'] ? View::formatDate($d['due_date']) : '-' ?></td>
                        <td><span class="badge bg-<?= $d['status'] === 'overdue' ? 'danger' : 'warning' ?>"><?= ucfirst($d['status']) ?></span></td>
                        <td>
                            <form method="POST" action="<?= View::url('admin/payments/refund') ?>" class="d-inline" onsubmit="return confirm('Process refund?')">
                                <?= CSRF::field() ?>
                                <input type="hidden" name="payment_id" value="<?= $d['id'] ?>">
                                <input type="hidden" name="refund_amount" value="<?= $d['amount'] ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-arrow-counterclockwise"></i> Refund</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
