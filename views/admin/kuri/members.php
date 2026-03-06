<div class="row g-3">
    <!-- Add Member -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white"><h6 class="mb-0">Add Member</h6></div>
            <div class="card-body">
                <?php if (count($members) >= $kuri['total_members']): ?>
                    <div class="alert alert-info mb-0">Kuri is full (<?= $kuri['total_members'] ?> members)</div>
                <?php elseif (empty($availableUsers)): ?>
                    <div class="alert alert-warning mb-0">No available users. <a href="<?= View::url('admin/users/create') ?>">Create new user</a></div>
                <?php else: ?>
                    <form method="POST" action="<?= View::url('admin/kuri/add-member') ?>">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="kuri_id" value="<?= $kuri['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label">Select User</label>
                            <select name="user_id" class="form-select" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($availableUsers as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= $u['phone'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-plus"></i> Add Member</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Members List -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Members (<?= count($members) ?> / <?= $kuri['total_members'] ?>)</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>#</th><th>Name</th><th>Phone</th><th>Email</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($members as $m): ?>
                        <tr>
                            <td><?= $m['ticket_number'] ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($m['name']) ?></td>
                            <td><?= htmlspecialchars($m['phone']) ?></td>
                            <td><small><?= htmlspecialchars($m['email']) ?></small></td>
                            <td><span class="badge bg-<?= $m['status'] === 'active' ? 'success' : 'secondary' ?>"><?= ucfirst($m['status']) ?></span></td>
                            <td>
                                <?php if ($m['status'] === 'active'): ?>
                                <form method="POST" action="<?= View::url('admin/kuri/remove-member') ?>" class="d-inline" onsubmit="return confirm('Remove this member?')">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="member_id" value="<?= $m['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
