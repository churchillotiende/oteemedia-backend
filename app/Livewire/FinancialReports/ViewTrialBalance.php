<?php

namespace App\Livewire\FinancialReports;

use App\Mail\SendTrialBalance;
use App\Models\Account;
use App\Models\Donor;
use App\Models\Project;
use App\Models\Projects\SubProject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Livewire\Component;
use Mail;
use Rap2hpoutre\FastExcel\FastExcel;

class ViewTrialBalance extends Component
{
    public ?string $date;

    public ?array $emails;

    public ?Collection $donors;

    public ?int $donor_id;

    public ?int $project_id;

    public ?int $sub_project_id;

    public ?Collection $subProjects;

    public ?Collection $projects;

    public ?string $start_date;

    public function mount()
    {
        $this->emails = [''];
        $this->donors = $this->getDonors();
        $this->projects = $this->getProjects();
        $this->subProjects = $this->getsubProjects();
        $this->project_id = -1;
        $this->sub_project_id = -1;
        $this->donor_id = -1;
    }

    public function updated($property)
    {
        $donor = Donor::where('id', $this->donor_id)->first();
        $this->projects = $donor?->projects;
        $project = Project::query()->where('id', $this->project_id)->first();
        $this->subProjects = $project?->subProjects;
    }

    public function getDonors()
    {
        $donors = Donor::query()->select('id', 'name')->get();

        return $donors;
    }

    public function getProjects()
    {
        $projects = Project::query()->select('id', 'name')->get();

        return $projects;
    }

    public function getSubProjects()
    {
        $subProjects = SubProject::query()->select('id', 'name')->get();

        return $subProjects;
    }

    public function render()
    {
        $end_date = $this->date ??= date('Y-m-d');
        $start_date = $this->start_date ??= date('Y-m-d');

        $donor_id = $this->donor_id;

        $q = Account::where(function ($query) use ($end_date, $start_date) {
            $query->whereHas('transactions', function ($q) use ($end_date, $start_date) {
                $q->when($end_date, function ($q) use ($end_date) {
                    $q->whereDate('transaction_date', '<=', $end_date);
                });
                $q->when($start_date, function ($q) use ($start_date) {
                    $q->whereDate('transaction_date', '>=', $start_date);
                });
                $q->when($this->donor_id != -1, function ($query) {
                    $query->where('donor_id', $this->donor_id);
                });
            });
        });

        // $accounts = $q->orderBy('number', 'asc')->get();
        $accounts = $q->orderBy('id', 'asc')->get();

        $date = $end_date;

        // dd($accounts);
        // $date = date_for_database($end_date);
        // if ($request->type == 'p')
        //     return $this->print_document('trial_balance', $accounts, [0, $date], 0);
        return view('livewire.financial-reports.view-trial-balance', compact('accounts', 'date', 'donor_id'));
    }

    public function printTrialBalanceExcel()
    {
        $end_date = $this->date ?? date('Y-m-d');
        $start_date = $this->start_date ??= date('Y-m-d');

        $q = Account::whereHas('transactions', function ($q) use ($end_date, $start_date) {
            $q->when($end_date, function ($q) use ($end_date) {
                $q->whereDate('transaction_date', '<=', $end_date);
            });
            $q->when($start_date, function ($q) use ($start_date) {
                $q->whereDate('transaction_date', '>=', $start_date);
            });
            $q->when($this->donor_id != -1, function ($query) {
                $query->where('donor_id', $this->donor_id);
            });
        });

        $accounts = $q->orderBy('id', 'asc')->get();

        $date = $end_date;

        $data = collect();
        $debit_total = 0;
        $credit_total = 0;

        // Add header for trial balance date
        $data->push([
            'Account Type' => 'Trial Balance as at',
            'Account Name' => $date,
            'Debit' => '',
            'Credit' => '',
            'Balance' => '',
        ]);

        // Prepare account data
        foreach ($accounts as $i => $account) {
            $debit = $account->transactions()->when($date, fn ($q) => $q->whereDate('transaction_date', '<=', $date))->sum('debit');

            $credit = $account->transactions()->when($date, fn ($q) => $q->whereDate('transaction_date', '<=', $date))->sum('credit');

            $debit_balance = 0;
            $credit_balance = 0;

            if (in_array($account->account_type, ['Asset', 'Expense', 'Current Asset', 'Non Current Asset', 'Bank'], true)) {
                $debit_balance = round($debit - $credit, 4);
                if ($debit_balance < 0) {
                    $credit_balance = $debit_balance * -1;
                    $debit_balance = 0;
                }
            }
            if (in_array($account->account_type, ['Income', 'Liability', 'Equity'], true)) {
                $credit_balance = round($credit - $debit, 4);
                if ($credit_balance < 0) {
                    $debit_balance = $credit_balance * -1;
                    $credit_balance = 0;
                }
            }

            $debit_total += $debit_balance;
            $credit_total += $credit_balance;

            if ($debit_balance > 0 || $credit_balance > 0) {
                $data->push([
                    'Account Type' => $i + 1,
                    'Account Name' => $account->name,
                    'Debit' => $debit_balance > 0 ? number_format($debit_balance, 2) : '',
                    'Credit' => $credit_balance > 0 ? number_format($credit_balance, 2) : '',
                ]);
            }
        }

        // Add summary
        $data->push([
            'Account Type' => '',
            'Account Name' => 'Debit Total',
            'Debit' => number_format($debit_total, 2),
            'Credit' => '',
        ]);

        $data->push([
            'Account Type' => '',
            'Account Name' => 'Credit Total',
            'Debit' => '',
            'Credit' => number_format($credit_total, 2),
        ]);

        if (round($debit_total - $credit_total)) {
            $data->push([
                'Account Type' => '',
                'Account Name' => 'Difference',
                'Debit' => round($debit_total - $credit_total),
                'Credit' => '',
            ]);
        }

        return (new FastExcel($data))->download('TrialBalance.xlsx');
    }

    public function printTrialBalancePDF()
    {
        $end_date = $this->date ??= date('Y-m-d');
        $start_date = $this->start_date ??= date('Y-m-d');

        $q = Account::whereHas('transactions', function ($q) use ($end_date, $start_date) {
            $q->when($end_date, function ($q) use ($end_date) {
                $q->whereDate('transaction_date', '<=', $end_date);
            });
            $q->when($start_date, function ($q) use ($start_date) {
                $q->whereDate('transaction_date', '>=', $start_date);
            });
            $q->when($this->donor_id != -1, function ($query) {
                $query->where('donor_id', $this->donor_id);
            });
        });

        // $accounts = $q->orderBy('number', 'asc')->get();
        $accounts = $q->orderBy('id', 'asc')->get();

        $date = $end_date;

        $dates = [0, $date];

        $pdfContent = Pdf::loadView('livewire.printables.trial_balance', [
            'accounts' => $accounts,
            'date' => $date,
            'dates' => $dates,
        ])->output();

        return response()->streamDownload(fn () => print $pdfContent, 'Trial-Balance.pdf');
    }

    public function sendTrialBalance()
    {
        $end_date = $this->date ??= date('Y-m-d');

        $q = Account::whereHas('transactions', function ($q) use ($end_date) {
            $q->when($end_date, function ($q) use ($end_date) {
                $q->whereDate('transaction_date', '<=', $end_date);
            });
        });

        // $accounts = $q->orderBy('number', 'asc')->get();
        $accounts = $q->orderBy('id', 'asc')->get();

        $date = $end_date;

        $dates = [0, $date];

        $pdfContent = Pdf::loadView('livewire.printables.trial_balance', [
            'accounts' => $accounts,
            'date' => $date,
            'dates' => $dates,
        ]);

        foreach ($this->emails as $email) {
            Mail::to($email)->send(new SendTrialBalance($pdfContent, $date, $dates));
        }

        return redirect()->route('trial-balance')->with('message.success', 'Sending emails in the background.');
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
