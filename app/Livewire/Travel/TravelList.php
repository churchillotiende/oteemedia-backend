<?php

namespace App\Livewire\Travel;

use App\Mail\TravelMail;
use App\Models\Travel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class TravelList extends Component
{
    use WithPagination;

    public function render()
    {
        $travels = Travel::query()
            ->with('project')
            ->orderByDesc('id')
            ->accessControlled()
            ->paginate(10);

        return view('livewire.travel.travel-list', compact('travels'));
    }

    public function sendEmail()
    {
        Log::info('Hit Send Email');
        $travels = Travel::with('project')->get();
        $pdfContent = Pdf::loadView('livewire.printables.travel_report', [
            'travels' => $travels,
        ]);
        Log::info('Hit Send Email 1');
        Mail::to(auth()->user()?->employee->email)->send(new TravelMail(
            $pdfContent
        ));
        Log::info('Hit Send Email 2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('travel.list');
    }

    public function exportPdf()
    {
        $travels = Travel::with('project')->get();
        $pdfContent = Pdf::loadView('livewire.printables.travel_report', [
            'travels' => $travels,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Assets.pdf'
        );
    }
}
