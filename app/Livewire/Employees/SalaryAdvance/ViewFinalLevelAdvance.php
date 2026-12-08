<?php

namespace App\Livewire\Employees\SalaryAdvance;

use App\Mail\AdvanceRequest;
use App\Models\Employee;
use App\Models\Models\SalaryAdvance\AdvanceFirstLevelApproval;
use App\Models\SalaryAdvance;
use App\Models\User;
use App\Notifications\AdvanceFirstApprovalNotification;
use App\Notifications\AdvanceFirstRejectionNotification;
use Auth;
use Gate;
use Livewire\Component;
use Mail;
use Notification;

class ViewFinalLevelAdvance extends Component
{
    public $employee_id;

    public $name;

    public $amount;

    public $applicants_comment;

    public $approver_comment;

    public $date;

    public $advance;

    public $advance_request;

    public function mount($id)
    {

        $this->advance = AdvanceFirstLevelApproval::query()
            ->findOrFail($id);

        $this->advance_request = SalaryAdvance::query()
            ->where('id', $this->advance->request_id)->first();

        $employee = Employee::query()->where('id', $this->advance->employee_id)->first();

        $this->employee_id = $employee->emp_id;
        $this->name = $this->advance->name;
        $this->amount = $this->advance->amount;
        $this->applicants_comment = $this->advance->applicants_comment;
        $this->date = $this->advance->date;
    }

    public function render()
    {
        return view('livewire.employees.salary-advance.view-final-level-advance');
    }

    public function approveLeave()
    {
        $this->advance->status = 'Approved';
        $this->advance->approver_comment = $this->approver_comment;
        $this->advance->save();
        // $this->advance_request->final_approver_comment = $this->approver_comment;
        $this->advance_request->status = 'Approved';
        $this->advance_request->save();

        try {

            $allowedUsers = User::permission(['salary_advances.create', 'advance_first_level_approvals.create', 'advance_first_level_approvals.view'])
                ->orWhereHas('roles', function ($query) {
                    $query->where('name', 'super-admin');
                })
                ->get();

            // Filter the users based on the conditions
            $filteredUsers = $allowedUsers->filter(function ($user) {
                $currentUser = auth()->user();
                if (! Auth::user()->hasPermissionTo('salary_advances.create')) {
                    if (Gate::check('do-employee-actions')) {
                        return $user->employee_id === $currentUser->employee->id;
                    } else {
                        return false;
                    }
                }

                return true;
            });

            foreach ($filteredUsers as $user) {
                Mail::to($user->email)->send(new AdvanceRequest($this->advance));
            }
            Notification::send($filteredUsers, new AdvanceFirstApprovalNotification($this->advance));
        } catch (\Exception $e) {

        }

        return redirect(route('salary-advance.approval.final'))->with('message.success', 'Leave Approved Successfully');
    }

    public function declineLeave()
    {
        $this->advance->status = 'Declined';
        $this->advance->approver_comment = $this->approver_comment;
        $this->advance->save();
        // $this->advance_request->final_approver_comment = $this->approver_comment;
        $this->advance_request->status = 'Declined';
        $this->advance_request->save();

        try {
            $allowedUsers = User::permission(['salary_advances.create', 'advance_first_level_approvals.create', 'advance_first_level_approvals.view'])
                ->orWhereHas('roles', function ($query) {
                    $query->where('name', 'super-admin');
                })
                ->get();

            // Filter the users based on the conditions
            $filteredUsers = $allowedUsers->filter(function ($user) {
                $currentUser = auth()->user();
                if (! Auth::user()->hasPermissionTo('salary_advances.create')) {
                    if (Gate::check('do-employee-actions')) {
                        return $user->employee_id === $currentUser->employee->id;
                    } else {
                        return false;
                    }
                }

                return true;
            });
            // $allowedUsers = User::permission(['salary_advances.create', 'advance_first_level_approvals.create', 'advance_first_level_approvals.view'])->get();
            foreach ($filteredUsers as $user) {
                Mail::to($user->email)->send(new AdvanceRequest($this->advance));
            }
            Notification::send($filteredUsers, new AdvanceFirstRejectionNotification($this->advance));

        } catch (\Exception $e) {

        }

        return redirect(route('salary-advance.approval.final'))->with('message.success', 'Leave Declined Successfully');
    }
}
