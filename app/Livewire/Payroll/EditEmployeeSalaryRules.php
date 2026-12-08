<?php

namespace App\Livewire\Payroll;

use App\Models\EmployeeField;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class EditEmployeeSalaryRules extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public ?array $employee_fields;

    public function mount(): void
    {
        $this->employee_fields = [];
        EmployeeField::query()
            ->withTrashed()
            ->with(['employee:id,name,email', 'salaryRule:id,name,is_taxable,cap_limit'])
            ->get()
            ->each(function (EmployeeField $field) {
                $this->employee_fields[$field->id] = [
                    'id' => $field->id,
                    'is_active' => ! boolval($field->deleted_at),
                    'deleted_at' => ($field->deleted_at),
                ];
            })->toArray();
    }

    public function render()
    {
        $records = EmployeeField::query()
            ->withTrashed()
            ->when(
                ! empty($this->search),
                function (Builder $q) {
                    $q->whereHas('employee', function (Builder $qq) {
                        $qq->where('name', 'like', "%{$this->search}%");
                    });
                }
            )
            ->orderBy('employee_id')
            ->with(['employee:id,name,email', 'salaryRule'])
            ->paginate(10);

        return view('livewire.payroll.edit-employee-salary-rules', compact('records'));
    }

    public function submit()
    {
        foreach ($this->employee_fields as $field) {
            EmployeeField::query()
                ->withTrashed()
                ->where('id', $field['id'])
                ->update([
                    'deleted_at' => $field['is_active'] ? null : now(),
                ]);
        }

        return redirect()->route('payroll.employee-rules')->with('message.success', 'Records saved successfully.');
    }
}
