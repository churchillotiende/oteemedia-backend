<?php

namespace App\Livewire\Partner;

use App\Models\SubRegionNode;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class CreateNode extends Component
{
    public $name;

    public $nodes;

    protected $rules = [
        'name' => 'required',
    ];

    protected $messages = [
        'name.required' => 'This field cannot be empty.',
    ];

    public function mount()
    {
        $this->nodes = SubRegionNode::all();
    }

    public function render()
    {
        return view('livewire.partner.create-node');
    }

    public function submit()
    {
        $this->validate();
        Log::info('Hit Create Node');
        SubRegionNode::create([
            'name' => $this->name,
        ]);
        session()->flash('message.success', $this->name.' created successfully!');

        return redirect()->route('partner.regions');
    }

    public function delete($id)
    {
        $node = SubRegionNode::findorfail($id);
        $node->delete();
        session()->flash('message.success', ' deleted successfully!');

        return redirect()->route('partner.create-node');
    }
}
