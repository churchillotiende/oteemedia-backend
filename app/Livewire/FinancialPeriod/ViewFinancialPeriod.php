<?php

namespace App\Livewire\FinancialPeriod;

use App\Models\FinancialPeriod;
use Livewire\Component;

class ViewFinancialPeriod extends Component
{
    public $financialPeriod;

    public function mount($id)
    {
        $this->financialPeriod = FinancialPeriod::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.financial-period.view-financial-period');
    }
}
