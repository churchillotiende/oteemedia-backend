<?php

namespace App\Livewire\Partner;

use App\Models\CountryNode;
use App\Models\SubRegionNode;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PartnerRegionsList extends Component
{
    public $subRegionNodes;

    public $countries;

    public $deleteId;

    public function mount()
    {
        $this->subRegionNodes = SubRegionNode::with('countries')->get();
        // dd($this->nodes);
    }

    public function render()
    {
        return view('livewire.partner.partner-regions-list');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        // dd($id);
        // delete all regerences in the pivot table COuntryNode
        try {
            DB::beginTransaction();
            $node_references = CountryNode::where('sub_region_node_id', $this->deleteId)->get();
            foreach ($node_references as $item) {
                $item->delete();
            }
            $sub_region_node = SubRegionNode::findorfail($this->deleteId);
            $sub_region_node->delete();

            session()->flash('message.success', ' deleted successfully!');

            DB::commit();

            return redirect()->route('partner.regions');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        //delete the node

    }
}
