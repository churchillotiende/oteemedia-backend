<?php

namespace App\Livewire\Currency;

use App\Models\Currency;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Currencies extends Component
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
        $currency = Currency::findOrFail($this->deleteId);
        $currency->delete();

        return redirect()->route('currency.index')->with('message.success', 'Currency has beeen deleted successfully');
    }

    public function render()
    {
        $currencies = Currency::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('currency', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.currency.currencies', compact('currencies'));
    }
}
