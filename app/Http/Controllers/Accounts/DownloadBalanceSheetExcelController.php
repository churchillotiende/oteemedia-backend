<?php

namespace App\Http\Controllers\Accounts;

use App\Exports\BalanceSheetExport;
use App\Http\Controllers\Controller;
use App\Models\Account;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class DownloadBalanceSheetExcelController extends Controller
{
    public function __invoke(int $balance_sheet_id)
    {
        // Assuming you fetch data based on balance_sheet_id and prepare the $params
        $date = now()->format('Y-m-d');
        $carbonDate = Carbon::parse($date);
        $oneYearPrev = $carbonDate->subYear()->toDateString();

        $bal_sheet_q = Account::query();
        $profit_loss_q = Account::query();

        // if ($date) {
        //     // balance sheet accounts
        //     $bal_sheet_q->whereIn('account_type', ['Asset', 'Equity', 'Liability'])
        //         ->where(function ($q) use ($date, $oneYearPrev) {
        //             $q->whereHas('transactions', function ($q) use ($date) {
        //                 $q->whereDate('transaction_date', '<=', $date);
        //             })
        //                 ->orWhereHas('transactions', function ($q) use ($oneYearPrev) {
        //                     $q->whereDate('transaction_date', '<=', $oneYearPrev);
        //                 });
        //         });

        //     // profit & loss accounts
        //     $profit_loss_q->whereIn('account_type', ['Income', 'Expense'])
        //         ->whereHas('transactions', function ($q) use ($date) {
        //             $q->where('transaction_date', '<=', $date);
        //         });
        // } else {
        //     // balance sheet accounts
        //     $bal_sheet_q->where(function ($q) use ($oneYearPrev) {
        //         $q->whereHas('transactions', function ($q) use ($oneYearPrev) {
        //             $q->whereDate('transaction_date', '<=', $oneYearPrev);
        //         });
        //     })->orWhereHas('transactions')->whereIn('account_type', ['Asset', 'Equity', 'Liability']);

        //     // profit & loss accounts
        //     $profit_loss_q->whereHas('transactions')->whereIn('account_type', ['Income', 'Expense']);
        // }

        // compute profit and loss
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

        // fetch balance sheet accounts
        $accounts = $bal_sheet_q->get();
        $bg_styles = ['bg-info', 'bg-purple', 'bg-secondary', 'bg-danger'];

        $dates = [0, $date];
        $account_types = ['Assets', 'Equity', 'Expenses', 'Liabilities', 'Income'];
        $params = compact('accounts', 'account_types', 'dates', 'net_profit', 'date', 'oneYearPrev');

        $time = now()->format('HIs');

        return Excel::download(new BalanceSheetExport($params), "balance sheet #{$balance_sheet_id} - {$time}.xlsx");
    }
}
