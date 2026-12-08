<?php

namespace App\Livewire\ManualJournals;

use App\Models\ManualJournal as ModelsManualJournal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;
use Rap2hpoutre\FastExcel\FastExcel;

class ManualJournal extends Component
{
    use WithPagination;

    public ?string $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $manualJournal = ModelsManualJournal::findOrFail($this->deleteId);
        $manualJournal->delete();

        return redirect()->route('manual-journals.index')->with('message.success', 'Journal beeen deleted successfully');
    }

    public function render()
    {
        $manualJournals = ModelsManualJournal::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.manual-journals.manual-journal', compact('manualJournals'));
    }

    public function downloadExcel()
    {
        $manualJournals = ModelsManualJournal::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->get([
                'id', 'reference_number', 'date', 'notes', 'total_debit', 'total_credit',
            ]);

        return response()->download(
            (new FastExcel($manualJournals))->export('jounals.xlsx')
        );
    }

    public function downloadPDF()
    {

        $manualJournals = ModelsManualJournal::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->get();

        $debit = [];
        $credit = [];
        foreach ($manualJournals as $field) {
            array_push($debit, $field['total_debit'] ?? 0);
            array_push($credit, $field['total_credit'] ?? 0);
        }

        $totalDebit = array_sum($debit);
        $totalCredit = array_sum($credit);

        $pdfContent = Pdf::loadView('livewire.printables.manual_journals', [
            'manualJournals' => $manualJournals,
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
        ])->output();

        // $pdf = Pdf::loadView('livewire.printables.manual_journals', ['manualJournals', 'totalDebit', 'totalCredit']);

        // return $pdf->stream('JournalEntries.pdf');
        // return response()->stream(
        //     fn () => print $pdfContent,
        //     'JournalEntries.pdf'
        // );
        return response()->streamDownload(
            fn () => print $pdfContent,
            'JournalEntries.pdf'
        );

        // return view('livewire.manual-journals.preview', ['pdfContent' => $pdfContent]);
    }
}
