<?php

namespace App\Livewire\Client;

use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Clients extends Component
{
    use WithPagination;

    public ?string $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $client = Client::findOrFail($this->deleteId);
        $client->delete();

        return redirect()->route('clients.index')->with('message.success', 'Client has beeen deleted successfully');
    }

    public function render()
    {
        $clients = Client::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.client.clients', compact('clients'));
    }

    public function uploadClientsInBulk()
    {
        dd('Uploading');
    }
}
