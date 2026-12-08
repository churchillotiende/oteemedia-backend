<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class TbReports implements ToCollection
{
    public function collection(Collection $rows)
    {
        //Skip the header and get the data
        $dataRows = $rows->slice(1);

        // Loop through the data rows

        foreach ($dataRows as $row) {
            // Get the bank details
            $bankName = $row[0];
        }
    }
}
