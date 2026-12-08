<?php

namespace App\Livewire\Partner;

use App\Models\SubRegionNode;
use Livewire\Component;

class EditNode extends Component
{
    public $node_id;

    public $node;

    public $name;

    public function mount($id)
    {
        $this->node_id = $id;
        $this->node = SubRegionNode::findorfail($id);
        $this->name = $this->node->name;
    }

    public function submit()
    {
        // dd("Hit Edit Node");
        $this->node->name = $this->name;
        $this->node->save();
        session()->flash('message.success', ' updated successfully!');

        return redirect()->route('partner.create-node');
    }

    public function render()
    {
        return view('livewire.partner.edit-node');
    }
}
