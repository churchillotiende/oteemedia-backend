<?php

namespace App\Livewire\Knowledgebase;

use App\Models\Knowledgebase\Policy;
use Livewire\Component;

class ShowPolicy extends Component
{
    public Policy $policy;

    public $media_path;

    public function mount(int $policy_id)
    {
        $this->policy = Policy::query()->with('currentMedia', 'department')->findOrFail($policy_id);

        $this->media_path = $this->policy->currentMedia?->path ?? '';
    }

    public function render()
    {
        return view('livewire.knowledgebase.show-policy');
    }
}
