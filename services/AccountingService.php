<?php
/**
 * Double Entry Accounting Service
 */
class AccountingService
{
    /**
     * Create a journal entry with debit/credit lines
     * @param string $description
     * @param array $lines [['account_id' => int, 'debit' => float, 'credit' => float], ...]
     * @param string|null $referenceType
     * @param int|null $referenceId
     * @return int Journal entry ID
     */
    public static function createJournalEntry($description, $lines, $referenceType = null, $referenceId = null)
    {
        // Validate: total debits must equal total credits
        $totalDebit = array_sum(array_column($lines, 'debit'));
        $totalCredit = array_sum(array_column($lines, 'credit'));

        if (abs($totalDebit - $totalCredit) > 0.01) {
            throw new Exception("Journal entry is not balanced. Debit: {$totalDebit}, Credit: {$totalCredit}");
        }

        Database::beginTransaction();
        try {
            $entryNumber = 'JE-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

            $entryId = Database::insert('journal_entries', [
                'entry_number' => $entryNumber,
                'entry_date' => date('Y-m-d'),
                'description' => $description,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'total_amount' => $totalDebit,
                'created_by' => Auth::id(),
            ]);

            foreach ($lines as $line) {
                Database::insert('journal_items', [
                    'journal_entry_id' => $entryId,
                    'account_id' => $line['account_id'],
                    'debit' => $line['debit'] ?? 0,
                    'credit' => $line['credit'] ?? 0,
                    'description' => $line['description'] ?? $description,
                ]);
            }

            Database::commit();
            return $entryId;
        } catch (Exception $e) {
            Database::rollback();
            throw $e;
        }
    }

    /**
     * Record installment payment
     */
    public static function recordInstallmentPayment($paymentId, $amount, $paymentMethod = 'cash')
    {
        $cashAccountCode = $paymentMethod === 'bank_transfer' || $paymentMethod === 'upi' ? '1010' : '1000';
        $cashAccount = Database::fetch("SELECT id FROM accounts WHERE account_code = ?", [$cashAccountCode]);
        $memberAccount = Database::fetch("SELECT id FROM accounts WHERE account_code = '1200'");

        return self::createJournalEntry(
            "Installment payment received (Payment #{$paymentId})",
            [
                ['account_id' => $cashAccount['id'], 'debit' => $amount, 'credit' => 0],
                ['account_id' => $memberAccount['id'], 'debit' => 0, 'credit' => $amount],
            ],
            'payment',
            $paymentId
        );
    }

    /**
     * Record prize payout
     */
    public static function recordPrizePayout($drawId, $amount)
    {
        $prizeAccount = Database::fetch("SELECT id FROM accounts WHERE account_code = '5000'");
        $bankAccount = Database::fetch("SELECT id FROM accounts WHERE account_code = '1010'");

        return self::createJournalEntry(
            "Kuri prize payout (Draw #{$drawId})",
            [
                ['account_id' => $prizeAccount['id'], 'debit' => $amount, 'credit' => 0],
                ['account_id' => $bankAccount['id'], 'debit' => 0, 'credit' => $amount],
            ],
            'draw',
            $drawId
        );
    }

    /**
     * Record commission income
     */
    public static function recordCommission($drawId, $amount)
    {
        $bankAccount = Database::fetch("SELECT id FROM accounts WHERE account_code = '1010'");
        $commissionAccount = Database::fetch("SELECT id FROM accounts WHERE account_code = '4000'");

        return self::createJournalEntry(
            "Commission earned (Draw #{$drawId})",
            [
                ['account_id' => $bankAccount['id'], 'debit' => $amount, 'credit' => 0],
                ['account_id' => $commissionAccount['id'], 'debit' => 0, 'credit' => $amount],
            ],
            'draw',
            $drawId
        );
    }

    /**
     * Record refund
     */
    public static function recordRefund($paymentId, $amount)
    {
        $refundAccount = Database::fetch("SELECT id FROM accounts WHERE account_code = '5020'");
        $cashAccount = Database::fetch("SELECT id FROM accounts WHERE account_code = '1000'");

        return self::createJournalEntry(
            "Refund issued (Payment #{$paymentId})",
            [
                ['account_id' => $refundAccount['id'], 'debit' => $amount, 'credit' => 0],
                ['account_id' => $cashAccount['id'], 'debit' => 0, 'credit' => $amount],
            ],
            'payment',
            $paymentId
        );
    }

    /**
     * Get account balance
     */
    public static function getAccountBalance($accountId)
    {
        $result = Database::fetch(
            "SELECT COALESCE(SUM(debit), 0) as total_debit, COALESCE(SUM(credit), 0) as total_credit
             FROM journal_items WHERE account_id = ?",
            [$accountId]
        );
        return $result['total_debit'] - $result['total_credit'];
    }

    /**
     * Get ledger for an account
     */
    public static function getLedger($accountId, $startDate = null, $endDate = null)
    {
        $sql = "SELECT ji.*, je.entry_number, je.entry_date, je.description as entry_description
                FROM journal_items ji
                JOIN journal_entries je ON ji.journal_entry_id = je.id
                WHERE ji.account_id = ?";
        $params = [$accountId];

        if ($startDate) {
            $sql .= " AND je.entry_date >= ?";
            $params[] = $startDate;
        }
        if ($endDate) {
            $sql .= " AND je.entry_date <= ?";
            $params[] = $endDate;
        }

        $sql .= " ORDER BY je.entry_date ASC, je.id ASC";
        return Database::fetchAll($sql, $params);
    }

    /**
     * Get Profit & Loss
     */
    public static function getProfitLoss($startDate = null, $endDate = null)
    {
        $dateFilter = '';
        $params = [];
        if ($startDate) {
            $dateFilter .= " AND je.entry_date >= ?";
            $params[] = $startDate;
        }
        if ($endDate) {
            $dateFilter .= " AND je.entry_date <= ?";
            $params[] = $endDate;
        }

        $income = Database::fetchAll(
            "SELECT a.account_name, COALESCE(SUM(ji.credit) - SUM(ji.debit), 0) as balance
             FROM accounts a
             LEFT JOIN journal_items ji ON a.id = ji.account_id
             LEFT JOIN journal_entries je ON ji.journal_entry_id = je.id {$dateFilter}
             WHERE a.account_type = 'income'
             GROUP BY a.id, a.account_name",
            $params
        );

        $expenses = Database::fetchAll(
            "SELECT a.account_name, COALESCE(SUM(ji.debit) - SUM(ji.credit), 0) as balance
             FROM accounts a
             LEFT JOIN journal_items ji ON a.id = ji.account_id
             LEFT JOIN journal_entries je ON ji.journal_entry_id = je.id {$dateFilter}
             WHERE a.account_type = 'expense'
             GROUP BY a.id, a.account_name",
            $params
        );

        $totalIncome = array_sum(array_column($income, 'balance'));
        $totalExpenses = array_sum(array_column($expenses, 'balance'));

        return [
            'income' => $income,
            'expenses' => $expenses,
            'total_income' => $totalIncome,
            'total_expenses' => $totalExpenses,
            'net_profit' => $totalIncome - $totalExpenses,
        ];
    }

    /**
     * Get Trial Balance
     */
    public static function getTrialBalance()
    {
        return Database::fetchAll(
            "SELECT a.id, a.account_code, a.account_name, a.account_type,
                    COALESCE(SUM(ji.debit), 0) as total_debit,
                    COALESCE(SUM(ji.credit), 0) as total_credit
             FROM accounts a
             LEFT JOIN journal_items ji ON a.id = ji.account_id
             GROUP BY a.id, a.account_code, a.account_name, a.account_type
             HAVING total_debit > 0 OR total_credit > 0
             ORDER BY a.account_code"
        );
    }
}
