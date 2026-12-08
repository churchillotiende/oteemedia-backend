<?php

namespace App\Livewire\PurchaseOrders;

use App\Models\PurchaseOrder as ModelsPurchaseOrder;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class PurchaseOrder extends Component
{
    public $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $purchaseOrder = ModelsPurchaseOrder::findOrFail($this->deleteId);
        $purchaseOrder->delete();

        return redirect()->route('purchase-orders.index')->with('success.message', 'Purchase Order deleted successfully.');
    }

    public function render()
    {
        $purchaseOrders = ModelsPurchaseOrder::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_no', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.purchase-orders.purchase-order', compact('purchaseOrders'));
    }
}
