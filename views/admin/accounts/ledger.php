<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white"><h6 class="mb-0">Account Balances</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light"><tr><th>Account</th><th>Type</th><th>Balance</th></tr></thead>
                    <tbody>
                        <?php foreach ($accounts as $a): ?>
                        <?php if (abs($a['balance']) > 0.01): ?>
                        <tr>
                            <td><a href="<?= View::url("admin/ledger/{$a['id']}") ?>"><?= htmlspecialchars($a['account_name']) ?></a></td>
                            <td><small><?= ucfirst($a['account_type']) ?></small></td>
                            <td class="fw-semibold"><?= View::formatCurrency(abs($a['balance'])) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white"><h6 class="mb-0">Trial Balance</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Account</th><th class="text-end">Debit</th><th class="text-end">Credit</th></tr></thead>
                    <tbody>
                        <?php $totalDr = 0; $totalCr = 0; ?>
                        <?php foreach ($trialBalance as $tb): ?>
                        <tr>
                            <td><?= htmlspecialchars($tb['account_name']) ?></td>
                            <td class="text-end"><?= $tb['total_debit'] > 0 ? View::formatCurrency($tb['total_debit']) : '' ?></td>
                            <td class="text-end"><?= $tb['total_credit'] > 0 ? View::formatCurrency($tb['total_credit']) : '' ?></td>
                        </tr>
                        <?php $totalDr += $tb['total_debit']; $totalCr += $tb['total_credit']; ?>
                        <?php endforeach; ?>
                        <tr class="table-dark fw-bold">
                            <td>Total</td>
                            <td class="text-end"><?= View::formatCurrency($totalDr) ?></td>
                            <td class="text-end"><?= View::formatCurrency($totalCr) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
