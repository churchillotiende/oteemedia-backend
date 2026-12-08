<?php

namespace App\Livewire\Partner;

use App\Models\Country;
use App\Models\Partner;
use App\Models\SubRegionNode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class EditPartner extends Component
{
    public $name;

    public $email;

    public $country;

    public $node;

    public $countries;

    public $nodes;

    public $partner;

    public $current_email;

    public $contact_name;

    public $contact_phone;

    public function mount($id)
    {
        $this->partner = Partner::findorfail($id);
        $this->name = $this->partner->name;
        $this->email = $this->partner->email;
        $this->country = $this->partner->country;
        $this->node = $this->partner->node;
        $this->countries = Country::orderBy('name')->get();
        $this->nodes = SubRegionNode::orderBy('name')->get();
        $this->current_email = $this->partner->email;
        $this->contact_phone = $this->partner->contact_phone;
        $this->contact_name = $this->partner->contact_name;
    }

    public function submit()
    {
        // dd('Hit Edit Partner');
        try {
            DB::beginTransaction();
            // get user using email
            $user = User::where('email', $this->current_email)->first();
            if ($this->name) {
                $this->partner->name = $this->name;
                $user->first_name = $this->name;
            }
            if ($this->email) {
                $this->partner->email = $this->email;
                $user->email = $this->email;
            }
            if ($this->country) {
                $this->partner->country = $this->country;
            }
            if ($this->node) {
                $this->partner->node = $this->node;
            }
            if ($this->contact_name) {
                $this->partner->contact_name = $this->contact_name;
            }
            if ($this->contact_phone) {
                $this->partner->contact_phone = $this->contact_phone;
            }
            $this->partner->save();
            $user->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::info('Error when editing partner:'.$th);

            return;
        }

        session()->flash('message.success', 'Partner updated successfully.');

        return redirect()->route('partner.list');
    }

    public function render()
    {
        return view('livewire.partner.edit-partner');
    }
}
