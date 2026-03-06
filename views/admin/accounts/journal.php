<!-- New Journal Entry -->
<div class="card mb-4">
    <div class="card-header bg-white"><h6 class="mb-0">New Journal Entry</h6></div>
    <div class="card-body">
        <form method="POST" action="<?= View::url('admin/journal/store') ?>" id="journalForm">
            <?= CSRF::field() ?>
            <div class="mb-3">
                <label class="form-label">Description *</label>
                <input type="text" name="description" class="form-control" required>
            </div>
            <div id="journalLines">
                <div class="row g-2 mb-2 journal-line">
                    <div class="col-md-5">
                        <select name="account_id[]" class="form-select form-select-sm" required>
                            <option value="">Select Account</option>
                            <?php foreach ($accounts as $a): ?>
                            <option value="<?= $a['id'] ?>"><?= $a['account_code'] ?> - <?= htmlspecialchars($a['account_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="debit[]" class="form-control form-control-sm" placeholder="Debit" step="0.01" value="0">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="credit[]" class="form-control form-control-sm" placeholder="Credit" step="0.01" value="0">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.journal-line').remove()"><i class="bi bi-x"></i></button>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary mb-3" onclick="addLine()"><i class="bi bi-plus"></i> Add Line</button>
            <div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Post Entry</button>
            </div>
        </form>
    </div>
</div>

<!-- Journal History -->
<div class="card">
    <div class="card-header bg-white"><h6 class="mb-0">Journal Entries</h6></div>
    <div class="card-body p-0">
        <?php foreach ($entries as $entry): ?>
        <div class="border-bottom p-3">
            <div class="d-flex justify-content-between mb-2">
                <div>
                    <span class="badge bg-primary"><?= htmlspecialchars($entry['entry_number']) ?></span>
                    <span class="ms-2 fw-semibold"><?= htmlspecialchars($entry['description']) ?></span>
                </div>
                <small class="text-muted"><?= View::formatDate($entry['entry_date']) ?></small>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Account</th><th class="text-end">Debit</th><th class="text-end">Credit</th></tr></thead>
                <tbody>
                    <?php foreach ($entry['items'] as $item): ?>
                    <tr>
                        <td><small><?= $item['account_code'] ?> - <?= htmlspecialchars($item['account_name']) ?></small></td>
                        <td class="text-end"><?= $item['debit'] > 0 ? View::formatCurrency($item['debit']) : '' ?></td>
                        <td class="text-end"><?= $item['credit'] > 0 ? View::formatCurrency($item['credit']) : '' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endforeach; ?>
        <?php if (empty($entries)): ?>
            <div class="text-center text-muted py-4">No journal entries</div>
        <?php endif; ?>
    </div>
</div>

<script>
function addLine() {
    const container = document.getElementById('journalLines');
    const line = container.querySelector('.journal-line').cloneNode(true);
    line.querySelectorAll('input').forEach(i => i.value = '0');
    line.querySelector('select').value = '';
    container.appendChild(line);
}
</script>
