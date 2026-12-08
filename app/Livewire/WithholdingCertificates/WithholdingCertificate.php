<?php

namespace App\Livewire\WithholdingCertificates;

use App\Models\WithholdingCertificate as ModelsWithholdingCertificate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class WithholdingCertificate extends Component
{
    use WithPagination;

    public $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $withholdingCertificate = ModelsWithholdingCertificate::findOrFail($this->deleteId);
        $withholdingCertificate->delete();

        return redirect()->route('clients.index')->with('message.success', 'Withholding Certificate has beeen deleted successfully');
    }

    public function render()
    {
        $withholdingCertificates = ModelsWithholdingCertificate::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.withholding-certificates.withholding-certificate', compact('withholdingCertificates'));
    }
}
