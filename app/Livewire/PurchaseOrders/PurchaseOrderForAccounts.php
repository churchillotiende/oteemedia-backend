<?php

namespace App\Livewire\PurchaseOrders;

use App\Models\PurchaseOrder;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseOrderForAccounts extends Component
{
    use WithPagination;

    public ?string $search;

    public function render()
    {
        $purchaseOrders = PurchaseOrder::query()
            ->orderByDesc('id')

            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_no', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.purchase-orders.purchase-order-for-accounts', compact('purchaseOrders'));
    }
}
