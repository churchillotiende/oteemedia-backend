<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProjectTimeEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'time_entry_id',
        'task_id',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function timeEntry(): HasOne
    {
        return $this->hasOne(TimeEntry::class, 'id', 'time_entry_id');
    }
}
