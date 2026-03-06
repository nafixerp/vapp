<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= View::url($kuri ? "admin/kuri/update/{$kuri['id']}" : 'admin/kuri/store') ?>">
                    <?= CSRF::field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kuri Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($kuri['name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Total Amount *</label>
                            <input type="number" name="total_amount" class="form-control" required step="0.01" value="<?= $kuri['total_amount'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Monthly Installment *</label>
                            <input type="number" name="monthly_installment" class="form-control" required step="0.01" value="<?= $kuri['monthly_installment'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Total Members *</label>
                            <input type="number" name="total_members" class="form-control" required value="<?= $kuri['total_members'] ?? '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Duration (Months) *</label>
                            <input type="number" name="duration_months" class="form-control" required value="<?= $kuri['duration_months'] ?? '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Commission %</label>
                            <input type="number" name="commission_percent" class="form-control" step="0.01" value="<?= $kuri['commission_percent'] ?? '5.00' ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="upcoming" <?= ($kuri['status'] ?? '') === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                                <option value="active" <?= ($kuri['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="completed" <?= ($kuri['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Start Date *</label>
                            <input type="date" name="start_date" class="form-control" required value="<?= $kuri['start_date'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="<?= $kuri['end_date'] ?? '' ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($kuri['description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= $kuri ? 'Update' : 'Create' ?> Kuri</button>
                            <a href="<?= View::url('admin/kuri') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
