<?php

namespace App\Livewire\Asset;

use App\Models\Asset;
use App\Models\AssetAssigne;
use App\Models\User;
use Livewire\Component;

class CreateAssetAssigne extends Component
{
    public $assets;

    public $users;

    public $asset;

    public $user;

    public $assigned_date;

    public function mount()
    {
        $this->assets = Asset::orderBy('name')->get();
        $this->users = User::orderBy('first_name')->get();
    }

    public function submit()
    {
        AssetAssigne::create([
            'asset_id' => $this->asset,
            'user_id' => $this->user,
            'assigned_date' => $this->assigned_date,
        ]);

        session()->flash('message.success', ' created successfully!');

        return redirect()->route('asset.assigne-list');
    }

    public function render()
    {
        return view('livewire.asset.create-asset-assigne');
    }
}
