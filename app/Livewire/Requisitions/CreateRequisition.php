<?php

namespace App\Livewire\Requisitions;

use App\Models\Requisition;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateRequisition extends Component
{
    public Requisition $requisition;

    public $requested_by;

    public $date;

    public $priority;

    public $expected_delivery_date;

    public $notes;

    public $fields = [];

    public $reference_no;

    public function rules(): array
    {
        return [
            // 'requested_by' => 'required|string',
            'date' => 'required|date',
            'priority' => 'nullable|string',
            'expected_delivery_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'fields' => 'required|array',
            'fields.*.item' => 'required|string',
            'fields.*.quantity' => 'required|integer',
        ];
    }

    public function messages(): array
    {
        return [
            // 'requested_by' => 'This field is required',
            'date' => 'This field is required',
            'priority' => 'This field is required',
            'fields.*.item.required' => 'The field item is required',
            'fields.*.quantity.required' => 'The field quantity is required',
        ];
    }

    public function mount()
    {
        $this->fields = [
            ['id' => null, 'item' => '', 'quantity' => '', 'uuid' => strval(\Str::uuid())],
        ];
    }

    public function render()
    {
        return view('livewire.requisitions.create-requisition');
    }

    public function submit()
    {
        $this->validate();
        // $data = $this->validate([
        //     'requested_by' => 'required|string',
        //     'date' => 'required|date',
        //     'prority' => 'nullable|string',
        //     'expected_delivery_date' => 'nullable|date',
        //     'notes' => 'nullable|string',
        //     'fields' => 'required|array',
        //     'fields.*.item' => 'required|string',
        //     'fields.*.quantity' => 'required|integer',
        // ]);

        try {
            DB::beginTransaction();
            $count = Requisition::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_no = 'REQ0'.$rno;
            $requisition = Requisition::create([
                'requested_by' => auth()->user()->id,
                'reference_no' => $this->reference_no,
                'date' => $this->date,
                'priority' => $this->priority,
                'expected_delivery_date' => $this->expected_delivery_date,
                'notes' => $this->notes,
                'user_id' => auth()->user()->id,
            ]);

            $requisition->items()->createMany($this->fields);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
        }

        return redirect()->route('requisition.index')->with('message.success', 'Requisition created successfully!');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'quantity' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
    }
}
