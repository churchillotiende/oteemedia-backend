<?php

namespace App\Livewire\Payroll;

use App\Models\Employee;
use App\Models\Payroll\SalaryStructure;
use App\Models\Payroll\SalaryStructureAmount;
use App\Models\Payroll\SalaryStructureEmployee;
use Livewire\Component;

class EditSalaryStructure extends Component
{
    public ?SalaryStructure $salaryStructure;

    public ?string $name;

    public ?string $description;

    public ?bool $has_paye;

    public ?bool $has_nssf;

    public ?bool $has_nhif;

    public ?array $structure_employees;

    public ?array $structure_amounts;

    public function rules(): array
    {

        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'has_paye' => 'nullable|boolean',
            'has_nssf' => 'nullable|boolean',
            'has_nhif' => 'nullable|boolean',

            'structure_amounts' => 'required|array',
            'structure_amounts.*.name' => 'required|string',
            'structure_amounts.*.type' => 'required|string|in:earning,deduction',
            'structure_amounts.*.amount' => 'required|numeric',
            'structure_amounts.*.is_taxable' => 'nullable|boolean',
        ];
    }

    public function mount(?int $salary_structure_id = null): void
    {
        $this->salaryStructure = $salary_structure_id
            ? SalaryStructure::with('salaryStructureEmployees', 'amounts')->findOrFail($salary_structure_id)
            : new SalaryStructure;

        $this->name = $this->salaryStructure->name;
        $this->description = $this->salaryStructure->description ?? '';
        $this->has_paye = $this->salaryStructure->has_paye ?? false;
        $this->has_nssf = $this->salaryStructure->has_nssf ?? false;
        $this->has_nhif = $this->salaryStructure->has_nhif ?? false;

        $this->structure_employees = Employee::query()
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get()
            ->map(fn (Employee $employee) => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'value' => $this->salaryStructure->salaryStructureEmployees->first(fn (SalaryStructureEmployee $structureEmployee) => $structureEmployee->employee_id == $employee->id) ? true : false,
            ])->toArray();

        $this->structure_amounts = count($this->salaryStructure->amounts) > 0
            ? $this->salaryStructure->amounts->map(fn (SalaryStructureAmount $amount) => [
                'id' => $amount->id,
                'uuid' => strval(\Str::uuid()),
                'name' => $amount->name,
                'type' => $amount->type,
                'amount' => $amount->amount,
                'is_taxable' => $amount->is_taxable,
            ])->toArray()
            : [$this->new_salary_structure_amount()];
    }

    public function new_salary_structure_amount(): array
    {
        return [
            'id' => null,
            'uuid' => strval(\Str::uuid()),
            'name' => '',
            'type' => '',
            'amount' => '',
            'is_taxable' => false,
        ];
    }

    public function render()
    {
        return view('livewire.payroll.edit-salary-structure');
    }

    public function addAmount()
    {
        $this->structure_amounts[] = $this->new_salary_structure_amount();
    }

    public function removeAmount(int $id): void
    {
        array_splice($this->structure_amounts, $id, 1);
    }

    public function submit()
    {
        $this->validate();

        \DB::transaction(function () {
            $this->salaryStructure->name = $this->name;
            $this->salaryStructure->description = $this->description;
            $this->salaryStructure->has_paye = $this->has_paye;
            $this->salaryStructure->has_nssf = $this->has_nssf;
            $this->salaryStructure->has_nhif = $this->has_nhif;
            $this->salaryStructure->save();

            $added_employees = [];
            foreach ($this->structure_employees as $structure_employee) {
                if (! $structure_employee['value']) {
                    continue;
                }

                $employee = SalaryStructureEmployee::query()
                    ->updateOrCreate([
                        'employee_id' => $structure_employee['id'],
                    ], [
                        'salary_structure_id' => $this->salaryStructure->id,
                    ]);
                $added_employees[] = $employee->id;

                // INFO: An employee can have one and only one salary structure
                // delete the rest.
                SalaryStructureEmployee::query()
                    ->where('employee_id', $structure_employee['id'])
                    ->where('salary_structure_id', '<>', $this->salaryStructure->id)
                    ->delete();
            }

            $added_amounts = [];
            foreach ($this->structure_amounts as $structure_amount) {
                $structure_amount['salary_structure_id'] = $this->salaryStructure->id;
                $structure_amount['is_taxable'] = boolval($structure_amount['is_taxable']);

                $amount = $structure_amount['id']
                    ? SalaryStructureAmount::query()->findOrFail($structure_amount['id'])
                    : new SalaryStructureAmount($structure_amount);

                $structure_amount['id'] ? $amount->update($structure_amount) : $amount->save();
                $added_amounts[] = $amount->id;
            }

            SalaryStructureEmployee::query()
                ->where('salary_structure_id', $this->salaryStructure->id)
                ->whereNotIn('id', $added_employees)
                ->delete();

            SalaryStructureAmount::query()
                ->where('salary_structure_id', $this->salaryStructure->id)
                ->whereNotIn('id', $added_amounts)
                ->delete();
        });

        return redirect()->route('payroll.salary-structures')->with('message.success', 'Record saved successfully');
    }
}
