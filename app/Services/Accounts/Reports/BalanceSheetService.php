<?php

namespace App\Services\Accounts\Reports;

use App\Models\Account;
use App\Models\AccountType;
use Carbon\Carbon;

class BalanceSheetService
{
    protected $date;

    protected $balSheetData;

    protected $balanceCluster = [];

    protected $pdfContent;

    protected ?array $accountTypes;

    public function __construct($date = null)
    {
        $this->date = $date ?? date('Y-m-d');
    }

    public function generateReport()
    {
        $carbonDate = Carbon::parse($this->date);
        // $this->date = $carbonDate;
        $oneYearPrev = $carbonDate->subYear()->toDateString();

        // Prepare default values
        $bankValue = $this->calculateAssetValue('Bank', $this->date, $oneYearPrev);
        $otherCurrentAssetsValue = $this->calculateAssetValue('Other Current Asset', $this->date, $oneYearPrev);
        $currentAssetsValue = $this->calculateAssetValue('Current Asset', $this->date, $oneYearPrev);
        $accountsReceivableValue = $this->calculateAssetValue('Accounts Receivable', $this->date, $oneYearPrev);
        $noncurrentAssetsValue = $this->calculateAssetValue('Non Current Asset', $this->date, $oneYearPrev);
        $fixedAssetsValue = $this->calculateAssetValue('Fixed Asset', $this->date, $oneYearPrev);
        $currentLiabilitiesValue = $this->calculateLiabilitiesValue('Current Liability', $this->date, $oneYearPrev);
        $othercurrentLiabilitiesValue = $this->calculateLiabilitiesValue('Other Current Liability', $this->date, $oneYearPrev);
        $accountsPayableValue = $this->calculateLiabilitiesValue('Accounts Payable', $this->date, $oneYearPrev);
        $noncurrentLiabilitiesValue = $this->calculateLiabilitiesValue('Non Current Liability', $this->date, $oneYearPrev);
        $equityValue = $this->calculateEquityValue('Equity', $this->date, $oneYearPrev);
        $incomeValue = $this->calculateEquityValue('Income', $this->date, $oneYearPrev);
        $otherIncomeValue = $this->calculateEquityValue('Other Income', $this->date, $oneYearPrev);

        // Prepare queries for balance sheet and profit and loss accounts
        $this->balSheetData = $this->getBalanceSheetData($this->date, $oneYearPrev);
        $this->pdfContent = $this->generatePdf($this->date, $oneYearPrev);

        $profitLossData = $this->getProfitLossData($this->date, $oneYearPrev);

        $netProfit = $this->calculateNetProfit($profitLossData);
        $bg_styles = ['bg-info', 'bg-purple', 'bg-secondary', 'bg-danger'];

        $this->accountTypes = $this->getAccountTypes();

        return [
            'currentAssetsValue' => $currentAssetsValue,
            'noncurrentAssetsValue' => $noncurrentAssetsValue,
            'fixedAssetsValue' => $fixedAssetsValue,
            'currentLiabilitiesValue' => $currentLiabilitiesValue,
            'noncurrentLiabilitiesValue' => $noncurrentLiabilitiesValue,
            'equityValue' => $equityValue,
            'netProfit' => $netProfit,
            'balSheetData' => $this->balSheetData,
            'profitLossData' => $profitLossData,
            'accounts',
            'bg_styles' => $bg_styles,
            'date' => $this->date,
            'oneYearPrev' => $oneYearPrev,
            'accountsReceivableValue' => $accountsReceivableValue,
            'bankValue' => $bankValue,
            'otherCurrentAssetsValue' => $otherCurrentAssetsValue,
            'accountsPayableValue' => $accountsPayableValue,
            'othercurrentLiabilitiesValue' => $othercurrentLiabilitiesValue,
            'incomeValue' => $incomeValue,
            'otherIncomeValue' => $otherIncomeValue,
            'accountTypes' => $this->accountTypes,
        ];
    }

    protected function calculateAssetValue($accountType, $date, $oneYearPrev)
    {
        $accounts = Account::where('account_type', $accountType)
            ->where(function ($query) use ($date) {
                $query
                    ->whereHas('transactions', function ($q) use ($date) {
                        $q->whereDate('transaction_date', '<=', $date);
                    })
                    ->orWhereDoesntHave('transactions');
            })
            ->with('transactions')
            ->get();

        $oneYearPrevAccounts = Account::where('account_type', $accountType)
            ->with('transactions', function ($q) use ($oneYearPrev) {
                $q->whereDate('transaction_date', '<=', $oneYearPrev);
            })
            ->get();

        return [
            'currentValue' => $this->calculateAccountTransactions($accounts),
            'oneYearPrevValue' => $this->calculateAccountTransactions($oneYearPrevAccounts),
        ];
    }

    protected function calculateLiabilitiesValue($accountType, $date, $oneYearPrev)
    {
        $accounts = Account::where('account_type', $accountType)
            ->where(function ($query) use ($date) {
                $query
                    ->whereHas('transactions', function ($q) use ($date) {
                        $q->whereDate('transaction_date', '<=', $date);
                    })
                    ->orWhereDoesntHave('transactions');
            })
            ->with('transactions')
            ->get();

        $oneYearPrevAccounts = Account::where('account_type', $accountType)
            ->where(function ($query) use ($oneYearPrev) {
                $query
                    ->whereHas('transactions', function ($q) use ($oneYearPrev) {
                        $q->whereDate('transaction_date', '<=', $oneYearPrev);
                    })
                    ->orWhereDoesntHave('transactions');
            })
            ->with('transactions')
            ->get();

        return [
            'currentValue' => $this->calculateAccountTransactions($accounts),
            'oneYearPrevValue' => $this->calculateAccountTransactions($oneYearPrevAccounts),
        ];
    }

    protected function calculateEquityValue($accountType, $date, $oneYearPrev)
    {
        $accounts = Account::where('account_type', $accountType)
            ->with('transactions', function ($q) use ($date) {
                $q->whereDate('transaction_date', '<=', $date);
            })
            ->get();

        $oneYearPrevAccounts = Account::where('account_type', $accountType)
            ->with('transactions', function ($q) use ($oneYearPrev) {
                $q->whereDate('transaction_date', '<=', $oneYearPrev);
            })
            ->get();

        return [
            'currentValue' => $this->calculateEquityTransaction($accounts),
            'oneYearPrevValue' => $this->calculateEquityTransaction($oneYearPrevAccounts),
        ];
    }

    protected function calculateAccountTransactions($accounts)
    {
        $debit = 0;
        $credit = 0;

        foreach ($accounts as $acc) {

            foreach ($acc->transactions as $transaction) {
                $debit += $transaction->debit;
                $credit += $transaction->credit;
            }
        }

        return round($debit - $credit, 2);
    }

    protected function calculateEquityTransaction($accounts)
    {
        $debit = 0;
        $credit = 0;

        foreach ($accounts as $account) {
            foreach ($account->transactions as $transaction) {
                $debit += $transaction->debit;
                $credit += $transaction->credit;
            }
        }

        return round($credit - $debit, 2);
    }

    protected function getBalanceSheetData($date, $oneYearPrev)
    {
        $accountTypes = AccountType::query()
            ->select('name')
            ->get();

        return Account::whereIn('account_type', $accountTypes)
            ->with('transactions')
            ->where(function ($q) use ($date, $oneYearPrev) {
                $q->whereHas('transactions', function ($q) use ($date) {
                    $q->whereDate('transaction_date', '<=', $date);
                })
                    ->orWhereHas('transactions', function ($q) use ($oneYearPrev) {
                        $q->whereDate('transaction_date', '<=', $oneYearPrev);
                    });
                // ->orWhereDoesntHave('transactions');
            })
            ->get();
    }

    protected function generatePdf($date, $oneYearPrev)
    {
        $accounts = $this->getBalanceSheetData($date, $oneYearPrev);
    }

    protected function getAccountTypes()
    {
        return
            $accountTypeMap = [
                'Current Asset' => 'Asset',
                'Bank' => 'Asset',
                'Non Current Asset' => 'Asset',
                'Current Liability' => 'Liability',
                'Non Current Liability' => 'Liability',
                'Equity' => 'Equity',
                'Income' => 'Equity',
                'Expense' => 'Expense',
                'Accounts Payable' => 'Liability',
                'Accounts Receivable' => 'Asset',
                'Fixed Asset' => 'Asset',
                'Other Current Asset' => 'Asset',
                'Other Current Liability' => 'Liability',
                'Other Expense' => 'Expense',
                'Other Income' => 'Equity',

            ];
    }

    protected function getProfitLossData($date, $oneYearPrev)
    {
        return Account::whereIn('account_type', ['Income', 'Expense'])
            ->whereHas('transactions', function ($q) use ($date) {
                $q->where('transaction_date', '<=', $date);
            })
            ->get();
    }

    protected function calculateNetProfit($profitLossData)
    {
        $netProfit = 0;
        foreach ($profitLossData as $account) {
            $debit = $account->transactions()->sum('debit');
            $credit = $account->transactions()->sum('credit');
            $account_type = $account->account_type;
            if ($account_type == 'Income') {
                $netProfit += round($credit - $debit, 2);
            } elseif ($account_type == 'Expense') {
                $netProfit -= round($debit - $credit, 2);
            }
        }

        return $netProfit;
    }

    public function calculateBalances()
    {
        $date = $this->date ??= date('Y-m-d');
        $carbonDate = Carbon::parse($date);
        $oneYearPrev = $carbonDate->subYear()->toDateString();
        $balanceCluster = [];
        $this->balSheetData = $this->getBalanceSheetData($this->date, $oneYearPrev);

        // Define account type categories
        $assetTypes = ['Current Asset', 'Non Current Asset', 'Cost of sales', 'Other Current Asset', 'Other Non Current Asset,AccountsReceivable', 'Bank'];
        $liabilityTypes = ['Current Liability', 'Non Current Liability', 'Other Current Liability', 'Other Non Current Liability'];
        $equityTypes = ['Equity', 'Income', 'Expense', 'Other Income'];

        // Initialize balances for each type
        $ledgerBalances = [
            'Asset' => 0,
            'Equity' => 0,
            'Liability' => 0,
            'Summary' => 0,
        ];

        $prevYearLedgerBalances = [
            'Asset' => 0,
            'Equity' => 0,
            'Liability' => 0,
            'Summary' => 0,
        ];

        // Loop through each account type: Asset, Liability, Equity, and Summary
        foreach (['Asset', 'Equity', 'Liability', 'Summary'] as $type) {
            foreach ($this->balSheetData as $account) {
                $balance = 0;
                $prevYearBalance = 0;
                $debit = 0;
                $prevYearDebit = 0;
                $credit = 0;
                $prevYearCredit = 0;

                // Calculate debits and credits for current and previous years
                $debit =
                    $account
                        ->transactions()
                        ->when($this->date, fn ($q) => $q->whereDate('transaction_date', '<=', $this->date))
                        ->sum('debit');

                $prevYearDebit = $account->transactions()->when($oneYearPrev, fn ($q) => $q->whereDate('transaction_date', '<=', $oneYearPrev))->sum('debit');

                $credit = $account
                    ->transactions()
                    ->when($this->date, fn ($q) => $q->whereDate('transaction_date', '<=', $this->date))
                    ->sum('credit');

                $prevYearCredit = $account->transactions()->when($oneYearPrev, fn ($q) => $q->whereDate('transaction_date', '<=', $oneYearPrev))->sum('credit');

                // Calculate balances based on account type
                if (in_array($account->account_type, $assetTypes)) {
                    // Asset types: Debit increases balance
                    $balance = round($debit - $credit, 2);
                    $prevYearBalance = round($prevYearDebit - $prevYearCredit, 2);

                    if ($balance < 0) {
                        $account->name .= ' (credit)';
                        $account->account_type = 'Liability';
                        $balance *= -1;
                    }
                    if ($prevYearBalance < 0) {
                        $account->name .= ' (credit)';
                        $account->account_type = 'Liability';
                        $prevYearBalance *= -1;
                    }
                } elseif (in_array($account->account_type, $liabilityTypes)) {
                    // Liability types: Credit increases balance
                    $balance = round($credit - $debit, 2);
                    $prevYearBalance = round($prevYearCredit - $prevYearDebit, 2);

                    if ($balance < 0) {
                        $account->name .= ' (debit)';
                        $account->account_type = 'Asset';
                        $balance *= -1;
                    }
                    if ($prevYearBalance < 0) {
                        $account->name .= ' (debit)';
                        $account->account_type = 'Asset';
                        $prevYearBalance *= -1;
                    }
                } elseif (in_array($account->account_type, $equityTypes)) {
                    // Equity types: Credit increases balance
                    $balance = round($credit - $debit, 2);
                    $prevYearBalance = round($prevYearCredit - $prevYearDebit, 2);
                }

                // Add balance to the respective ledger if account type matches
                if ($balance) {
                    if (($type === 'Asset' && in_array($account->account_type, $assetTypes)) || ($type === 'Liability' && in_array($account->account_type, $liabilityTypes)) || ($type === 'Equity' && in_array($account->account_type, $equityTypes))) {
                        $ledgerBalances[$type] += $balance;
                        $prevYearLedgerBalances[$type] += $prevYearBalance;
                    }
                }
            }
        }

        // Add calculated balances to balanceCluster with type keys
        foreach (['Asset', 'Equity', 'Liability', 'Summary'] as $type) {
            $balanceCluster[$type] = [
                'type' => $type,
                'ledgerBalance' => $ledgerBalances[$type],
                'prevYearLedgerBalance' => $prevYearLedgerBalances[$type],
            ];
        }

        $this->balanceCluster = $balanceCluster;

        return $this->balanceCluster;
    }
}
