<?php

namespace App\Livewire\Expenses;

use App\Exports\Accounts\ExpensesImport;
use App\Models\Donor;
use App\Models\Expense;
use App\Models\Media;
use App\Models\Mediable;
use App\Models\Procurement\Imprest;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\PurchaseOrder;
use App\Models\Requisition;
use App\Models\Requisitions\TravelRequisition;
use App\Models\Shared\CurrencyConversionRate;
use App\Models\Shared\SystemCode;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use Storage;
use Str;

class EditExpense extends Component
{
    use WithFileUploads;

    public ?Expense $expense;

    public $suppliers = [];

    public $projects = [];

    public $reference_number;

    public $reference_type;

    public $document_reference_number;

    public $date;

    public $supplier_id;

    public ?int $project_id;

    public $amount;

    public $due_date;

    public $notes;

    public $user_id;

    public $documents = [];

    public ?int $requisition_id;

    public ?int $imprest_id;

    public ?int $purchase_order_id;

    public ?array $fields;

    public ?array $media;

    public ?int $max_size = 1024 * 256;

    public ?Collection $requisitions;

    public ?Collection $imprests;

    public ?Collection $purchaseOrders;

    public ?Collection $travelRequisitions;

    public ?int $travel_requisition_id;

    public ?Collection $donors;

    public ?int $donor_id;

    public ?int $sub_project_id;

    public ?Collection $subProjects;

    public ?array $types;

    public ?string $type;

    public ?Collection $conversionRates;

    public ?int $currency_conversion_rate_id;

    public ?string $class;

    public ?string $name;

    public $file;

    public ?Collection $codes;

    public ?int $system_code_id;

    public function new_media(): array
    {
        return ['id' => null, 'current_path' => null, 'path' => null, 'name' => '', 'uuid' => strval(Str::uuid())];
    }

    #[Computed]
    public function requisitions(): Collection
    {
        return Requisition::query()->orderBy('reference_no')->get();
    }

    public function travelRequisitions(): Collection
    {
        return TravelRequisition::query()->orderBy('id')->get();
    }

    public function purchaseOrders()
    {
        return PurchaseOrder::query()->orderBy('reference_no')->get();
    }

    public function imprests()
    {
        return Imprest::query()->orderBy('reference_no')->get();
    }

    public function donors()
    {
        $donors = Donor::query()->get();

        return $donors;
    }

    public function mount(?int $id = null): void
    {
        $this->expense = $id ? Expense::findOrFail($id) : new Expense;
        $this->suppliers = Supplier::all();
        $this->documents = [];
        $this->donors = $this->donors();
        $this->reference_type = $this->expense->reference_type;
        $this->document_reference_number = $this->expense->document_reference_number;
        $this->date = $this->expense->date;
        $this->supplier_id = $this->expense->supplier_id;
        $this->project_id = $this->expense->project_id ?? -1;
        $this->amount = $this->expense->amount;
        $this->due_date = $this->expense->due_date;
        $this->notes = $this->expense->notes;
        $this->travelRequisitions = $this->travelRequisitions();
        $this->requisitions = $this->requisitions();
        $this->imprests = $this->imprests();
        $this->purchaseOrders = $this->purchaseOrders();
        $this->donor_id = $this->expense->donor_id ?? -1;
        $this->project_id = $this->expense->project_id ?? -1;
        $this->sub_project_id = $this->expense->sub_project_id ?? -1;
        $this->projects = Project::query()->select('id', 'name')->get();
        $this->subProjects = SubProject::query()->select('id', 'name')->get();
        $this->type = $this->expense->type ?? '';
        $this->currency_conversion_rate_id = $this->expense->currency_conversion_rate_id ?? -1;
        $this->name = $this->expense->name ?? '';
        $this->class = $this->expense->class ?? '';
        $this->system_code_id = $this->expense->system_code_id ?? -1;
        $this->getDetails();

        $this->media =
            count($this->expense->mediables) > 0
                ? $this->expense->mediables
                    ->map(
                        fn (Mediable $mediable) => [
                            'id' => $mediable->id,
                            'uuid' => strval(Str::uuid()),
                            'name' => $mediable->media->name,
                            'current_path' => $mediable->media->path,
                            'path' => null,
                        ],
                    )
                    ->toArray()
                : [$this->new_media()];
    }

    public function rules(): array
    {
        return [
            'reference_type' => 'required|string',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'due_date' => 'nullable|date',
            'donor_id' => 'required|integer',
            'sub_project_id' => 'nullable|integer',
            'project_id' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'reference_type.required' => 'This field is required',
            // 'document_reference_number.required' => 'This field is required',
            // 'document_reference_number.unique' => 'This reference already exists.',
            'date.required' => 'This field is required',
            'donor_id.required' => 'This field is required',
            // 'project_id.required' => 'This field is required',
            'amount.required' => 'This field is required',
            'amount.min' => 'Amount cannot be less than 1.',
            'due_date.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        $count = Expense::withTrashed()->count();
        $rno = $count + 1;
        $this->reference_number = 'EXP'.$rno;
        try {
            DB::beginTransaction();
            $this->expense->reference_number ??= $this->reference_number;
            $this->expense->reference_type = $this->reference_type;
            $this->expense->document_reference_number = $this->document_reference_number;
            $this->expense->date = $this->date;
            $this->expense->supplier_id = $this->supplier_id;
            $this->expense->project_id = $this->project_id;
            $this->expense->sub_project_id = $this->sub_project_id >= 1 ? $this->sub_project_id : null;
            $this->expense->amount = $this->amount;
            $this->expense->due_date = $this->due_date;
            $this->expense->notes = $this->notes;
            $this->expense->user_id = auth()->user()->id;
            $this->expense->donor_id = $this->donor_id;
            $this->expense->currency_conversion_rate_id = $this->currency_conversion_rate_id != -1 ? $this->currency_conversion_rate_id : null;
            $this->expense->type = $this->type;
            $this->expense->name = $this->name;
            $this->expense->class = $this->class ? $this->class : '';
            $this->expense->system_code_id = $this->system_code_id != -1 ? $this->system_code_id : null;
            $this->expense->save();

            $added_media = [];
            foreach ($this->media as $field) {
                $old_path = $field['current_path'];

                /** @var Mediable $mediable */
                $mediable = $field['id'] ? Mediable::query()->findOrFail($field['id']) : new Mediable;

                $media = $mediable->media ?? new Media;
                $media->name = $field['name'];
                $media->path = $field['path']?->store('/public/media/files') ?? $old_path;
                $media->save();

                $mediable->media_id = $media->id;
                $mediable->mediable_id = $this->expense->id;
                $mediable->mediable_type = Expense::class;
                $mediable->save();

                // If the existing image as been replaced, delete it
                if (! empty($old_path) && $media->path != $old_path) {
                    Storage::delete($old_path);
                }

                $added_media[] = $mediable->id;
            }

            // To also delete the media through model events
            Mediable::query()
                ->where('mediable_type', Expense::class)
                ->where('mediable_id', $this->expense->id)
                ->whereNotIn('id', $added_media)
                ->get()
                ->each->delete();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }

        return redirect()->route('expenses.index')->with('message.success', 'Expense added successfully!');
    }

    public function render()
    {
        return view('livewire.expenses.edit-expense');
    }

    public function updated($property)
    {
        if ($property === 'requisition_id') {
            $doc = Requisition::findOrFail($this->requisition_id);
            $this->populateExpenseFields($doc);
        }

        if ($property === 'travel_requisition_id') {
            $doc = TravelRequisition::findOrFail($this->travel_requisition_id);
            $this->populateExpenseFields($doc);
        }

        if ($property === 'imprest_id') {
            $doc = Imprest::findOrFail($this->imprest_id);
            $this->populateExpenseFields($doc);
        }

        if ($property === 'purchase_order_id') {
            $doc = PurchaseOrder::findOrFail($this->purchase_order_id);
            $this->populateExpenseFields($doc);
        }

        $donor = Donor::query()
            ->where('id', $this->donor_id)
            ->first();
        $this->projects = $donor?->projects;
        $project = Project::query()
            ->where('id', $this->project_id)
            ->first();
        $this->subProjects = $project?->subProjects;
    }

    public function addField()
    {
        $this->fields[] = ['id' => null, 'account_code' => '', 'account_name' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id)
    {
        array_splice($this->fields, $id, 1);
    }

    public function addMedia(): void
    {
        $this->media[] = $this->new_media();
    }

    public function removeMedia(int $id): void
    {
        array_splice($this->media, $id, 1);
    }

    private function populateExpenseFields($doc): void
    {
        $this->document_reference_number = $doc->reference_no ?? 'TRLR'.$doc->id;
        $this->date = $doc->date ?? $doc->departure_date;
        $this->supplier_id = $doc->supplier_id;
        $this->amount = $doc->total ?? $doc->total_amount;
        $this->due_date = $doc->expected_delivery_date ?? $doc->due_date;
        $this->notes = $doc->notes ?? $doc->note;
        $this->donor_id = $doc->donor_id;
        $doc->project_id ? ($this->project_id = $doc->project_id) : ($this->project_id = -1);
        $doc->sub_project_id ? ($this->sub_project_id = $doc->sub_project_id) : ($this->sub_project_id = -1);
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

    public function import()
    {
        $this->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new ExpensesImport, $this->file->path());

        return redirect()->route('expenses.index')->with('message', 'Expenses imported successfully');
    }
}
