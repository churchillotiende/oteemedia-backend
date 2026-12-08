<?php

namespace App\Livewire\FinancialReports;

use App\Mail\BalanceSheet;
use App\Models\Account;
use App\Services\Accounts\Reports\BalanceSheetService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Livewire\Component;
use Mail;
use Rap2hpoutre\FastExcel\FastExcel;

class ViewBalanceSheet extends Component
{
    public $date;

    public ?array $emails;

    public function mount()
    {
        $this->emails = [''];
    }

    public function render()
    {
        $bg_styles = ['bg-info', 'bg-purple', 'bg-secondary', 'bg-danger'];

        $balanceSheetService = app(BalanceSheetService::class);
        $noncurrentLiabilitiesValue = $balanceSheetService->generateReport()['noncurrentLiabilitiesValue']['currentValue'];
        $noncurrentLiabilitiesOneYearPrevValue = $balanceSheetService->generateReport()['noncurrentLiabilitiesValue']['oneYearPrevValue'];
        $equityOneYearPrevValue = $balanceSheetService->generateReport()['equityValue']['oneYearPrevValue'];
        $equityValue = $balanceSheetService->generateReport()['equityValue']['currentValue'];
        $currentAssetsValue = $balanceSheetService->generateReport()['currentAssetsValue']['currentValue'];
        $currentAssetsOneYearPrevValue = $balanceSheetService->generateReport()['currentAssetsValue']['oneYearPrevValue'];
        $noncurrentAssetsValue = $balanceSheetService->generateReport()['noncurrentAssetsValue']['currentValue'];
        $noncurrentAssetsOneYearPrevValue = $balanceSheetService->generateReport()['noncurrentAssetsValue']['oneYearPrevValue'];
        $fixedAssetsValue = $balanceSheetService->generateReport()['fixedAssetsValue']['currentValue'];
        $fixedAssetsOneYearPrevValue = $balanceSheetService->generateReport()['fixedAssetsValue']['oneYearPrevValue'];
        $currentLiabilitiesValue = $balanceSheetService->generateReport()['currentLiabilitiesValue']['currentValue'];
        $currentLiabilitiesOneYearPrevValue = $balanceSheetService->generateReport()['currentLiabilitiesValue']['oneYearPrevValue'];

        $bankOneYearPrevValue = $balanceSheetService->generateReport()['bankValue']['oneYearPrevValue'];
        $bankValue = $balanceSheetService->generateReport()['bankValue']['currentValue'];
        $otherCurrentAssetsValue = $balanceSheetService->generateReport()['otherCurrentAssetsValue']['currentValue'];
        $otherCurrentAssetsOneYearPrevValue = $balanceSheetService->generateReport()['otherCurrentAssetsValue']['oneYearPrevValue'];
        $accountsReceivableValue = $balanceSheetService->generateReport()['accountsReceivableValue']['currentValue'];
        $accountsReceivableOneYearPrevValue = $balanceSheetService->generateReport()['accountsReceivableValue']['oneYearPrevValue'];
        $othercurrentLiabilitiesValue = $balanceSheetService->generateReport()['othercurrentLiabilitiesValue']['currentValue'];
        $othercurrentLiabilitiesOneYearPrevValue = $balanceSheetService->generateReport()['othercurrentLiabilitiesValue']['oneYearPrevValue'];
        $accountsPayableValue = $balanceSheetService->generateReport()['accountsPayableValue']['currentValue'];
        $accountsPayableOneYearPrevValue = $balanceSheetService->generateReport()['accountsPayableValue']['oneYearPrevValue'];
        $incomeOneYearPrevValue = $balanceSheetService->generateReport()['incomeValue']['oneYearPrevValue'];
        $incomeValue = $balanceSheetService->generateReport()['incomeValue']['currentValue'];
        $otherIncomeValue = $balanceSheetService->generateReport()['otherIncomeValue']['currentValue'];
        $otherIncomeOneYearPrevValue = $balanceSheetService->generateReport()['otherIncomeValue']['oneYearPrevValue'];

        $oneYearPrev = $balanceSheetService->generateReport()['oneYearPrev'];
        $date = $balanceSheetService->generateReport()['date'];
        $net_profit = $balanceSheetService->generateReport()['netProfit'];
        $accounts = $balanceSheetService->generateReport()['balSheetData'];
        $bg_styles = $balanceSheetService->generateReport()['bg_styles'];

        $totalCurrentAssets = $currentAssetsValue + $bankValue + $otherCurrentAssetsValue + $accountsReceivableValue;
        $totalOneYearPrevCurrentAssets = $currentAssetsOneYearPrevValue + $noncurrentAssetsOneYearPrevValue + $bankOneYearPrevValue + $otherCurrentAssetsOneYearPrevValue + $accountsReceivableOneYearPrevValue;

        $totalNonCurrentAssets = $noncurrentAssetsValue + $fixedAssetsValue;
        $totalNonCurrentAssetsOneYearPrevValue = $noncurrentAssetsOneYearPrevValue + $fixedAssetsOneYearPrevValue;

        $totalCurrentLiabilities = $currentLiabilitiesValue + $othercurrentLiabilitiesValue + $accountsPayableValue;
        $totalOneYearPrevCurrentLiabilities = $currentLiabilitiesOneYearPrevValue + $othercurrentLiabilitiesOneYearPrevValue + $accountsPayableOneYearPrevValue;

        $totalNonCurrentLiabilities = $noncurrentLiabilitiesValue;
        $totalOneYearPrevValueNonCurrentLiabilities = $noncurrentLiabilitiesOneYearPrevValue;

        $totalEquityValue = $equityValue + $incomeValue + $otherIncomeValue;
        $totalEquityOneYearPrevValue = $equityOneYearPrevValue + $incomeOneYearPrevValue + $otherIncomeOneYearPrevValue;

        return view('livewire.financial-reports.view-balance-sheet',
            compact('currentAssetsValue',
                'currentAssetsOneYearPrevValue', 'noncurrentAssetsValue',
                'noncurrentAssetsOneYearPrevValue', 'currentLiabilitiesValue', 'totalNonCurrentAssets', 'totalNonCurrentAssetsOneYearPrevValue',
                'currentLiabilitiesOneYearPrevValue', 'noncurrentLiabilitiesValue',
                'incomeValue', 'totalNonCurrentLiabilities', 'totalOneYearPrevValueNonCurrentLiabilities',
                'otherIncomeValue', 'otherIncomeOneYearPrevValue',
                'totalCurrentAssets', 'totalOneYearPrevCurrentAssets', 'totalCurrentLiabilities', 'totalOneYearPrevCurrentLiabilities',
                'totalEquityValue', 'totalEquityOneYearPrevValue',
                'noncurrentLiabilitiesOneYearPrevValue', 'equityValue', 'accountsPayableOneYearPrevValue',
                'equityOneYearPrevValue', 'accounts', 'bg_styles', 'net_profit', 'accountsPayableValue',
                'accountsReceivableValue',
                'date', 'oneYearPrev', 'bankOneYearPrevValue', 'bankValue', 'accountsReceivableOneYearPrevValue', 'otherCurrentAssetsValue', 'otherCurrentAssetsOneYearPrevValue', 'othercurrentLiabilitiesValue'));
    }

    public function printBalanceSheetExcel()
    {
        $balanceSheetService = app(BalanceSheetService::class);
        $accounts = $balanceSheetService->generateReport()['balSheetData'];
        $date = now(); // Replace with your date logic
        $oneYearPrev = now()->subYear(); // Replace with your date logic
        $accountTypeMap = $balanceSheetService->generateReport()['accountTypes'];

        $data = collect();
        $totals = [
            'Asset' => 0,
            'Liability' => 0,
            'Equity' => 0,
        ];

        // Process accounts by type
        foreach (['Asset', 'Liability', 'Equity'] as $type) {
            $data->push([
                'Account Type' => "{$type} Accounts",
                'Account Number' => '',
                'Account Name' => '',
                'Balance (Current)' => '',
                'Balance (Previous Year)' => '',
            ]);

            foreach ($accounts as $account) {
                if (isset($accountTypeMap[$account->account_type]) && $accountTypeMap[$account->account_type] === $type) {
                    // Calculate balances
                    $currentDebit = $account->transactions()
                        ->whereDate('transaction_date', '<=', $date)
                        ->sum('debit');
                    $currentCredit = $account->transactions()
                        ->whereDate('transaction_date', '<=', $date)
                        ->sum('credit');
                    $prevDebit = $account->transactions()
                        ->whereDate('transaction_date', '<=', $oneYearPrev)
                        ->sum('debit');
                    $prevCredit = $account->transactions()
                        ->whereDate('transaction_date', '<=', $oneYearPrev)
                        ->sum('credit');

                    $currentBalance = $type === 'Asset' ? $currentDebit - $currentCredit : $currentCredit - $currentDebit;
                    $prevBalance = $type === 'Asset' ? $prevDebit - $prevCredit : $prevCredit - $prevDebit;

                    $totals[$type] += $currentBalance;

                    // Add to data
                    $data->push([
                        'Account Type' => $type,
                        'Account Number' => $account->number,
                        'Account Name' => $account->name,
                        'Balance (Current)' => number_format($currentBalance, 2),
                        'Balance (Previous Year)' => number_format($prevBalance, 2),
                    ]);
                }
            }
        }

        // Add summary
        $netProfit = $totals['Equity'] - $totals['Liability']; // Replace with actual net profit calculation
        $summary = $totals['Asset'] === ($totals['Equity'] + $netProfit + $totals['Liability']) ? '' : ' (Mismatch)';

        $data->push([
            'Account Type' => 'Summary',
            'Account Number' => '',
            'Account Name' => "Asset = Equity + (Revenue - Expense) + Liability{$summary}",
            'Balance (Current)' => number_format($totals['Asset'], 2),
            'Balance (Previous Year)' => '',
        ]);

        // Generate Excel
        return (new FastExcel($data))->download('BalanceSheet.xlsx');
    }

    public function printBalanceSheetPDF()
    {
        $date = $this->date ??= date('Y-m-d');
        $dates = [0, $date];
        $account_types = ['Assets', 'Equity', 'Expenses', 'Liabilities', 'Income'];
        $balanceSheetService = app(BalanceSheetService::class);
        $balanceCluster = $balanceSheetService->calculateBalances();
        $asset_bal = $balanceCluster['Asset']['ledgerBalance'] ?? 0;
        $equity_bal = $balanceCluster['Equity']['ledgerBalance'] ?? 0;
        $liability_bal = $balanceCluster['Liability']['ledgerBalance'] ?? 0;
        $oneYearPrev = $balanceSheetService->generateReport()['oneYearPrev'];
        $date = $balanceSheetService->generateReport()['date'];
        $net_profit = $balanceSheetService->generateReport()['netProfit'];
        $accounts = $balanceSheetService->generateReport()['balSheetData'];

        $accountTypeMap = $balanceSheetService->generateReport()['accountTypes'];

        $params = [
            'accounts' => $accounts,
            'account_types' => $account_types,
            'dates' => $dates,
            'date' => $date,
            'balanceCluster' => $balanceCluster,
            'oneYearPrev' => $oneYearPrev,
            'net_profit' => $net_profit,
            'asset_bal' => $asset_bal,
            'equity_bal' => $equity_bal,
            'liability_bal' => $liability_bal,
            'accountTypeMap' => $accountTypeMap,
        ];

        $pdfContent = Pdf::loadView('livewire.printables.balance_sheet', $params)->output();

        return response()->streamDownload(fn () => print $pdfContent, 'BalanceSheet.pdf');
    }

    public function sendBalanceSheet()
    {
        $this->validate(
            [
                'emails' => 'required|array|min:1',
                'emails.*' => 'required|string|email',
            ],
            [
                'emails.*.required' => 'This field is required',
                'emails.*.email' => 'Email Address #:position is invalid',
            ],
        );

        $date = $this->date ??= date('Y-m-d');
        $carbonDate = Carbon::parse($date);
        $oneYearPrev = $carbonDate->subYear()->toDateString();

        $bal_sheet_q = Account::query();
        $profit_loss_q = Account::query();

        if ($date) {
            // balance sheet accounts
            $bal_sheet_q->whereIn('account_type', ['Asset', 'Equity', 'Liability'])->where(function ($q) use ($date, $oneYearPrev) {
                $q->whereHas('transactions', function ($q) use ($date) {
                    $q->whereDate('transaction_date', '<=', $date);
                })->orWhereHas('transactions', function ($q) use ($oneYearPrev) {
                    $q->whereDate('transaction_date', '<=', $oneYearPrev);
                });
            });

            // profit & loss accounts
            $profit_loss_q->whereIn('account_type', ['Income', 'Expense'])->whereHas('transactions', function ($q) use ($date) {
                $q->where('transaction_date', '<=', $date);
            });
        } else {
            // balance sheet accounts
            $bal_sheet_q
                ->where(function ($q) use ($oneYearPrev) {
                    $q->whereHas('transactions', function ($q) use ($oneYearPrev) {
                        $q->whereDate('transaction_date', '<=', $oneYearPrev);
                    });
                })
                ->orWhereHas('transactions')
                ->whereIn('account_type', ['Asset', 'Equity', 'Liability']);

            // profit & loss accounts
            $profit_loss_q->whereHas('transactions')->whereIn('account_type', ['Income', 'Expense']);
        }

        // // compute profit and loss
        $net_profit = 0;
        $net_accounts = $profit_loss_q->get();
        foreach ($net_accounts as $account) {
            $debit = $account->transactions()->sum('debit');
            $credit = $account->transactions()->sum('credit');
            $account_type = $account->account_type;
            if ($account_type == 'Income') {
                $credit_balance = round($credit - $debit, 2);
                $net_profit += $credit_balance;
            } elseif ($account_type == 'Expense') {
                $debit_balance = round($debit - $credit, 2);
                $net_profit -= $debit_balance;
            }
        }

        // // fetch balance sheet accounts
        $accounts = $bal_sheet_q->get();
        $bg_styles = ['bg-info', 'bg-purple', 'bg-secondary', 'bg-danger'];
        $dates = [0, $date];
        $account_types = ['Assets', 'Equity', 'Expenses', 'Liabilities', 'Income'];

        $pdfContent = Pdf::loadView('livewire.printables.balance_sheet', [
            'date' => $date,
            'oneYearPrev' => $oneYearPrev,
            'dates' => $dates,
            'net_profit' => $net_profit,
            'accounts' => $accounts,
            'account_types' => $account_types,
        ]);

        foreach ($this->emails as $email) {
            Mail::to($email)->send(new BalanceSheet($pdfContent, $date));
        }

        return redirect()->route('balance-sheet')->with('message.success', 'Sending emails in the background.');
    }

    public function addEmail(): void
    {
        $this->emails[] = '';
    }

    public function removeEmails(int $idx): void
    {
        array_splice($this->emails, $idx, 1);
    }
}
