<?php

namespace App\Livewire\Knowledgebase;

use App\Models\Knowledgebase\Appraisals\AppraisalTemplate;
use Livewire\Component;
use Livewire\WithPagination;

class ListStaffEvaluations extends Component
{
    use WithPagination;

    public function mount() {}

    public function render()
    {
        $records = AppraisalTemplate::query()
            ->with(['employee:id,name'])
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.knowledgebase.list-staff-evaluations', compact('records'));
    }
}
