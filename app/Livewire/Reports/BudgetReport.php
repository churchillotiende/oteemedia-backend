<?php

namespace App\Livewire\Reports;

use App\Mail\BudgetReport as MailBudgetReport;
use App\Models\Budget;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class BudgetReport extends Component
{
    public $projectNames;

    public $selectedProject;

    public $selectedReferenceNo;

    public $existingReferenceNo;

    public function mount()
    {
        $projectIds = Project::distinct()->pluck('id');
        $budgets = Budget::whereIn('project_id', $projectIds)->with('project')->get();
        $this->existingReferenceNo = Budget::whereIn('project_id', $projectIds)->pluck('reference_number')->all();

        $this->projectNames = [];

        foreach ($budgets as $item) {
            $projectNames = $item->project->pluck('name')->toArray();

            // Concatenate partner names into the overall array
            $this->projectNames = array_merge($this->projectNames, $projectNames);
        }
        // Make the array unique
        $this->projectNames = array_unique($this->projectNames);
    }

    public function render()
    {
        $projectIds = Project::distinct()->pluck('id');
        // $budgets = Budget::whereIn('project_id', $projectIds)->with('project')->paginate(10);

        $query = Budget::whereIn('project_id', $projectIds)->with('project');

        if ($this->selectedProject) {
            $query->whereHas('project', function ($q) {
                $q->where('name', $this->selectedProject);
            });
        } elseif ($this->selectedReferenceNo) {
            $query->where('reference_number', $this->selectedReferenceNo);
        }

        $budgets = $query->paginate(10);

        return view('livewire.reports.budget-report', compact('budgets'));
    }

    public function sendEmail()
    {
        $projectIds = Project::distinct()->pluck('id');
        $budgets = Budget::whereIn('project_id', $projectIds)->with('project')->get();
        Log::info('Hit Send Email');
        $pdfContent = Pdf::loadView('livewire.printables.budget_report', [
            'budgets' => $budgets,
        ]);
        Log::info('Hit Send Email 1');
        Mail::to('derrickmbugua50@gmail.com')->send(new MailBudgetReport(
            $pdfContent
        ));
        Log::info('Hit Send Email 2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('report.budget');
    }

    public function exportPdf()
    {
        $projectIds = Project::distinct()->pluck('id');
        $budgets = Budget::whereIn('project_id', $projectIds)->with('project')->get();
        $pdfContent = Pdf::loadView('livewire.printables.budget_report', [
            'budgets' => $budgets,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Budget.pdf'
        );
    }
}
