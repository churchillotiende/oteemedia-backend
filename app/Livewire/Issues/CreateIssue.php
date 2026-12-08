<?php

namespace App\Livewire\Issues;

use App\Mail\SendIssue;
use App\Models\Employee;
use App\Models\Issue;
use App\Models\Project;
use App\Models\UserIssue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Mail;

class CreateIssue extends Component
{
    public $projects;

    public $project_id;

    public $name;

    public $description;

    public $priority;

    public $due_date;

    public $user_id = [];

    public $milestone;

    public $status;

    public $employees;

    public ?Issue $issue;

    protected $rules = [
        'name' => 'required',
    ];

    protected $messages = [
        'name.required' => 'This field cannot be empty.',
    ];

    public function mount(?int $id = null)
    {
        $this->projects = Project::orderBy('name')->get();
        $this->employees = Employee::orderBy('name')->get();
        $this->issue = $id ? Issue::query()->findOrFail($id) : new Issue;
        $this->name = $this->issue->name;
        $this->description = $this->issue->description;
        $this->priority = $this->issue->priority;
        $this->due_date = $this->issue->due_date;
        $this->project_id = $this->issue->project_id;
        $this->user_id = $this->issue->employees->pluck('id')->toArray();
        $this->status = $this->issue->status;
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            Log::info('Start saving issue');

            $this->issue->name = $this->name;
            $this->issue->description = $this->description;
            $this->issue->priority = $this->priority;
            $this->issue->due_date = $this->due_date;
            $this->issue->project_id = $this->project_id;
            $this->issue->status = $this->status;
            $this->issue->user_id = auth()->user()->id;

            $this->issue->save();

            Log::info('Start saving user issue');
            foreach ($this->user_id as $item) {
                $user_issue = new UserIssue;
                $user_issue->employee_id = $item;
                $user_issue->issue_id = $this->issue->id;
                $user_issue->save();
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::info('Error in saving issue:'.$th);
            throw $th;
        }
        $this->mailIssue();

        session()->flash('message.success', ' created successfully');

        return redirect()->route('project.issues');
    }

    public function render()
    {
        return view('livewire.issues.create-issue');
    }

    public function mailIssue()
    {
        $selectedEmployees = Employee::query()
            ->whereIn('id', $this->user_id)
            ->get();

        foreach ($selectedEmployees as $employee) {
            Mail::to($employee->email)->send(new SendIssue($this->issue));
        }

        $loggedInUser = auth()->user();
        Mail::to($loggedInUser->email)->send(new SendIssue($this->issue));
    }
}
