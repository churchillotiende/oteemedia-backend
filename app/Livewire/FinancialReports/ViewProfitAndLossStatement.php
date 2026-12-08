<?php

namespace App\Livewire\FinancialReports;

use App\Mail\SendProfitAndLoss;
use App\Models\Account;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Mail;
use Rap2hpoutre\FastExcel\FastExcel;

class ViewProfitAndLossStatement extends Component
{
    public $start_date;

    public $end_date;

    public ?array $emails;

    public function mount()
    {
        $this->emails = [''];
    }

    public function render()
    {

        $start_date = $this->start_date;
        $end_date = $this->end_date;

        $q = Account::where(function ($query) use ($end_date) {
            $query->whereHas('transactions', function ($q) use ($end_date) {
                $q->when($end_date, function ($q) use ($end_date) {
                    $q->whereDate('transaction_date', '<=', $end_date);
                });
            })
                ->orWhereDoesntHave('transactions');
        });

        $accounts = $q->get();

        $bg_styles = ['bg-info', 'bg-purple', 'bg-secondary', 'bg-danger'];

        return view('livewire.financial-reports.view-profit-and-loss-statement', compact('accounts', 'bg_styles', 'start_date', 'end_date'));
    }

    public function printProfitAndLossExcel()
    {
        // dd('printing');
        $start_date = $this->start_date;
        $end_date = $this->end_date;

        $q = Account::whereHas('transactions', function ($q) use ($start_date, $end_date) {
            $q->when($start_date && $end_date, function ($q) use ($start_date, $end_date) {
                $q->whereBetween('transaction_date', [$start_date, $end_date]);
            });
        });

        $accounts = $q->get();

        $bg_styles = ['bg-info', 'bg-purple', 'bg-secondary', 'bg-danger'];

        // Specify the export file path
        $filePath = storage_path('profit_and_loss.xlsx');

        // Export the users to Excel
        (new FastExcel($accounts))->export($filePath);

        // You can also return a response to trigger a download
        return response()->download($filePath, 'profit_and_loss.xlsx');
    }

    public function printProfitAndLossPDF()
    {
        $start_date = $this->start_date ??= date('Y-m-d');

        $end_date = $this->end_date ??= date('Y-m-d');

        // $start_date = $this->start_date;
        // $end_date = $this->end_date;

        $q = Account::with(['transactions' => function ($q) use ($start_date, $end_date) {
            $q->when($start_date && $end_date, function ($q) use ($start_date, $end_date) {
                $q->whereBetween('transaction_date', [$start_date, $end_date]);
            });
        }]);

        // $q = Account::whereHas('transactions', function ($q) use ($start_date, $end_date) {
        //     $q->when(($start_date !== null && $end_date !== null), function ($q) use ($start_date, $end_date) {
        //         $q->whereBetween('transaction_date', [$start_date, $end_date]);
        //     });
        // });

        $accounts = $q->get();

        $bg_styles = ['bg-info', 'bg-purple', 'bg-secondary', 'bg-danger'];

        // $dates = array(0, $date);
        $dates = [$start_date, $end_date];

        $pdfContent = Pdf::loadView('livewire.printables.profit_and_loss', [
            'start_date' => $start_date,
            'end_date' => $end_date,
            'dates' => $dates,
            'accounts' => $accounts,
            'bg_styles' => $bg_styles,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Profit-and-Loss.pdf'
        );
    }

    public function sendProfitAndLoss()
    {
        $start_date = $this->start_date ??= date('Y-m-d');

        $end_date = $this->end_date ??= date('Y-m-d');

        // $start_date = $this->start_date;
        // $end_date = $this->end_date;

        $q = Account::whereHas('transactions', function ($q) use ($start_date, $end_date) {
            $q->when($start_date && $end_date, function ($q) use ($start_date, $end_date) {
                $q->whereBetween('transaction_date', [$start_date, $end_date]);
            });
        });
        // $q = Account::whereHas('transactions', function ($q) use ($start_date, $end_date) {
        //     $q->when(($start_date !== null && $end_date !== null), function ($q) use ($start_date, $end_date) {
        //         $q->whereBetween('transaction_date', [$start_date, $end_date]);
        //     });
        // });

        $accounts = $q->get();

        $bg_styles = ['bg-info', 'bg-purple', 'bg-secondary', 'bg-danger'];

        // $dates = array(0, $date);
        $dates = [$start_date, $end_date];

        $pdfContent = Pdf::loadView('livewire.printables.profit_and_loss', [
            'start_date' => $start_date,
            'end_date' => $end_date,
            'dates' => $dates,
            'accounts' => $accounts,
            'bg_styles' => $bg_styles,
        ]);

        foreach ($this->emails as $email) {
            Mail::to($email)->send(new SendProfitAndLoss(
                $pdfContent,
                $dates,
            ));
        }

        return redirect()->route('profit-and-loss')
            ->with('message.success', 'Sending emails in the background.');
    }

    public function addEmail(): void
    {
        $this->emails[] = '';
    }

    public function removeEmails(int $idx): void
    {
        array_splice($this->emails, $idx, 1);
    }
}
