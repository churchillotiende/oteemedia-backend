<?php

namespace App\Livewire\Partner;

use App\Models\Country;
use Livewire\Component;

class EditCountry extends Component
{
    public $country_id;

    public $name;

    public $country;

    public function mount($id)
    {
        $this->country_id = $id;
        $this->country = Country::findorfail($id);
        $this->name = $this->country->name;
    }

    public function submit()
    {
        // dd("Hit Edit Node");
        $this->country->name = $this->name;
        $this->country->save();
        session()->flash('message.success', ' updated successfully!');

        return redirect()->route('partner.create-country');
    }

    public function render()
    {
        return view('livewire.partner.edit-country');
    }
}
