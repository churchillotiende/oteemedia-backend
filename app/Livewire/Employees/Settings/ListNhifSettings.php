<?php

namespace App\Livewire\Employees\Settings;

use App\Models\NhifSettings as NhifModel;
use Livewire\Component;

class ListNhifSettings extends Component
{
    public $activated;

    public $deduction_percent;

    public function mount()
    {
        $nhif = NhifModel::query()
            ->first();

        $this->activated = (bool) $nhif?->allow_amount_deduction;
        $this->deduction_percent = $nhif?->deduction_percent;
    }

    public function render()
    {
        $nhifs = NhifModel::query()
            ->get();

        return view('livewire.employees.settings.list-nhif-settings', compact('nhifs'));
    }

    public function updatedActivated()
    {
        $nhif = NhifModel::query()
            ->first();
        $nhif->allow_amount_deduction = $this->activated ? $nhif->allow_amount_deduction ?? now() : null;
        $nhif->save();

        return redirect(route('nhif-settings.list'))->with('message.success', 'Update was successsful');
    }

    public function updatedDeductionPercent()
    {
        $nhif = NhifModel::query()
            ->first();
        $nhif->deduction_percent = $this->deduction_percent;
        $nhif->save();

        return redirect(route('nhif-settings.list'))->with('message.success', 'Update was successsful');
    }
}
