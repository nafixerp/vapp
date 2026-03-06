<?php if (empty($announcements)): ?>
    <div class="card mobile-card"><div class="card-body text-center text-muted py-4">No announcements</div></div>
<?php endif; ?>

<?php foreach ($announcements as $a): ?>
<div class="card mobile-card">
    <div class="card-body py-2">
        <div class="d-flex justify-content-between align-items-start mb-1">
            <h6 class="fw-bold mb-0"><?= htmlspecialchars($a['title']) ?></h6>
            <span class="badge bg-<?= $a['priority'] === 'urgent' ? 'danger' : ($a['priority'] === 'high' ? 'warning' : 'info') ?>" style="font-size:.65rem">
                <?= ucfirst($a['priority']) ?>
            </span>
        </div>
        <p class="text-muted small mb-1"><?= nl2br(htmlspecialchars($a['content'])) ?></p>
        <small class="text-muted"><?= View::formatDate($a['created_at']) ?></small>
    </div>
</div>
<?php endforeach; ?>
