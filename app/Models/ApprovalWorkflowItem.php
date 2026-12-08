<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApprovalWorkflowItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'approval_workflow_id',
        'approver',
        'approval_stage',
    ];

    public function items(): BelongsTo
    {
        return $this->belongsTo(ApprovalWorkflow::class, 'approval_workflow_id');
    }

    // TODO::Change to employee if neccessary
    public function user()
    {
        return $this->belongsTo(User::class, 'approver');
    }
}
