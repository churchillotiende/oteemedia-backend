<?php

namespace App\Livewire\Reports;

use App\Mail\TimesheetReportMail;
use App\Models\TimeEntry;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class TimesheetReport extends Component
{
    use WithPagination;

    public $employeeNames;

    public $selectedProject;

    public $projectNames;

    public $selectedEmployee;

    public ?array $emails;

    public $startDate;

    public $endDate;

    public function mount()
    {
        $timesheet = TimeEntry::join('project_time_entries', 'time_entries.id', '=', 'project_time_entries.time_entry_id')
            ->join('projects', 'project_time_entries.project_id', '=', 'projects.id')
            ->join('users', 'time_entries.user_id', '=', 'users.id')
            ->accessControlled()
            ->groupBy('users.id', 'projects.id')
            ->selectRaw(
                '
                users.id as user_id,
                projects.id as project_id,
                sum(duration) as total_duration,
                users.first_name as user_name,
                projects.name as project_name,
                projects.start_date as start_date,
                projects.end_date as end_date
            ',
            )
            ->get();
        $this->employeeNames = $timesheet->pluck('user_name')->unique()->all();
        $this->projectNames = $timesheet->pluck('project_name')->unique()->all();
    }

    public function render()
    {
        $query = TimeEntry::with(['user:id,first_name', 'projects:id,name,start_date,end_date']);

        $query->when(! Auth::user()->hasPermissionTo('tasks.view') && Gate::check('do-employee-actions'), function ($q) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $q->where('user_id', $user->id);
        });

        $query->when(! Auth::user()->hasPermissionTo('tasks.view') && ! Gate::check('do-employee-actions'), function ($q) {
            // This user does not have permissions to view tasks and is not an employee, restrict access
            $q->where('user_id', -1); // No entries will be returned
        });

        // Filter by selected employee name (search in the user's first name)
        $query->when(! empty($this->selectedEmployee), function ($q) {
            $q->whereHas('user', function ($q) {
                $q->where('first_name', 'like', '%'.$this->selectedEmployee.'%');
            });
        });

        // Filter by selected project name (using LIKE for partial match)
        $query->when(! empty($this->selectedProject), function ($q) {
            $q->whereHas('projects', function ($q) {
                $q->where('name', 'like', '%'.$this->selectedProject.'%');
            });
        });

        // Filter by project start date range
        $query->when(! empty($this->startDate), function ($q) {
            $q->whereHas('projects', function ($q) {
                $q->whereDate('start_date', '>=', $this->startDate);
            });
        });

        // Filter by project end date range
        $query->when(! empty($this->endDate), function ($q) {
            $q->whereHas('projects', function ($q) {
                $q->whereDate('end_date', '<=', $this->endDate);
            });
        });

        // Filter projects to include only those that are not soft deleted
        $query->whereHas('projects', function ($q) {
            $q->whereNull('deleted_at');
        });

        // Group the results by user and project, then select the necessary fields
        $timesheet = $query
            ->get()
            ->groupBy(function ($entry) {
                return $entry->user_id.'-'.$entry->projects->pluck('id')->first();
            })
            ->map(function ($group) {
                return [
                    'user_id' => $group->first()->user_id,
                    'user_name' => $group->first()->user->first_name,
                    'project_id' => $group->first()->projects->pluck('id')->first(),
                    'project_name' => $group->first()->projects->pluck('name')->first(),
                    'total_duration' => $group->sum('duration'),
                    'start_date' => $group->first()->projects->pluck('start_date')->first(),
                    'end_date' => $group->first()->projects->pluck('end_date')->first(),
                ];
            });

        // Return the view with the timesheet data
        return view('livewire.reports.timesheet-report', compact('timesheet'));
    }

    public function sendEmails()
    {
        Log::info('Hit Send Email');
        $timesheet = TimeEntry::with('user', 'projects')->get();

        $timesheet = $timesheet
            ->groupBy(['user_id', 'project_id'])
            ->map(function ($entries) {
                $firstEntry = $entries->first();
                $firstRecord = $firstEntry->first();

                return [
                    'user_id' => optional($firstRecord)->user_id,
                    'employee_name' => optional($firstRecord)->user->first_name,
                    'project_id' => optional($firstRecord)->projects[0]->project_id,
                    'project_name' => optional($firstRecord)->projects[0]->name,
                    'total_duration' => $firstEntry->sum('duration'),
                ];
            })
            ->values();
        $pdfContent = Pdf::loadView('livewire.printables.timesheet_report', [
            'timesheet' => $timesheet,
        ]);
        Log::info('Hit Send Email1');
        foreach ($this->emails as $email) {
            Mail::to($email)->send(new TimesheetReportMail($pdfContent));
        }

        Log::info('Hit Send Email2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('report.timesheet');
    }

    public function addEmail(): void
    {
        $this->emails[] = '';
    }

    public function removeEmails(int $idx): void
    {
        array_splice($this->emails, $idx, 1);
    }

    public function exportPdf()
    {
        // Eager load 'user' and 'projects' relationships with only necessary fields
        $query = TimeEntry::with(['user:id,first_name', 'projects:id,name,start_date,end_date']);

        // Restrict visibility based on user permissions
        $query->when(! Auth::user()->hasPermissionTo('tasks.view') && Gate::check('do-employee-actions'), function ($q) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $q->where('user_id', $user->id);
        });

        $query->when(! Auth::user()->hasPermissionTo('tasks.view') && ! Gate::check('do-employee-actions'), function ($q) {
            $q->where('user_id', -1); // No entries will be returned
        });

        // Filter by selected employee name
        $query->when(! empty($this->selectedEmployee), function ($q) {
            $q->whereHas('user', function ($q) {
                $q->where('first_name', 'like', '%'.$this->selectedEmployee.'%');
            });
        });

        // Filter by selected project name
        $query->when(! empty($this->selectedProject), function ($q) {
            $q->whereHas('projects', function ($q) {
                $q->where('name', 'like', '%'.$this->selectedProject.'%');
            });
        });

        // Filter by project start date range
        $query->when(! empty($this->startDate), function ($q) {
            $q->whereHas('projects', function ($q) {
                $q->whereDate('start_date', '>=', $this->startDate);
            });
        });

        // Filter by project end date range
        $query->when(! empty($this->endDate), function ($q) {
            $q->whereHas('projects', function ($q) {
                $q->whereDate('end_date', '<=', $this->endDate);
            });
        });

        // Filter projects to include only those that are not soft deleted
        $query->whereHas('projects', function ($q) {
            $q->whereNull('deleted_at');
        });

        // Group the time entries by user and project
        $timesheet = $query
            ->get()
            ->groupBy(function ($entry) {
                return $entry->user_id.'-'.$entry->projects->pluck('id')->first();
            })
            ->map(function ($group) {
                $firstEntry = $group->first();
                $project = $firstEntry->projects->first(); // Get the first project

                return [
                    'user_id' => $firstEntry->user_id,
                    'user_name' => $firstEntry->user->first_name,
                    'project_id' => optional($project)->id,
                    'project_name' => optional($project)->name,
                    'total_duration' => $group->sum('duration'),
                    'start_date' => optional($project)->start_date,
                    'end_date' => optional($project)->end_date,
                ];
            })
            ->values(); // Reset the array keys

        // Load the view and generate the PDF
        $pdfContent = Pdf::loadView('livewire.printables.timesheet_report', [
            'timesheet' => $timesheet,
        ])->output();

        // Return the PDF file as a stream download
        return response()->streamDownload(fn () => print $pdfContent, 'Timesheet.pdf');
    }
}
