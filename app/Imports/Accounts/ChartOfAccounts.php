<?php

namespace App\Imports\Accounts;

use App\Models\Account;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ChartOfAccounts implements ToCollection
{
    public function collection(Collection $rows)
    {
        $dataRows = $rows->slice(4);

        foreach ($dataRows as $row) {
            $account_code = $row[0];
            $account_name = $row[1];
            $account_type = $row[2];
            $system = $row[3];
            $account_currency = $row[4];
            $account_balance = $row[5];
            $description = $row[7];

            $account = Account::updateOrCreate(
                ['code' => $account_code],
                [
                    'name' => $account_name,
                    'account_type' => $account_type,
                    'currency' => $account_currency,
                    'opening_balance' => $account_balance,
                    'description' => $description,
                    'account_type_id' => 0,
                    'system' => $system,
                ]

            );
        }

    }
}
