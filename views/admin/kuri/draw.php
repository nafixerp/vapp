<!-- Conduct Draw -->
<?php if ($kuri['status'] === 'active' && !empty($eligibleMembers)): ?>
<div class="card mb-4">
    <div class="card-header bg-white"><h6 class="mb-0">Conduct Draw - Month #<?= $nextMonth ?></h6></div>
    <div class="card-body">
        <form method="POST" action="<?= View::url('admin/kuri/draw/conduct') ?>" onsubmit="return confirm('Confirm conducting this draw?')">
            <?= CSRF::field() ?>
            <input type="hidden" name="kuri_id" value="<?= $kuri['id'] ?>">
            <input type="hidden" name="month_number" value="<?= $nextMonth ?>">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Winner</label>
                    <select name="winner_member_id" class="form-select" required>
                        <option value="">-- Select Winner --</option>
                        <?php foreach ($eligibleMembers as $m): ?>
                        <option value="<?= $m['id'] ?>">#<?= $m['ticket_number'] ?> - <?= htmlspecialchars($m['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Prize Amount</label>
                    <input type="number" name="prize_amount" class="form-control" step="0.01" required value="<?= $kuri['total_amount'] ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Method</label>
                    <select name="draw_method" class="form-select">
                        <option value="auction">Auction</option>
                        <option value="lottery">Lottery</option>
                        <option value="prearranged">Prearranged</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Notes</label>
                    <input type="text" name="notes" class="form-control">
                </div>
                <div class="col-12">
                    <button class="btn btn-warning"><i class="bi bi-trophy"></i> Conduct Draw</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Draw History -->
<div class="card">
    <div class="card-header bg-white"><h6 class="mb-0">Draw History</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Month</th><th>Date</th><th>Winner</th><th>Prize</th><th>Commission</th><th>Dividend/Member</th><th>Method</th></tr>
            </thead>
            <tbody>
                <?php if (empty($draws)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No draws conducted yet</td></tr>
                <?php else: ?>
                    <?php foreach ($draws as $d): ?>
                    <tr>
                        <td class="fw-semibold">#<?= $d['month_number'] ?></td>
                        <td><?= View::formatDate($d['draw_date']) ?></td>
                        <td><?= htmlspecialchars($d['winner_name'] ?? 'N/A') ?></td>
                        <td class="fw-semibold text-success"><?= View::formatCurrency($d['prize_amount']) ?></td>
                        <td><?= View::formatCurrency($d['commission_amount']) ?></td>
                        <td><?= View::formatCurrency($d['dividend_per_member']) ?></td>
                        <td><span class="badge bg-secondary"><?= ucfirst($d['draw_method']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
