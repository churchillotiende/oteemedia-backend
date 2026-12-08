<?php

namespace App\Livewire\FinancialPeriod;

use App\Models\FinancialPeriod;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditFinancialPeriod extends Component
{
    public ?FinancialPeriod $financialPeriod;

    public $name;

    public $start;

    public $status;

    public $end;

    public $notes;

    public function mount(?int $id = null): void
    {

        $this->financialPeriod = $id ? FinancialPeriod::findOrFail($id) : new FinancialPeriod;
        $this->name = $this->financialPeriod->name;
        $this->start = $this->financialPeriod->start;
        $this->end = $this->financialPeriod->end;
        $this->status = $this->financialPeriod->status;
        $this->notes = $this->financialPeriod->notes;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'start' => 'required|date',
            'end' => 'required|date|after:start',
            'status' => 'required',
        ];
    }

    public function messages(): array
    {
        return [

            'name.required' => 'This field is required',
            'start.required' => 'This field is required',
            'end.after' => 'End date should be  greater that start date.',
            'end.required' => 'This field is required',
            'status.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $this->financialPeriod->name = $this->name;
            $this->financialPeriod->start = $this->start;
            $this->financialPeriod->end = $this->end;
            $this->financialPeriod->status = $this->status;
            $this->financialPeriod->notes = $this->notes;

            $this->financialPeriod->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('financial-periods.index')->with('message.success', 'Financial period saved successfully!');
    }

    public function render()
    {
        return view('livewire.financial-period.edit-financial-period');
    }
}
