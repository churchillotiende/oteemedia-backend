<?php

namespace App\Livewire\Taxes;

use App\Models\Tax as ModelsTax;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Tax extends Component
{
    use WithPagination;

    public ?string $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $tax = ModelsTax::findOrFail($this->deleteId);
        $tax->delete();
        session()->flash('success', 'Tax has beeen deleted successfully');

        return redirect()->route('taxes.index');
    }

    public function render()
    {
        $taxes = ModelsTax::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.taxes.tax', compact('taxes'));
    }
}
