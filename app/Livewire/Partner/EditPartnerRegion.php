<?php

namespace App\Livewire\Partner;

use App\Models\Country;
use App\Models\CountryNode;
use App\Models\SubRegionNode;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class EditPartnerRegion extends Component
{
    public $node;

    public $country;

    public $node_id;

    public $subRegionNode;

    public $countries;

    public $deleteId;

    public function mount($id)
    {
        $this->node_id = $id;
        $this->subRegionNode = SubRegionNode::where('id', $id)->with('countries')->first();
        $this->node = $this->subRegionNode->name;
        $this->countries = Country::orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.partner.edit-partner-region');
    }

    public function submit()
    {
        // dd($this->country);
        // update the node name
        // add country if iko
        // if country is added update CountryNode
        $this->subRegionNode->name = $this->node;
        $this->subRegionNode->save();
        if ($this->country) {
            CountryNode::create([
                'sub_region_node_id' => $this->node_id,
                'country_id' => $this->country,
                'no_of_partners' => '0',
            ]);
        }

        session()->flash('message.success', ' updated successfully!');

        return redirect()->route('partner.regions');
    }

    public function confirmDelete($id)
    {
        Log::info('Country Id:'.$id);
        $this->deleteId = $id;
    }

    public function delete()
    {
        try {
            Log::info('Start removing country');
            $country_node = CountryNode::where('sub_region_node_id', $this->node_id)
                ->where('country_id', $this->deleteId)
                ->first();
            Log::info($country_node);
            if ($country_node) {
                $country_node->delete();
                session()->flash('message.success', 'Country removed from sub-regional node successfully!');

                return redirect()->route('partner.regions');
            } else {
                return back();
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
