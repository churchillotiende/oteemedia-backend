<?php

namespace App\Imports;

use App\Models\Bank;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class BanksImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // Skip the header row and get the data
        $dataRows = $rows->slice(1);

        // Loop through the data rows
        foreach ($dataRows as $row) {
            // Get the bank details
            $bankName = $row[0];
            $bankCode = $row[1];

            // Find or create the bank
            $bank = Bank::updateOrCreate(
                ['code' => $bankCode],
                ['name' => $bankName, 'swift' => null]
            );

            // Loop through the branches for the current bank
            for ($i = 2; $i < count($row); $i += 2) {
                $branchCode = $row[$i];
                $branchName = $row[$i + 1];

                // Create or update bank branches
                $bank->bankBranches()->updateOrCreate(
                    ['branch_code' => $branchCode],
                    ['branch_name' => $branchName]
                );
            }
        }
    }
}
