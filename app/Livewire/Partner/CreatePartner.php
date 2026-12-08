<?php

namespace App\Livewire\Partner;

use App\Models\Country;
use App\Models\Partner;
use App\Models\SubRegionNode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class CreatePartner extends Component
{
    public $name;

    public $email;

    public $country;

    public $node;

    public $countries;

    public $nodes;

    public $contact_name;

    public $contact_phone;

    protected $rules = [
        'name' => 'required',
        'email' => 'required|email',
        'country' => 'required',
        'node' => 'required',
    ];

    protected $messages = [
        'name.required' => 'This field cannot be empty.',
        'email.required' => 'This field cannot be empty.',
        'country.required' => 'This field cannot be empty.',
        'node.required' => 'This field cannot be empty.',
    ];

    public function mount()
    {
        $this->countries = Country::orderBy('name')->get();
        $this->nodes = SubRegionNode::orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.partner.create-partner');
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            Log::info('Create user');
            $user = User::factory()->create([
                'first_name' => $this->name,
                'surname' => 'Partner',
                'email' => $this->email,
                'password_invalidated_at' => now(),
            ]);
            Log::info('Create partner');
            Partner::create([
                'name' => $this->name,
                'email' => $this->email,
                'country' => $this->country,
                'node' => $this->node,
                'user_id' => $user->id,
                'contact_name' => $this->contact_name,
                'contact_phone' => $this->contact_phone,
            ]);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::info('Error when saving partner:'.$th);
        }

        session()->flash('message.success', $this->name.' created successfully!');

        return redirect()->route('partner.list');
    }
}
