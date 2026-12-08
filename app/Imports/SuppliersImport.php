<?php

namespace App\Imports;

use App\Models\Supplier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class SuppliersImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $dataRows = $rows->slice(2);

        foreach ($dataRows as $row) {
            $supplier = new Supplier;
            $supplier->name = $row[1];
            $supplier->supplier_type = $row[2];
            $supplier->phone_number = $row[3];
            $supplier->email = $row[4];
            $supplier->country_id = $row[5];
            $supplier->save();
        }
    }
}
