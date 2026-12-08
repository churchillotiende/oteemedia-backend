<?php

namespace App\Livewire\Grants;

use App\Models\Donor;
use App\Models\Grant as MG;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\WithPagination;
use Rap2hpoutre\FastExcel\FastExcel;

class Grant extends Component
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
        $this->totalAmount = $this->calculateTotalGrantAmount();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $grant = MG::findOrFail($this->deleteId);
        $grant->delete();

        return redirect()->route('grants.index')->with('message.success', 'Grant deleted successfully!');
    }

    public function render()
    {
        $grants = $this->getGrants()->paginate();

        return view('livewire.grants.grant', compact('grants'));
    }

    public function exportExcel()
    {
        $grants = $this->getGrants()->get();
        $formattedGrants = $grants->map(function ($grant) {
            return [
                'reference_number' => $grant->reference_number,
                'donor_id' => $grant->donor_id,
                'project_id' => $grant->project_id,
                'date' => $grant->date,
                'amount' => $grant->amount,
                'name' => $grant->name,
            ];
        });

        $filePath = storage_path('grants.xlsx');

        (new FastExcel($formattedGrants))->export($filePath);

        return response()->download($filePath, 'grants.xlsx');
    }

    public function exportPdf()
    {
        $grants = $this->getGrants()->get();

        $pdfContent = Pdf::loadView('livewire.printables.grants', [
            'grants' => $grants,
        ])->output();

        return response()->streamDownload(fn () => print $pdfContent, 'Grants.pdf');
    }

    public function getGrants()
    {
        $querySet = MG::query()
            ->orderByDesc('id')
            ->when(! empty($this->search), fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%"))
            ->when(! empty($this->startDate), fn (Builder $q) => $q->whereDate('date', '>=', $this->startDate))
            ->when(! empty($this->endDate), fn (Builder $q) => $q->whereDate('date', '>=', $this->endDate))
            ->when(! empty($this->projectId), fn (Builder $q) => $q->where('project_id', $this->projectId))
            ->when(! empty($this->donorId), fn (Builder $q) => $q->where('donor_id', $this->donorId));

        return $querySet;
    }

    public function calculateTotalGrantAmount()
    {
        $amount = $this->getGrants()->sum('amount');

        return $amount;
    }

    public function updated($property)
    {
        // Update totalAmount when relevant filters change
        if (in_array($property, ['search', 'startDate', 'endDate', 'projectId', 'donorId'])) {
            $this->totalAmount = $this->calculateTotalGrantAmount();
        }
    }
}
