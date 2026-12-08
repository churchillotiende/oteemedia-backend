<?php

namespace App\Livewire\Invoices;

use App\Models\Account;
use App\Models\Donor;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\Shared\CurrencyConversionRate;
use App\Models\Shared\SystemCode;
use App\Models\Supplier;
use App\Models\Tax;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditInvoice extends Component
{
    public ?Collection $suppliers;

    public $fields = [];

    public $taxes = [];

    public $bankAccounts = [];

    public $accounts = [];

    public $supplier_id;

    public $reference_number;

    public $invoice_date;

    public $due_date;

    public $tax;

    public $tax_type;

    public $exchange_rate;

    public $title;

    public $subtotal;

    public $tax_amount;

    public $total;

    public $bank_account_id;

    public $account_id;

    public $terms;

    public $notes;

    public $generated_by;

    public $status;

    public $invoice;

    public $tax_value;

    public $tax_active;

    public $supplier;

    public ?int $donor_id;

    public ?Collection $projects;

    public ?Collection $subProjects;

    public ?Collection $donorAccounts;

    public ?int $project_id;

    public ?int $sub_project_id;

    public ?array $types;

    public ?string $type;

    public ?Collection $conversionRates;

    public $currency_conversion_rate_id;

    public ?string $class;

    public ?string $name;

    public ?Collection $codes;

    public ?int $system_code_id;

    public function donorAccounts()
    {
        return Donor::query()->select('id', 'name')->get();
    }

    public function mount(?int $id = null): void
    {
        $this->invoice = $id ? Invoice::findOrFail($id) : new Invoice;
        $this->bankAccounts = Account::query()
            ->whereIn('account_type', ['Bank', 'Cash'])
            ->get();
        $this->suppliers = Supplier::query()
            ->select('name', 'id')
            ->get();
        $this->taxes = Tax::all();
        $this->accounts = Account::where('account_type', 'Income')->get();
        $this->supplier_id = $this->invoice->supplier_id;
        $this->reference_number = $this->invoice->reference_number;
        $this->invoice_date = $this->invoice->invoice_date;
        $this->due_date = $this->invoice->due_date;
        $this->tax = $this->invoice->tax;
        $this->tax_type = $this->invoice->tax_type;
        $this->exchange_rate = $this->invoice->exchange_rate;
        $this->title = $this->invoice->title;
        $this->subtotal = $this->invoice->subtotal;
        $this->tax_amount = $this->invoice->tax_amount;
        $this->total = $this->invoice->total;
        $this->bank_account_id = $this->invoice->bank_account_id;
        $this->account_id = $this->invoice->account_id;
        $this->terms = $this->invoice->terms;
        $this->notes = $this->invoice->notes;
        $this->supplier = Supplier::where('id', $this->invoice->supplier_id)->first();

        if ($this->supplier?->is_tax_exempted) {
            $this->tax_active = false;
        } else {
            $this->tax_active = true;
        }

        $new_field = [
            ['id' => null, 'item' => '', 'quantity' => '', 'rate' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())],
        ];

        $this->fields = count($this->invoice->items) > 0
            ? $this->invoice->items->map(fn (InvoiceItem $item) => [
                'id' => $item->id,
                'item' => $item->item,
                'quantity' => $item->quantity,
                'rate' => $item->rate,
                'amount' => $item->amount,
                'uuid' => strval(\Str::uuid()),
            ])->toArray() : $new_field;

        $this->donor_id = $this->invoice->donor_id ?? -1;
        $this->project_id = $this->invoice->project_id ?? -1;
        $this->projects = Project::query()->select('id', 'name')->get();
        $this->subProjects = SubProject::query()->select('id', 'name')->get();
        $this->sub_project_id = $this->invoice->sub_project_id ?? -1;
        $this->donorAccounts = $this->donorAccounts();
        $this->type = $this->invoice->type ?? '';
        $this->currency_conversion_rate_id = $this->invoice->currency_conversion_rate_id;
        $this->name = $this->invoice->name ?? '';
        $this->class = $this->invoice->class ?? '';
        $this->system_code_id = $this->invoice->system_code_id ?? -1;
        $this->getDetails();
    }

    public function rules(): array
    {

        return [
            'supplier_id' => 'required|integer',
            'invoice_date' => 'required|date',
            'bank_account_id' => 'required|integer',
            'title' => 'required|string',
            'fields' => 'required|array',
            'fields.*.item' => 'required|string',
            'fields.*.quantity' => 'required|numeric',
            'fields.*.rate' => 'required|numeric',
            'fields.*.amount' => 'required|numeric',
            'project_id' => 'required|integer',
            'sub_project_id' => 'required|integer',
            'donor_id' => 'required|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'This field is required',
            'invoice_date.required' => 'This field is required',
            'bank_account_id.required' => 'This field is required',
            'account_id.required' => 'This field is required',
            'title.required' => 'This field is required',
            'fields.*.item.required' => 'The field item is required',
            'fields.*.quantity.required' => 'The field quantity is required',
            'fields.*.rate.required' => 'The field rate is required',
            'fields.*.amount.required' => 'The field amount is required',
        ];
    }

    public function submit()
    {
        // $this->validate();
        try {
            DB::beginTransaction();

            $count = Invoice::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'INV0'.$rno;

            $this->generated_by = auth()->user()->id;

            $this->invoice->supplier_id = $this->supplier_id;
            $this->invoice->reference_number ??= $this->reference_number;
            $this->invoice->invoice_date = $this->invoice_date;
            $this->invoice->due_date = $this->due_date ? $this->due_date : null;
            $this->invoice->tax = $this->tax;
            $this->invoice->tax_type = $this->tax_type;
            $this->invoice->exchange_rate = 1;
            $this->invoice->title = $this->title;
            $this->invoice->subtotal = $this->subtotal;
            $this->invoice->tax_amount = $this->tax_amount;
            $this->invoice->total = $this->total;
            $this->invoice->bank_account_id = $this->bank_account_id;
            $this->invoice->account_id = $this->account_id;
            $this->invoice->terms = $this->terms;
            $this->invoice->notes = $this->notes;
            $this->invoice->generated_by = $this->generated_by;
            $this->invoice->project_id = $this->project_id;
            $this->invoice->sub_project_id = $this->sub_project_id >= 1 ? $this->sub_project_id : null;
            $this->invoice->donor_id = $this->donor_id;
            $this->invoice->currency_conversion_rate_id = $this->currency_conversion_rate_id ? $this->currency_conversion_rate_id : null;
            $this->invoice->type = $this->type ? $this->type : 'Cheque';
            $this->invoice->class = $this->class ? $this->class : '';
            $this->invoice->system_code_id = $this->system_code_id != -1 ? $this->system_code_id : null;
            $this->invoice->save();

            $this->invoice->items()->delete();
            $this->invoice->items()->createMany($this->fields);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw ($th);
        }

        return redirect()->route('invoices.index')->with('message.success', 'Invoice created successfully!');
    }

    public function render()
    {
        return view('livewire.invoices.edit-invoice');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'quantity' => '', 'rate' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
        $this->calculate_totals();
    }

    public function updated($property)
    {
        if (preg_match("/^fields\.(\d+)\.[a-zA-Z]+$/", $property, $matches)) {
            $index = $matches[1];
            $this->fields[$index]['quantity'] = empty($this->fields[$index]['quantity'])
                ? 0
                : intval($this->fields[$index]['quantity']);
            $this->fields[$index]['rate'] = empty($this->fields[$index]['rate'])
                ? 0
                : intval($this->fields[$index]['rate']);
            $this->fields[$index]['amount'] = $this->fields[$index]['quantity'] * $this->fields[$index]['rate'];
            $this->calculate_totals();
        }

        if ($property == 'supplier_id') {
            $supplier = Supplier::where('id', $this->supplier_id)->first();

            if ($supplier == null) {
                $this->tax_active = true;
            } elseif ($supplier->is_tax_exempted) {
                $this->tax_active = false;
            } else {
                $this->tax_active = true;
            }

            // if ($supplier->is_tax_exempted) {
            //     $this->tax_active = false;
            // } else {
            //     $this->tax_active = true;
            // }
        }

        if ($property == 'tax') {
            $this->calculate_totals();
        }
        if ($property == 'tax_type') {
            $this->calculate_totals();
        }
        $donor = Donor::query()->where('id', $this->donor_id)->first();
        $this->projects = $donor?->projects;
        $project = Project::query()->where('id', $this->project_id)->first();
        $this->subProjects = $project?->subProjects;
    }

    public function calculate_totals()
    {
        $this->tax_value = 1 + ($this->tax / 100);

        if ($this->tax_type == 'EXCLUSIVE') {

            $sum = 0;
            foreach ($this->fields as $field) {
                $sum += (int) $field['amount'];
            }
            $this->subtotal = $sum;
            $this->tax_amount = ($this->tax * $this->subtotal) / 100;
            $this->total = $this->tax_amount + $this->subtotal;
        } elseif ($this->tax_type == 'INCLUSIVE') {
            $sum = 0;
            foreach ($this->fields as $field) {
                $sum += (int) $field['amount'];
            }
            $this->subtotal = round($sum / $this->tax_value, 2);
            $this->tax_amount = round($sum - $this->subtotal, 2);
            $this->total = $this->tax_amount + $this->subtotal;
        } else {
            $sum = 0;
            foreach ($this->fields as $field) {
                $sum += (int) $field['amount'];
            }

            $this->subtotal = $sum;

            // $this->tax_amount = ($this->tax * $this->subtotal) / 100;
            $this->tax_amount = 0;
            $this->total = $this->tax_amount + $this->subtotal;
        }
    }

    public function getDetails()
    {
        $types = [
            'Cheque',
            'Deposit',
        ];

        $this->types = $types;
        $conversionRates = CurrencyConversionRate::query()
            ->select('currency_from', 'currency_from', 'conversion_rate', 'id')
            ->get();

        $this->conversionRates = $conversionRates;
        $codes = SystemCode::query()->get();
        $this->codes = $codes;

    }
}
