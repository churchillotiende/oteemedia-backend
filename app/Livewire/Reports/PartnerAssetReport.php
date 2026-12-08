<?php

namespace App\Livewire\Reports;

use App\Mail\AssetReportMail;
use App\Models\Asset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class PartnerAssetReport extends Component
{
    public $selectedAsset;

    public $existingAssets;

    public $selectedModelNumber;

    public $existingModelNumbers;

    public $existingStatus;

    public $selectedStatus;

    public function mount()
    {
        $this->existingAssets = Asset::pluck('name')->all();
        $this->existingModelNumbers = Asset::pluck('model')->all();
        $this->existingStatus = Asset::pluck('status')->all();
    }

    public function sendEmail()
    {
        Log::info('Hit Send Email');
        $assets = Asset::all();
        $pdfContent = Pdf::loadView('livewire.printables.asset_report', [
            'assets' => $assets,
        ]);
        Log::info('Hit Send Email 1');
        Mail::to('derrickmbugua50@gmail.com')->send(new AssetReportMail(
            $pdfContent
        ));
        Log::info('Hit Send Email 2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('partner.asset-report');
    }

    public function exportPdf()
    {
        $assets = Asset::all();
        $pdfContent = Pdf::loadView('livewire.printables.asset_report', [
            'assets' => $assets,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Assets.pdf'
        );
    }

    public function render()
    {
        // $assets = Asset::with('user')
        //     ->whereHas('user', function ($query) {
        //         $query->where('user_id', auth()->user()->id);
        //     })
        //     ->paginate(10);

        $query = Asset::with('user')
            ->whereHas('user', function ($query) {
                $query->where('user_id', auth()->user()->id);
            });

        if ($this->selectedModelNumber) {
            $query->where('model', $this->selectedModelNumber);
        } elseif ($this->selectedAsset) {
            $query->where('name', $this->selectedAsset);
        } elseif ($this->selectedStatus) {
            $query->where('status', $this->selectedStatus);
        }

        $assets = $query->paginate(10);

        return view('livewire.reports.partner-asset-report', compact('assets'));
    }
}
