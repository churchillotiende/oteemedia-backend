<?php

namespace App\Livewire\Requisitions;

use App\Models\Procurement\Imprest;
use App\Models\Requisition as ModelsRequisition;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Requisition extends Component
{
    use WithPagination;

    public ?string $searchRequisition;

    public ?string $searchImprest;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function confirmDeleteImprest($id)
    {
        $this->deleteId = $id;
    }

    public function deleteImprest()
    {
        $imprest = Imprest::findOrFail($this->deleteId);
        $imprest->items()->delete();
        $imprest->delete();

        return redirect()->route('requisition.index')->with('message.success', 'Imprest has beeen deleted successfully');
    }

    public function delete()
    {
        $requisition = ModelsRequisition::findOrFail($this->deleteId);
        $requisition->items()->delete();
        $requisition->delete();

        return redirect()->route('requisition.index')->with('message.success', 'Requisition has beeen deleted successfully');
    }

    public function render()
    {
        $imprestsQuerySet = Imprest::query()
            ->orderByDesc('id')
            ->whereNull('deleted_at')
            ->when(! empty($this->search), fn (Builder $q) => $q->where('reference_no', 'like', "%{$this->searchRequisition}%"));
        $imprests = $imprestsQuerySet->paginate(10);

        $requisitionQuerySet = ModelsRequisition::query()
            ->whereNull('deleted_at')
            ->orderByDesc('id')
            ->when(! empty($this->search), fn (Builder $q) => $q->where('reference_no', 'like', "%{$this->searchImprest}%"));

        $requisitions = $requisitionQuerySet->paginate(10);

        return view('livewire.requisitions.requisition', compact('requisitions', 'imprests'));
    }
}
