<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= View::url('admin/accounts/store') ?>">
                    <?= CSRF::field() ?>
                    <div class="mb-3">
                        <label class="form-label">Account Code *</label>
                        <input type="text" name="account_code" class="form-control" required placeholder="e.g., 1300">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Account Name *</label>
                        <input type="text" name="account_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Account Type *</label>
                        <select name="account_type" class="form-select" required>
                            <option value="asset">Asset</option>
                            <option value="liability">Liability</option>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                            <option value="equity">Equity</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Parent Account</label>
                        <select name="parent_id" class="form-select">
                            <option value="">None</option>
                            <?php foreach ($parentAccounts as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= $p['account_code'] ?> - <?= htmlspecialchars($p['account_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Create Account</button>
                    <a href="<?= View::url('admin/accounts') ?>" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
