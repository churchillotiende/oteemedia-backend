<?php

namespace App\Livewire\Asset;

use App\Models\Asset;
use Livewire\Component;
use Livewire\WithPagination;

class AssetList extends Component
{
    use WithPagination;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        // dd($id);
        $asset = Asset::findorfail($this->deleteId);

        $asset->delete();
        session()->flash('message.success', ' Asset has been deleted successfully!');

        return redirect()->route('asset.list');

    }

    public function render()
    {
        $assets = Asset::orderBy('name')->paginate(10);

        return view('livewire.asset.asset-list', compact('assets'));
    }
}
