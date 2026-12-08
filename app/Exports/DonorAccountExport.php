<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DonorAccountExport implements FromView
{
    protected $statementOnAccount;

    protected $groupTotals;

    protected $grandTotals;

    public function __construct($statementOnAccount, $groupTotals, $grandTotals)
    {
        $this->statementOnAccount = $statementOnAccount;
        $this->groupTotals = $groupTotals;
        $this->grandTotals = $grandTotals;
    }

    public function view(): View
    {
        return view('exports.donor-account', [
            'groups' => $this->statementOnAccount,
            'groupTotals' => $this->groupTotals,
            'grandTotals' => $this->grandTotals,
        ]);
    }
}
