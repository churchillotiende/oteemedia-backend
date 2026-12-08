<?php

namespace App\Livewire\Partner;

use App\Models\Country;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class CreateCountry extends Component
{
    public $name;

    public $countries;

    public $deleteId;

    protected $rules = [
        'name' => 'required',
    ];

    protected $messages = [
        'name.required' => 'This field cannot be empty.',
    ];

    public function mount()
    {
        $this->countries = Country::orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.partner.create-country');
    }

    public function submit()
    {
        $this->validate();
        Log::info('Hit Create Country');
        Country::create([
            'name' => $this->name,
        ]);
        session()->flash('message.success', $this->name.' created successfully!');

        return redirect()->route('partner.regions');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $country = Country::findorfail($this->deleteId);

        if ($country->id > 54) {
            $country->delete();
            session()->flash('message.success', ' Country deleted successfully!');
        } else {
            session()->flash('message.warning', 'You cannot delete this country.');
        }

        return redirect()->route('partner.create-country');
    }
}
