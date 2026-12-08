<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Services\Shared\BrowsershotConfigService;

use function Spatie\LaravelPdf\Support\pdf;

class ExportSuppliers extends Controller
{
    public function __invoke()
    {

        $suppliers = Supplier::query()
            ->with('country')
            ->get();

        $data = [];

        $suppliers->each(function (Supplier $supplier) use (&$data) {
            $data[] = [
                '$supplier_id' => $supplier->id,
                'name' => $supplier->name,
                'email' => $supplier->email,
                'phone' => $supplier->phone_number,
                'country' => $supplier->country->name,
            ];
        });

        return pdf()
            ->view('pdf.supplier.suppliers', ['data' => $data])
            ->withBrowsershot((new BrowsershotConfigService)())
            ->format('a4')
            ->name('Supplers.pdf');
    }
}
