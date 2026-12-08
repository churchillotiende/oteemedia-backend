<?php

namespace App\Livewire\Invoices;

use App\Models\Invoice as ModelsInvoice;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Invoice extends Component
{
    use WithPagination;

    public ?int $supplier_id;

    public ?string $invoice_status;

    public ?string $payment_status;

    public $deleteId;

    #[Url]
    public ?string $search;

    public ?Collection $suppliers;

    public $startDate;

    public $endDate;

    public function mount()
    {
        $this->suppliers = Supplier::query()->select('name', 'id')->get();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function render()
    {
        $total = ModelsInvoice::sum('total');

        $inv = ModelsInvoice::all();
        $a = [];
        foreach ($inv as $value) {
            array_push($a, $value->paid());
        }

        $paid = round(array_sum($a));
        $outstanding = $total - $paid;

        $invoices = ModelsInvoice::query()
            ->orderByDesc('id')
            ->when(! empty($this->search), fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%"))
            ->when(
                ! empty($this->invoice_status),
                fn (Builder $q) => $q->where([
                    ['due_date', '>', Carbon::today()],
                    // TODO::change status for filtering
                    // ["status", 'like', "%{$this->invoice_status}%"],
                ]),
            )
            ->when(! empty($this->payment_status), fn (Builder $q) => $q->where('status', 'like', "%{$this->payment_status}%"))

            ->when(! empty($this->startDate), function (Builder $q) {
                $q->whereDate('invoice_date', '>=', $this->startDate);
            })
            ->when(! empty($this->payment_status), fn (Builder $q) => $q->where('status', 'like', "%{$this->payment_status}%"))

            ->when(! empty($this->endDate), function (Builder $q) {
                $q->whereDate('invoice_date', '<=', $this->endDate);
            })
            ->paginate(10);

        return view('livewire.invoices.invoice', compact('invoices', 'total', 'outstanding'));
    }

    public function delete()
    {
        $invoice = ModelsInvoice::findOrFail($this->deleteId);
        $invoice->items()->delete();
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success.message', 'Invoice deleted successfully.');
    }
}
