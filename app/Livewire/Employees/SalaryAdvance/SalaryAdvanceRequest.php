<?php

namespace App\Livewire\Employees\SalaryAdvance;

use App\Mail\SalaryAdvanceRequest as SalaryAdvanceRequestMail;
use App\Models\Employee;
use App\Models\Employees\Settings\Advance;
use App\Models\LeavePeriod;
use App\Models\LeaveType;
use App\Models\Models\SalaryAdvance\AdvanceFirstLevelApproval;
use App\Models\SalaryAdvance;
use App\Notifications\AdvanceRequest;
use Illuminate\Support\Facades\Mail;
use Livewire\Component; // Add this line
use Notification;

class SalaryAdvanceRequest extends Component
{
    public $employee_id;

    public $name;

    public $amount;

    public $applicants_comment;

    public $date;

    public $advance;

    public $first_level_approval;

    public function rules(): array
    {
        return [
            'date' => 'required',
            'name' => 'required|string',
            'applicants_comment' => 'required|string',
            'amount' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Date is required',
            'name.required' => 'Name is required',
            'applicants_comment.required' => 'Applicants comment is required',
            'amount.required' => 'Amount is required',
        ];
    }

    public function mount(?int $id = null): void
    {
        $this->advance = $id ? SalaryAdvance::query()->findOrFail($id) : new SalaryAdvance;
        $this->employee_id = auth()->user()->id;
        $this->applicants_comment = $this->advance->applicants_comment;
        $this->amount = $this->advance->amount;
        $this->date = $this->advance->date;
        $this->employee_id = auth()->user()->id;
        $this->name = auth()->user()->name;
    }

    public function render()
    {
        $users = Employee::query()
            ->get();

        $leave_periods = LeavePeriod::query()
            ->get();

        $leave_types = LeaveType::query()
            ->get();

        return view('livewire.employees.salary-advance.salary-advance-request', compact('users', 'leave_periods', 'leave_types'));
    }

    public function updatedAmount()
    {
        $employee = auth()->user()->employee;

        $advance = Advance::query()->first();

        $advance_percent = $advance?->advance_percent;

        $advance_on_basic_salary = $advance_percent / 100 * (float) ($employee->salary->basic_salary);

        if ($this->amount >= $advance_on_basic_salary) {
            return redirect(route('salary-advance.view', $this->advance->id))->with('message.warning', 'Kindly confirm the amount entered for advance is correct');
        } else {
            return;
        }
    }

    public function store()
    {
        $this->validate();

        $employee = auth()->user()->employee;

        $emp_id = $employee->emp_id;

        $totalRequestedAmount = (float) SalaryAdvance::query()
            ->where('employee_id', $employee->id)
            ->groupBy('employee_id')
            ->sum('amount');

        // Fetch the advance limit percentage
        $advance = Advance::query()->first();
        $advance_percent = $advance?->advance_percent;
        $advance_on_basic_salary = $advance_percent / 100 * (float) ($employee->salary->basic_salary);

        // Check if the requested amount exceeds the allowed limit
        if (($totalRequestedAmount + $this->amount) > $advance_on_basic_salary) {
            return redirect(route('salary-advance.view', $this->advance->id))
                ->with('message.warning', 'The total amount requested exceeds the allowed limit. Please adjust your request.');
        }

        try {
            \DB::beginTransaction();
            $this->advance->employee_id = $employee->id;
            $this->advance->emp_id = $emp_id;
            $this->advance->name = $this->name;
            $this->advance->amount = $this->amount;
            $this->advance->applicants_comment = $this->applicants_comment;
            $this->advance->date = $this->date;
            $this->advance->save();

            $this->first_level_approval = $this->advance->id ? AdvanceFirstLevelApproval::query()->where('request_id', $this->advance->id)->first() : new AdvanceFirstLevelApproval;

            if ($this->first_level_approval) {
                // Set properties for existing first_level_approval
                $this->first_level_approval->emp_id = $emp_id;
                $this->first_level_approval->employee_id = $employee->id;
                $this->first_level_approval->request_id = $this->advance->id;
                $this->first_level_approval->name = $this->name;
                $this->first_level_approval->amount = $this->amount;
                $this->first_level_approval->applicants_comment = $this->applicants_comment;
                $this->first_level_approval->date = $this->date;
                $this->first_level_approval->status = 'requested';

                $this->first_level_approval->save();
            } else {
                // Create a new instance of AdvanceFirstLevelApproval
                $newFirstLevelApproval = new AdvanceFirstLevelApproval;
                $newFirstLevelApproval->emp_id = $emp_id;
                $newFirstLevelApproval->employee_id = $employee->id;
                $newFirstLevelApproval->request_id = $this->advance->id;
                $newFirstLevelApproval->name = $this->name;
                $newFirstLevelApproval->amount = $this->amount;
                $newFirstLevelApproval->applicants_comment = $this->applicants_comment;
                $newFirstLevelApproval->date = $this->date;
                $newFirstLevelApproval->status = 'requested';

                $newFirstLevelApproval->save();
            }

            Mail::to(auth()->user()->email)->send(new SalaryAdvanceRequestMail($this->advance));
            Notification::send(auth()->user(), new AdvanceRequest($this->advance));
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }

        return redirect(route('salary-advances.list'))->with('message.success', 'Salary Advance Request is Successful');
    }
}
