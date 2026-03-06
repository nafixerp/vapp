<div class="card mobile-card">
    <div class="card-body text-center py-4">
        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width:64px;height:64px">
            <i class="bi bi-person-fill fs-1 text-primary"></i>
        </div>
        <h5 class="mt-2 mb-0"><?= htmlspecialchars($user['name']) ?></h5>
        <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
    </div>
</div>

<div class="card mobile-card">
    <div class="card-body">
        <form method="POST" action="<?= View::url('user/profile/update') ?>">
            <?= CSRF::field() ?>
            <div class="mb-3">
                <label class="form-label small">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label small">Email</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label small">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label small">Address</label>
                <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label small">New Password (optional)</label>
                <input type="password" name="password" class="form-control" minlength="6" placeholder="Leave blank to keep current">
            </div>
            <button class="btn btn-primary w-100">Update Profile</button>
        </form>
    </div>
</div>

<div class="text-center mt-3">
    <a href="<?= View::url('logout') ?>" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-left"></i> Logout</a>
</div>
