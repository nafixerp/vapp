<?php
/**
 * Admin - Accounts & Ledger Controller (Double Entry Accounting)
 */
class AccountController
{
    public function __construct()
    {
        Auth::requireAdmin();
        require_once __DIR__ . '/../services/AccountingService.php';
    }

    public function index()
    {
        $accounts = Database::fetchAll("SELECT * FROM accounts ORDER BY account_code");

        // Calculate balances
        foreach ($accounts as &$account) {
            $account['balance'] = AccountingService::getAccountBalance($account['id']);
        }

        View::adminLayout('admin/accounts/index', [
            'accounts' => $accounts,
            'pageTitle' => 'Chart of Accounts',
        ]);
    }

    public function create()
    {
        $parentAccounts = Database::fetchAll("SELECT id, account_code, account_name FROM accounts ORDER BY account_code");
        View::adminLayout('admin/accounts/form', [
            'parentAccounts' => $parentAccounts,
            'pageTitle' => 'Create Account',
        ]);
    }

    public function store()
    {
        CSRF::verify();
        $data = Validator::sanitizeArray($_POST);

        $validator = new Validator($data);
        $validator->required('account_code', 'Account Code')
                  ->required('account_name', 'Account Name')
                  ->required('account_type', 'Account Type')
                  ->unique('account_code', 'accounts');

        if ($validator->fails()) {
            Response::backWithError($validator->firstError());
            return;
        }

        Database::insert('accounts', [
            'account_code' => $data['account_code'],
            'account_name' => $data['account_name'],
            'account_type' => $data['account_type'],
            'parent_id' => $data['parent_id'] ?: null,
            'description' => $data['description'] ?? '',
        ]);

        View::flash('success', 'Account created.');
        Response::redirect('admin/accounts');
    }

    public function ledger()
    {
        $accounts = Database::fetchAll("SELECT * FROM accounts ORDER BY account_code");
        foreach ($accounts as &$account) {
            $account['balance'] = AccountingService::getAccountBalance($account['id']);
        }

        $trialBalance = AccountingService::getTrialBalance();

        View::adminLayout('admin/accounts/ledger', [
            'accounts' => $accounts,
            'trialBalance' => $trialBalance,
            'pageTitle' => 'Ledger',
        ]);
    }

    public function ledgerDetail($accountId)
    {
        $account = Database::fetch("SELECT * FROM accounts WHERE id = ?", [$accountId]);
        if (!$account) {
            Response::redirect('admin/ledger');
            return;
        }

        $startDate = $_GET['start_date'] ?? date('Y-01-01');
        $endDate = $_GET['end_date'] ?? date('Y-12-31');

        $entries = AccountingService::getLedger($accountId, $startDate, $endDate);
        $balance = AccountingService::getAccountBalance($accountId);

        View::adminLayout('admin/accounts/ledger_detail', [
            'account' => $account,
            'entries' => $entries,
            'balance' => $balance,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'pageTitle' => 'Ledger - ' . $account['account_name'],
        ]);
    }

    public function journal()
    {
        $entries = Database::fetchAll(
            "SELECT je.*, u.name as created_by_name
             FROM journal_entries je
             LEFT JOIN users u ON je.created_by = u.id
             ORDER BY je.entry_date DESC, je.id DESC
             LIMIT 100"
        );

        foreach ($entries as &$entry) {
            $entry['items'] = Database::fetchAll(
                "SELECT ji.*, a.account_code, a.account_name
                 FROM journal_items ji
                 JOIN accounts a ON ji.account_id = a.id
                 WHERE ji.journal_entry_id = ?",
                [$entry['id']]
            );
        }

        $accounts = Database::fetchAll("SELECT id, account_code, account_name FROM accounts WHERE status = 'active' ORDER BY account_code");

        View::adminLayout('admin/accounts/journal', [
            'entries' => $entries,
            'accounts' => $accounts,
            'pageTitle' => 'Journal Entries',
        ]);
    }

    public function journalStore()
    {
        CSRF::verify();

        $description = Validator::sanitize($_POST['description'] ?? '');
        $accountIds = $_POST['account_id'] ?? [];
        $debits = $_POST['debit'] ?? [];
        $credits = $_POST['credit'] ?? [];

        if (empty($description) || empty($accountIds)) {
            Response::backWithError('Please fill all required fields.');
            return;
        }

        $lines = [];
        for ($i = 0; $i < count($accountIds); $i++) {
            if ($accountIds[$i] && ($debits[$i] > 0 || $credits[$i] > 0)) {
                $lines[] = [
                    'account_id' => (int)$accountIds[$i],
                    'debit' => (float)($debits[$i] ?? 0),
                    'credit' => (float)($credits[$i] ?? 0),
                ];
            }
        }

        try {
            AccountingService::createJournalEntry($description, $lines);
            View::flash('success', 'Journal entry created.');
        } catch (Exception $e) {
            View::flash('error', $e->getMessage());
        }

        Response::redirect('admin/journal');
    }
}
