<?php

namespace App\Livewire\Settings;

use App\Models\GeneralSetting;
use Livewire\Component;

class CreateGeneralSettings extends Component
{
    public $name;

    public $code;

    public $address;

    public $phone;

    public $email;

    public $kra_pin;

    public function submit()
    {

        // dd($this->name);
        GeneralSetting::create([
            'name' => $this->name,
            'address' => $this->address,
            'code' => $this->code,
            'phone' => $this->phone,
            'email' => $this->email,
            'kra_pin' => $this->kra_pin,
        ]);

        session()->flash('message.success', 'General Settings saved successfully');

        return redirect()->route('general-settings.list');
    }

    public function render()
    {
        return view('livewire.settings.create-general-settings');
    }
}
