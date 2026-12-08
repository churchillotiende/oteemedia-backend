<?php

namespace App\Livewire\Accounts;

use App\Models\Accounts\OtherIncome;
use App\Models\Donor;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\WithPagination;
use Rap2hpoutre\FastExcel\FastExcel;

class ListOtherIncomes extends Component
{
    use WithPagination;

    public $search;

    public $deleteId;

    public $startDate;

    public $endDate;

    public ?int $projectId;

    public ?int $donorId;

    public ?Collection $donors;

    public ?Collection $projects;

    public ?float $totalAmount;

    public function mount()
    {
        $this->projects = Project::query()->select('id', 'name')->get();
        $this->donors = Donor::query()->select('id', 'name')->get();
        $this->totalAmount = $this->calculateTotaOtherIncomeAmount();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $otherIncome = OtherIncome::findOrFail($this->deleteId);
        $otherIncome->delete();

        return redirect()->route('otherincomes.list')->with('message.success', 'Other Income deleted successfully!');
    }

    public function render()
    {
        $otherIncomes = $this->getOtherIncomes()->paginate();

        return view('livewire.accounts.list-other-incomes', compact('otherIncomes'));
    }

    public function exportExcel()
    {
        $otherIncomes = $this->getOtherIncomes()->get();
        $formattedOtherIncomes = $otherIncomes->map(function ($otherIncome) {
            return [
                'reference_number' => $otherIncome->reference_number,
                'donor_id' => $otherIncome->donor_id,
                'project_id' => $otherIncome->project_id,
                'date' => $otherIncome->date,
                'amount' => $otherIncome->amount,
                'name' => $otherIncome->name,
            ];
        });

        $filePath = storage_path('otherIncomes.xlsx');

        (new FastExcel($formattedOtherIncomes))->export($filePath);

        return response()->download($filePath, 'otherIncomes.xlsx');
    }

    public function exportPdf()
    {
        $otherIncomes = $this->getOtherIncomes()->get();

        $pdfContent = Pdf::loadView('livewire.printables.otherIncomes', [
            'otherIncomes' => $otherIncomes,
        ])->output();

        return response()->streamDownload(fn () => print $pdfContent, 'otherIncomes.pdf');
    }

    public function getOtherIncomes()
    {
        $querySet = OtherIncome::query()
            ->orderByDesc('id')
            ->when(! empty($this->search), fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%"))
            ->when(! empty($this->startDate), fn (Builder $q) => $q->whereDate('date', '>=', $this->startDate))
            ->when(! empty($this->endDate), fn (Builder $q) => $q->whereDate('date', '>=', $this->endDate))
            ->when(! empty($this->projectId), fn (Builder $q) => $q->where('project_id', $this->projectId))
            ->when(! empty($this->donorId), fn (Builder $q) => $q->where('donor_id', $this->donorId));

        return $querySet;
    }

    public function calculateTotaOtherIncomeAmount()
    {
        $amount = $this->getOtherIncomes()->sum('amount');

        return $amount;
    }

    public function updated($property)
    {
        if (in_array($property, ['search', 'startDate', 'endDate', 'projectId', 'donorId'])) {
            $this->totalAmount = $this->calculateTotaOtherIncomeAmount();
        }
    }
}
