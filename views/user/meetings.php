<?php if (empty($meetings)): ?>
    <div class="card mobile-card"><div class="card-body text-center text-muted py-4">No meetings</div></div>
<?php endif; ?>

<?php foreach ($meetings as $m): ?>
<div class="card mobile-card">
    <div class="card-body py-2">
        <div class="d-flex gap-3">
            <div class="text-center" style="min-width:50px">
                <div class="fw-bold text-primary fs-5"><?= date('d', strtotime($m['meeting_date'])) ?></div>
                <small class="text-muted"><?= date('M', strtotime($m['meeting_date'])) ?></small>
            </div>
            <div>
                <div class="fw-bold"><?= htmlspecialchars($m['title']) ?></div>
                <small class="text-muted">
                    <i class="bi bi-clock"></i> <?= date('h:i A', strtotime($m['meeting_date'])) ?>
                    <?php if ($m['location']): ?>
                    | <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($m['location']) ?>
                    <?php endif; ?>
                </small>
                <?php if ($m['kuri_name']): ?>
                <div><small class="badge bg-light text-dark"><?= htmlspecialchars($m['kuri_name']) ?></small></div>
                <?php endif; ?>
                <span class="badge bg-<?= $m['status'] === 'scheduled' ? 'info' : 'success' ?>" style="font-size:.65rem"><?= ucfirst($m['status']) ?></span>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
