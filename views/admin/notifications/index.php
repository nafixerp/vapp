<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Recent Notifications</h6>
    <form method="POST" action="<?= View::url('admin/notifications/send-reminder') ?>" class="d-inline">
        <?= CSRF::field() ?>
        <input type="hidden" name="type" value="payment_due">
        <button class="btn btn-warning btn-sm"><i class="bi bi-bell"></i> Send Payment Reminders</button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>User</th><th>Title</th><th>Type</th><th>Read</th><th>Date</th></tr></thead>
            <tbody>
                <?php if (empty($notifications)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No notifications</td></tr>
                <?php else: ?>
                    <?php foreach ($notifications as $n): ?>
                    <tr class="<?= $n['is_read'] ? '' : 'table-light' ?>">
                        <td><?= htmlspecialchars($n['user_name']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($n['title']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars(substr($n['message'], 0, 80)) ?></small>
                        </td>
                        <td><span class="badge bg-secondary"><?= ucfirst(str_replace('_', ' ', $n['type'])) ?></span></td>
                        <td><?= $n['is_read'] ? '<i class="bi bi-check2 text-success"></i>' : '<i class="bi bi-circle-fill text-primary" style="font-size:.5rem"></i>' ?></td>
                        <td><small><?= View::formatDate($n['created_at'], 'd M Y H:i') ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
