<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BalanceSheetExport implements FromView
{
    protected $params;

    public function __construct($params)
    {
        $this->params = $params;
    }

    public function view(): View
    {
        return view('livewire.printables.balance_sheet_excel', [
            'params' => $this->params,
            'date' => $this->params['date'],
            'oneYearPrev' => $this->params['oneYearPrev'],
            'dates' => $this->params['dates'],
            'net_profit' => $this->params['net_profit'],
            'accounts' => $this->params['accounts'],
            'account_types' => $this->params['account_types'],
        ]);
    }
}
