<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2" method="GET" action="<?= View::url('admin/users') ?>">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
        <select name="role" class="form-select form-select-sm" style="width:120px">
            <option value="">All Roles</option>
            <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>User</option>
        </select>
        <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="<?= View::url('admin/users/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Add User</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['phone']) ?></td>
                    <td><span class="badge bg-<?= $u['role'] === 'admin' ? 'primary' : 'secondary' ?>"><?= ucfirst($u['role']) ?></span></td>
                    <td><span class="badge bg-<?= $u['status'] === 'active' ? 'success' : 'danger' ?>"><?= ucfirst($u['status']) ?></span></td>
                    <td>
                        <a href="<?= View::url("admin/users/edit/{$u['id']}") ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <?php if ($u['id'] != Auth::id()): ?>
                        <form method="POST" action="<?= View::url("admin/users/delete/{$u['id']}") ?>" class="d-inline" onsubmit="return confirm('Deactivate this user?')">
                            <?= CSRF::field() ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
