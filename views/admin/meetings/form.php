<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= View::url('admin/meetings/store') ?>">
                    <?= CSRF::field() ?>
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kuri (optional)</label>
                        <select name="kuri_id" class="form-select">
                            <option value="">General Meeting</option>
                            <?php foreach ($kuris as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date & Time *</label>
                        <input type="datetime-local" name="meeting_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Agenda</label>
                        <textarea name="agenda" class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Schedule</button>
                    <a href="<?= View::url('admin/meetings') ?>" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
