<?php

namespace App\Livewire\Settings;

use App\Models\GeneralSetting;
use Livewire\Component;

class EditGeneralSettings extends Component
{
    public $setting;

    public $name;

    public $email;

    public $phone;

    public $address;

    public $code;

    public $kra_pin;

    public function mount($id)
    {
        $this->setting = GeneralSetting::findorfail($id);
        $this->name = $this->setting->name;
        $this->email = $this->setting->email;
        $this->phone = $this->setting->phone;
        $this->address = $this->setting->address;
        $this->code = $this->setting->code;
        $this->kra_pin = $this->setting->kra_pin;
    }

    public function submit()
    {
        $this->setting->name = $this->name;
        $this->setting->email = $this->email;
        $this->setting->phone = $this->phone;
        $this->setting->address = $this->address;
        $this->setting->code = $this->code;
        $this->setting->kra_pin = $this->kra_pin;
        $this->setting->save();

        session()->flash('message.success', 'General Settings updated successfully');

        return redirect()->route('general-settings.list');
    }

    public function render()
    {
        return view('livewire.settings.edit-general-settings');
    }
}
