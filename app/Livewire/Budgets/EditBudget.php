<?php

namespace App\Livewire\Budgets;

use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\Department;
use App\Models\User;
use App\Notifications\BudgetCreated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class EditBudget extends Component
{
    public $departments = [];

    public ?array $fields;

    public ?string $reference_number;

    public ?int $department_id;

    public ?string $date;

    public ?float $amount;

    public ?string $notes;

    public $user_id;

    public ?Budget $budget;

    public function rules(): array
    {
        return [
            'department_id' => 'required|integer',
            'date' => 'required|date',
            'fields' => 'required|array',
            'fields.*.item' => 'required|string',
            'fields.*.quantity' => 'required|numeric',
            'fields.*.unit_price' => 'required|numeric',
            'fields.*.sub_total' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'department_id' => 'This field is required',
            'date' => 'This field is required',
            'priority' => 'This field is required',
            'fields.*.item.required' => 'The field item is required',
            'fields.*.quantity.required' => 'The field quantity is required',
            'fields.*.unit_price.required' => 'The field unit price is required',
            'fields.*.sub_total.required' => 'The field unit price is required',
        ];
    }

    public function mount(?int $id = null): void
    {
        $this->departments = Department::all();

        $this->budget = $id ? Budget::findOrFail($id) : new Budget;
        $this->reference_number = $this->budget->reference_number;
        $this->department_id = $this->budget->department_id;
        $this->date = $this->budget->date;
        $this->amount = $this->budget->amount;
        $this->notes = $this->budget->notes;

        $new_field = [
            ['id' => null, 'item' => '', 'quantity' => 0, 'unit_price' => 0, 'sub_total' => 0, 'uuid' => strval(\Str::uuid())],
        ];
        $this->fields = count($this->budget->items) > 0
            ? $this->budget->items->map(fn (BudgetItem $item) => [
                'id' => $item->id,
                'item' => $item->item,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'sub_total' => $item->sub_total,
                'uuid' => strval(\Str::uuid()),
            ])->toArray() : $new_field;
    }

    public function render()
    {
        return view('livewire.budgets.edit-budget');
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();

            // $amounts = [];
            // foreach ($this->fields as $field) {
            //     array_push($amounts, $field['quantity'] * $field['unit_price']);
            // }
            // $this->amount = array_sum($amounts);

            $sum = 0;
            foreach ($this->fields as $field) {
                $sum += intval($field['quantity']) * intval($field['unit_price']);
            }
            $this->amount = $sum;

            $count = Budget::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'BD0'.$rno;

            $this->budget->reference_number ??= $this->reference_number;
            $this->budget->department_id = $this->department_id;
            $this->budget->date = $this->date;
            $this->budget->amount = $this->amount;
            $this->budget->notes = $this->notes;
            $this->budget->user_id = auth()->user()->id;
            $this->budget->save();

            $this->budget->items()->delete();
            $this->budget->items()->createMany($this->fields);

            $allowedUsers = User::permission(['budgets.update', 'budgets.view', 'budgets.approve'])->get();
            Notification::send($allowedUsers, new BudgetCreated($this->budget));

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw ($th);
        }

        // return redirect()->route('budgets.index')->with('message.success', 'Record saved successfully!');
        return redirect()->route('procurement-budgets.index')->with('message.success', 'Record saved successfully!');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'quantity' => 0, 'unit_price' => 0, 'sub_total' => 0, 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
        $this->calculate_totals();

        // $sum = 0;
        // foreach ($this->fields as $field) {
        //     $sum += intval($field['sub_total']);
        // }
        // $this->amount = $sum;
    }

    public function updated($property)
    {
        if (preg_match("/^fields\.(\d+)\.[a-zA-Z]+$/", $property, $matches)) {
            $index = $matches[1];
            $this->fields[$index]['quantity'] = empty($this->fields[$index]['quantity'])
                ? 0
                : intval($this->fields[$index]['quantity']);
            $this->fields[$index]['unit_price'] = empty($this->fields[$index]['unit_price'])
                ? 0
                : intval($this->fields[$index]['unit_price']);

            $this->fields[$index]['sub_total'] = $this->fields[$index]['quantity'] * $this->fields[$index]['unit_price'];
            $this->calculate_totals();
        }

        // $sum = 0;
        // foreach ($this->fields as $field) {
        //     $sum += intval($field['sub_total']);
        // }
        // $this->amount = $sum;
    }

    public function calculate_totals()
    {
        $sum = 0;
        foreach ($this->fields as $field) {
            $sum += intval($field['quantity']) * intval($field['unit_price']);
        }
        $this->amount = $sum;
    }
}
