<?php

namespace App\Livewire\Refunds;

use App\Models\Refund;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Refunds extends Component
{
    use WithPagination;

    public ?string $search;

    public function delete($id)
    {
        $refunds = Refund::findOrFail($id);
        $refunds->delete();

        return redirect()->route('refunds.index')->with('message.success', 'Refund has beeen deleted successfully');
    }

    public function render()
    {
        $refunds = Refund::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.refunds.refunds', compact('refunds'));
    }
}
