<?php

namespace App\Livewire\Dashboard;

use App\Models\Client;
use Livewire\Component;

class CeoDashboard extends Component
{
    public function render()
    {
        // $clients = Client::count();
        return view('livewire.dashboard.ceo-dashboard');
    }
}
