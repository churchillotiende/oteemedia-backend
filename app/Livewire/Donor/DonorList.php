<?php

namespace App\Livewire\Donor;

use App\Models\Donor;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\WithPagination;

class DonorList extends Component
{
    use WithPagination;

    public $deleteId;

    public function mount()
    {
        // $this->donors = Donor::orderBy('name')->get();
        //  dd($this->donors);
    }

    public function render()
    {
        $donors = Donor::with('thematicAreas')->orderBy('name')->paginate(10);

        // dd($donors);
        return view('livewire.donor.donor-list', compact('donors'));
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function exportPdf()
    {
        $donors = Donor::orderBy('name')->get();
        $pdfContent = Pdf::loadView('livewire.printables.donor_report', [
            'donors' => $donors,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Donor.pdf'
        );
    }

    public function delete()
    {
        $donor = Donor::findorfail($this->deleteId);
        $donor->delete();

        session()->flash('message.success', 'Donor deleted successfully');

        return redirect()->route('donor.list');
    }
}
