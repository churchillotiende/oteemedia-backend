<?php

namespace App\Livewire\Account;

use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateProfile extends Component
{
    use WithFileUploads;

    public $user;

    public $first_name;

    public $surname;

    public $address;

    public $country;

    public $countries;

    public $gender;

    public $email;

    public $phone_number;

    public $id_number;

    public $birthday;

    public $religion;

    public $marital_status;

    public $avatar;

    public $photo;

    public function mount()
    {
        $this->countries = Country::orderBy('name')->get();
        $this->user = User::where('id', auth()->user()->id)->with('roles')->first();
        $this->first_name = $this->user->first_name;
        $this->surname = $this->user->surname;
        $this->address = $this->user->address;
        $this->country = $this->user->country;
        $this->gender = $this->user->gender;
        $this->email = $this->user->email;
        $this->phone_number = $this->user->phone_number;
        $this->id_number = $this->user->id_number;
        $this->birthday = $this->user->birthday;
        $this->religion = $this->user->religion;
        $this->marital_status = $this->user->marital_status;
        $this->photo = Storage::url($this->user->avatar);
    }

    public function submit()
    {
        // dd($this->avatar);
        if ($this->avatar) {

            $this->user->avatar = $this->avatar->store('public/profile');

        }
        if ($this->first_name) {
            $this->user->first_name = $this->first_name;
        }
        if ($this->surname) {
            $this->user->surname = $this->surname;
        }
        if ($this->address) {
            $this->user->address = $this->address;
        }
        if ($this->country) {
            $this->user->country = $this->country;
        }
        if ($this->gender) {
            $this->user->gender = $this->gender;
        }
        if ($this->email) {
            $this->user->email = $this->email;
        }
        if ($this->phone_number) {
            $this->user->phone_number = $this->phone_number;
        }
        if ($this->id_number) {
            $this->user->id_number = $this->id_number;
        }
        if ($this->birthday) {
            $this->user->birthday = $this->birthday;
        }
        if ($this->religion) {
            $this->user->religion = $this->religion;
        }
        if ($this->marital_status) {
            $this->user->marital_status = $this->marital_status;
        }
        $this->user->save();

        session()->flash('message.success', 'User Details Saved Successfully');

        return redirect()->route('account.profile');
    }

    public function render()
    {
        return view('livewire.account.update-profile');
    }
}
