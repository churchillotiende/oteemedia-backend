<?php

namespace App\Livewire\Payments;

use App\Models\Invoice as ModelsInvoice;
use App\Models\Payment as ModelsPayment;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class Payment extends Component
{
    public ?string $search;

    use WithPagination;

    public ?int $supplier_id;

    public ?string $invoice_status;

    public ?string $payment_status;

    public $deleteId;

    public ?Collection $suppliers;

    public $startDate;

    public $endDate;

    public ?float $total_withheld_amount;

    public function mount()
    {
        $this->suppliers = Supplier::query()->select('name', 'id')->get();
        $this->total_withheld_amount = ModelsInvoice::totalWithheldAmount();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $payment = ModelsPayment::findOrFail($this->deleteId);
        $payment->delete();

        return redirect()->route('payments.index')->with('message.success', 'Payment has beeen deleted successfully');
    }

    public function render()
    {
        $total = ModelsInvoice::sum('total');

        $inv = ModelsInvoice::all();
        $a = [];
        foreach ($inv as $value) {
            array_push($a, $value->paid());
        }

        $paid = array_sum($a);
        $outstanding = $total - ($paid + $this->total_withheld_amount);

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

            ->when(! empty($this->payment_status), fn (Builder $q) => $q->where('status', 'like', "%{$this->payment_status}%"))

            ->when(! empty($this->startDate), function (Builder $q) {
                $q->whereDate('invoice_date', '>=', $this->startDate);
            })
            ->when(! empty($this->payment_status), fn (Builder $q) => $q->where('status', 'like', "%{$this->payment_status}%"))

            ->when(! empty($this->endDate), function (Builder $q) {
                $q->whereDate('invoice_date', '<=', $this->endDate);
            })
            ->paginate(10);

        return view('livewire.payments.payment', compact('invoices', 'total', 'outstanding', 'paid'));
    }
}
