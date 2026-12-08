<?php

namespace App\Livewire\Reports;

use App\Mail\AssetReportMail;
use App\Models\Asset;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class AssetReport extends Component
{
    use WithPagination;

    public $selectedAsset;

    public $existingAssets;

    public $selectedModelNumber;

    public $existingModelNumbers;

    public $selectedCategory;

    public function mount()
    {
        $this->existingAssets = Asset::distinct()->pluck('name')->all();
        $this->existingModelNumbers = Asset::pluck('model')->all();
    }

    public function render()
    {

        $query = Asset::orderBy('name');

        if ($this->selectedModelNumber) {
            $query->where('model', $this->selectedModelNumber);
        } elseif ($this->selectedAsset) {
            $query->where('name', $this->selectedAsset);
        } elseif ($this->selectedCategory) {
            $query->where('category', $this->selectedCategory);
        }

        $assets = $query->paginate(10);

        $existingCategories = Asset::distinct()->pluck('category')->all();

        return view('livewire.reports.asset-report', compact('assets', 'existingCategories'));
    }

    public function sendEmail()
    {
        Log::info('Hit Send Email');
        $assets = Asset::all();
        $pdfContent = Pdf::loadView('livewire.printables.asset_report', [
            'assets' => $assets,
        ]);
        Log::info('Hit Send Email 1');
        /** @var \App\Models\User $user */
        $user = Auth::user();
        Mail::to($user->email)->send(new AssetReportMail(
            $pdfContent
        ));
        Log::info('Hit Send Email 2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('report.asset');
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
}
