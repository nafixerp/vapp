<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex gap-2">
        <a href="<?= View::url('admin/kuri') ?>" class="btn btn-sm <?= !$status ? 'btn-primary' : 'btn-outline-primary' ?>">All</a>
        <a href="<?= View::url('admin/kuri?status=active') ?>" class="btn btn-sm <?= $status === 'active' ? 'btn-primary' : 'btn-outline-primary' ?>">Active</a>
        <a href="<?= View::url('admin/kuri?status=upcoming') ?>" class="btn btn-sm <?= $status === 'upcoming' ? 'btn-primary' : 'btn-outline-primary' ?>">Upcoming</a>
        <a href="<?= View::url('admin/kuri?status=completed') ?>" class="btn btn-sm <?= $status === 'completed' ? 'btn-primary' : 'btn-outline-primary' ?>">Completed</a>
    </div>
    <a href="<?= View::url('admin/kuri/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> New Kuri</a>
</div>

<div class="row g-3">
    <?php if (empty($kuris)): ?>
        <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">No kuri groups found</div></div></div>
    <?php endif; ?>
    <?php foreach ($kuris as $k): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0"><?= htmlspecialchars($k['name']) ?></h6>
                    <span class="badge bg-<?= $k['status'] === 'active' ? 'success' : ($k['status'] === 'completed' ? 'secondary' : 'info') ?>">
                        <?= ucfirst($k['status']) ?>
                    </span>
                </div>
                <small class="text-muted"><?= htmlspecialchars($k['kuri_code']) ?></small>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Total Amount</small>
                        <span class="fw-semibold"><?= View::formatCurrency($k['total_amount']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Installment</small>
                        <span><?= View::formatCurrency($k['monthly_installment']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Members</small>
                        <span><?= $k['member_count'] ?> / <?= $k['total_members'] ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Duration</small>
                        <span><?= $k['duration_months'] ?> months</span>
                    </div>
                </div>
                <hr>
                <div class="d-flex gap-1">
                    <a href="<?= View::url("admin/kuri/view/{$k['id']}") ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    <a href="<?= View::url("admin/kuri/members/{$k['id']}") ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-people"></i></a>
                    <a href="<?= View::url("admin/kuri/draw/{$k['id']}") ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-trophy"></i></a>
                    <a href="<?= View::url("admin/kuri/edit/{$k['id']}") ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    <a href="<?= View::url("admin/payments?kuri_id={$k['id']}") ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-cash"></i></a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
