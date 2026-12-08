<?php

namespace App\Exports\Accounts;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ExpensesImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        //Skip the header row and get the data
        $dataRows = $rows->slice(1);

        foreach ($dataRows as $row) {

        }
    }
}
