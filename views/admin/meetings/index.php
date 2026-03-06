<div class="d-flex justify-content-end mb-3">
    <a href="<?= View::url('admin/meetings/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Schedule Meeting</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Title</th><th>Kuri</th><th>Date & Time</th><th>Location</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($meetings as $m): ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($m['title']) ?></td>
                    <td><?= htmlspecialchars($m['kuri_name'] ?? 'General') ?></td>
                    <td><?= date('d M Y, h:i A', strtotime($m['meeting_date'])) ?></td>
                    <td><?= htmlspecialchars($m['location'] ?? '-') ?></td>
                    <td><span class="badge bg-<?= $m['status'] === 'scheduled' ? 'info' : ($m['status'] === 'completed' ? 'success' : 'danger') ?>"><?= ucfirst($m['status']) ?></span></td>
                    <td>
                        <?php if ($m['status'] === 'scheduled'): ?>
                        <form method="POST" action="<?= View::url("admin/meetings/delete/{$m['id']}") ?>" class="d-inline" onsubmit="return confirm('Cancel this meeting?')">
                            <?= CSRF::field() ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i> Cancel</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
