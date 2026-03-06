<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= View::url('admin/payments/store') ?>">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="kuri_id" value="<?= $kuri['id'] ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Member *</label>
                            <select name="kuri_member_id" class="form-select" required>
                                <option value="">-- Select Member --</option>
                                <?php foreach ($members as $m): ?>
                                <option value="<?= $m['id'] ?>">#<?= $m['ticket_number'] ?> - <?= htmlspecialchars($m['name']) ?> (<?= $m['phone'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount *</label>
                            <input type="number" name="amount" class="form-control" required step="0.01" value="<?= $kuri['monthly_installment'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="upi">UPI</option>
                                <option value="cheque">Cheque</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Reference Number</label>
                            <input type="text" name="reference_number" class="form-control" placeholder="Transaction ID">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <input type="text" name="notes" class="form-control">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-success"><i class="bi bi-check-lg"></i> Collect Payment</button>
                            <a href="<?= View::url('admin/payments') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
