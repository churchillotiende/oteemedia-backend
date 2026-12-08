<?php

namespace App\Livewire\ApprovalWorkflow;

use App\Models\ApprovalWorkflow;
use Livewire\Component;

class ViewApprovalWorkflow extends Component
{
    public ?ApprovalWorkflow $approvalWorkflow;

    public function mount($id)
    {
        $this->approvalWorkflow = ApprovalWorkflow::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.approval-workflow.view-approval-workflow');
    }
}
