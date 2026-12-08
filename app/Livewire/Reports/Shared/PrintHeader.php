<?php

namespace App\Livewire\Reports\Shared;

use App\Models\GeneralSetting;
use App\Models\LogoSetting;
use Livewire\Component;
use Storage;

class PrintHeader extends Component
{
    public $saved_print_logo;

    public $saved_app_logo;

    public $existing_print_logo;

    public $existing_app_logo;

    public $print_logo;

    public ?GeneralSetting $company_setup;

    public function mount()
    {
        $this->existing_print_logo = LogoSetting::where('name', 'Print Logo')->first();
        $this->existing_app_logo = LogoSetting::where('name', 'App Logo')->first();
        if (isset($this->existing_print_logo)) {
            $this->saved_print_logo = Storage::url($this->existing_print_logo->image_url);
        }
        if (isset($this->existing_app_logo)) {
            $this->saved_app_logo = Storage::url($this->existing_app_logo->image_url);
        }

        $this->company_setup = GeneralSetting::firstOrFail();
    }

    public function render()
    {
        return view('livewire.reports.shared.print-header');
    }
}
