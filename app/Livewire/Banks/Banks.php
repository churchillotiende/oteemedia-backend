<?php

namespace App\Livewire\Banks;

use App\Models\Bank;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Banks extends Component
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
        $bank = Bank::findOrFail($this->deleteId);
        $bank->delete();

        return redirect()->route('banks.index')->with('message.success', 'Bank has beeen deleted successfully');
    }

    public function render()
    {
        $banks = Bank::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.banks.banks', compact('banks'));
    }
}
