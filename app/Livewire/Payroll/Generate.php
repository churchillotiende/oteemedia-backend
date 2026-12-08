<?php

namespace App\Livewire\Payroll;

use App\Mail\SendPayslip;
use App\Models\PayrollData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Url;
use Livewire\Component;

class Generate extends Component
{
    #[Url]
    public ?string $search;

    // public $department;
    public $activeTab = 'tab1';

    public $data = [];

    public function render()
    {

        $payroll_data = PayrollData::with('employee')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.payroll.salary-generate', compact('payroll_data'));
    }

    public function sendEmailToAll()
    {
        $payroll_data = PayrollData::with('employee')
            ->orderByDesc('id')
            ->paginate(10);

        foreach ($payroll_data->items() as $items) {

            Mail::to($items->employee->email)->send(new SendPayslip($items));
        }

        return redirect()->route('salaries')->with('message.success', 'Emails are sent on the background');
    }
}
