<div class="d-flex justify-content-end mb-3">
    <a href="<?= View::url('admin/announcements/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> New Announcement</a>
</div>

<div class="row g-3">
    <?php if (empty($announcements)): ?>
        <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-4">No announcements</div></div></div>
    <?php endif; ?>
    <?php foreach ($announcements as $a): ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <h6 class="fw-bold"><?= htmlspecialchars($a['title']) ?></h6>
                    <span class="badge bg-<?= $a['priority'] === 'urgent' ? 'danger' : ($a['priority'] === 'high' ? 'warning' : 'info') ?>"><?= ucfirst($a['priority']) ?></span>
                </div>
                <p class="text-muted mb-2"><?= nl2br(htmlspecialchars($a['content'])) ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <?= $a['kuri_name'] ? "Kuri: {$a['kuri_name']}" : 'All Users' ?> | <?= View::formatDate($a['created_at']) ?>
                    </small>
                    <?php if ($a['status'] === 'active'): ?>
                    <form method="POST" action="<?= View::url("admin/announcements/delete/{$a['id']}") ?>" onsubmit="return confirm('Archive this?')">
                        <?= CSRF::field() ?>
                        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-archive"></i></button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
