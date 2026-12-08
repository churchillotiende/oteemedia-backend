<?php

namespace App\Livewire\Asset;

use App\Models\AssetAssigne;
use Livewire\Component;
use Livewire\WithPagination;

class AssetAssigneList extends Component
{
    use WithPagination;

    public function render()
    {
        $asset_assignes = AssetAssigne::with('asset', 'user')->paginate(10);

        return view('livewire.asset.asset-assigne-list', compact('asset_assignes'));
    }
}
