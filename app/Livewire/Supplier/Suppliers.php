<?php

namespace App\Livewire\Supplier;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Suppliers extends Component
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
        $supplier = Supplier::findOrFail($this->deleteId);
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('message.success', 'Supplier has beeen deleted successfully');
    }

    public function render()
    {
        $suppliers = Supplier::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.supplier.suppliers', compact('suppliers'));
    }

    public function uploadSuppliersInBulk()
    {
        dd('uploading');
    }
}
