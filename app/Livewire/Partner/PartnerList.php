<?php

namespace App\Livewire\Partner;

use App\Models\Partner;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\WithPagination;

class PartnerList extends Component
{
    use WithPagination;

    public $deleteId;

    // public function mount()
    // {
    //     $this->partners = Partner::orderBy('name')->get();
    // }

    public function render()
    {
        $partners = Partner::orderBy('name')->paginate(10);

        return view('livewire.partner.partner-list', compact('partners'));
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function exportPdf()
    {
        $partners = Partner::orderBy('name')->get();
        $pdfContent = Pdf::loadView('livewire.printables.partner_report', [
            'partners' => $partners,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Partner.pdf'
        );
    }

    public function delete()
    {
        $partner = Partner::findorfail($this->deleteId);

        $partner->delete();
        session()->flash('message.success', ' Partner has been deleted successfully!');

        return redirect()->route('partner.list');
    }
}
