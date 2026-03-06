<div class="d-flex justify-content-end mb-3">
    <a href="<?= View::url('admin/accounts/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> New Account</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Code</th><th>Account Name</th><th>Type</th><th>Balance</th><th>System</th></tr>
            </thead>
            <tbody>
                <?php foreach ($accounts as $a): ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($a['account_code']) ?></td>
                    <td>
                        <a href="<?= View::url("admin/ledger/{$a['id']}") ?>"><?= htmlspecialchars($a['account_name']) ?></a>
                    </td>
                    <td><span class="badge bg-<?= ['asset'=>'primary','liability'=>'warning','income'=>'success','expense'=>'danger','equity'=>'info'][$a['account_type']] ?>"><?= ucfirst($a['account_type']) ?></span></td>
                    <td class="fw-semibold <?= $a['balance'] >= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= View::formatCurrency(abs($a['balance'])) ?>
                        <?= $a['balance'] < 0 ? ' (Cr)' : ' (Dr)' ?>
                    </td>
                    <td><?= $a['is_system'] ? '<i class="bi bi-lock text-muted"></i>' : '' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
