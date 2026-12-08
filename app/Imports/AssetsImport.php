<?php

namespace App\Imports;

use App\Models\Asset;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class AssetsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $dataRows = $rows->slice(1);

        foreach ($dataRows as $row) {
            $asset_name = $row[0];
            $cost_of_aquisition = $row[1];
            $category = $row[2];
            $date_of_aquisition = Date::excelToDateTimeObject($row[4])->format('d/m/Y');
            // assuming the data comes from the Request object, change if appropriate
            $formattedDate = Carbon::createFromFormat('d/m/Y', $date_of_aquisition);

            $asset = Asset::updateOrCreate([
                'name' => $asset_name,
                'purchase_date' => $formattedDate,
                'purchase_amount' => $cost_of_aquisition,
                'category' => $category,
            ]);
        }
    }
}
