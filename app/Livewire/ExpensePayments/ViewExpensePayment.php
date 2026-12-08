<?php

namespace App\Livewire\ExpensePayments;

use App\Models\ExpensePayment;
use App\Models\Mediable;
use Livewire\Component;
use Storage;

class ViewExpensePayment extends Component
{
    public ?ExpensePayment $expensePayment;

    public ?array $media;

    public function mount($id)
    {
        $this->expensePayment = ExpensePayment::findOrFail($id);
        $this->media = $this->expensePayment->mediables->map(fn (Mediable $mediable) => (object) [
            'id' => $mediable->id,
            'name' => $mediable->media->name,
            'path' => Storage::url($mediable->media->path),
        ])->toArray();
    }

    public function render()
    {
        return view('livewire.expense-payments.view-expense-payment');
    }
}
