<?php if (empty($notifications)): ?>
    <div class="card mobile-card"><div class="card-body text-center text-muted py-4">No notifications</div></div>
<?php endif; ?>

<?php foreach ($notifications as $n): ?>
<div class="card mobile-card <?= $n['is_read'] ? '' : 'border-start border-primary border-3' ?>">
    <div class="card-body py-2">
        <div class="d-flex gap-2">
            <div class="mt-1">
                <?php
                $icons = ['payment_due' => 'cash-stack text-warning', 'meeting' => 'calendar-event text-primary', 'auction_result' => 'trophy text-success', 'announcement' => 'megaphone text-info', 'general' => 'bell text-secondary'];
                $icon = $icons[$n['type']] ?? $icons['general'];
                ?>
                <i class="bi bi-<?= $icon ?>"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold small"><?= htmlspecialchars($n['title']) ?></div>
                <small class="text-muted"><?= htmlspecialchars($n['message']) ?></small>
                <div><small class="text-muted"><?= View::formatDate($n['created_at'], 'd M Y, h:i A') ?></small></div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
