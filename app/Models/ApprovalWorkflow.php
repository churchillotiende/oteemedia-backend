<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApprovalWorkflow extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'stages',
        'notes',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ApprovalWorkflowItem::class, 'approval_workflow_id');
    }
}
