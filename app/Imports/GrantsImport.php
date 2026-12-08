<?php

namespace App\Imports;

use App\Models\Grant;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class GrantsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        //Skip the header row and get the data

        $dataRows = $rows->slice(1);

        foreach ($dataRows as $row) {

            // Ge the grant details

            $referenceNumber = $row[0];
            $donorId = $row[1];
            $projectId = $row[2];
            $date = $row[3];
            $amount = $row[4];
            $accountId = $row[5];
            $bankAccountId = $row[6];
            $notes = $row[7];

            $grant = Grant::updateOrCreate(
                [
                    'reference_number' => $referenceNumber,
                    'donor_id' => $donorId,
                    'project_id' => $projectId,
                    'date' => $date,
                    'amount' => $amount,
                    'account_id' => $accountId,
                    'bank_account_id' => $bankAccountId,
                    'notes' => $notes,

                ]
            );
        }
    }
}
