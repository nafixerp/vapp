<div class="card mobile-card">
    <div class="card-body text-center">
        <h6 class="fw-bold"><?= htmlspecialchars($membership['name']) ?></h6>
        <div class="amount-large text-primary"><?= View::formatCurrency($membership['monthly_installment']) ?></div>
        <small class="text-muted">Monthly Installment</small>
    </div>
</div>

<div class="card mobile-card">
    <div class="card-body">
        <form method="POST" action="<?= View::url('user/pay/process') ?>">
            <?= CSRF::field() ?>
            <input type="hidden" name="kuri_id" value="<?= $membership['kuri_id'] ?>">

            <div class="mb-3">
                <label class="form-label small">Amount</label>
                <input type="number" name="amount" class="form-control" step="0.01" required value="<?= $membership['monthly_installment'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label small">Payment Method</label>
                <div class="row g-2">
                    <div class="col-4">
                        <input type="radio" name="payment_method" value="upi" id="upi" class="btn-check" checked>
                        <label for="upi" class="btn btn-outline-primary w-100 btn-sm">UPI</label>
                    </div>
                    <div class="col-4">
                        <input type="radio" name="payment_method" value="bank_transfer" id="bank" class="btn-check">
                        <label for="bank" class="btn btn-outline-primary w-100 btn-sm">Bank</label>
                    </div>
                    <div class="col-4">
                        <input type="radio" name="payment_method" value="cash" id="cash" class="btn-check">
                        <label for="cash" class="btn btn-outline-primary w-100 btn-sm">Cash</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small">Reference / Transaction ID</label>
                <input type="text" name="reference_number" class="form-control" placeholder="UPI Ref / Transaction ID">
            </div>

            <button class="btn btn-primary w-100"><i class="bi bi-cash-stack"></i> Pay <?= View::formatCurrency($membership['monthly_installment']) ?></button>
        </form>
    </div>
</div>
