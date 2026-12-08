<?php

namespace App\Models\Knowledgebase;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppraisalComment extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'appraisal_id',
        'employee_id',
        'supervisor_id',
        'comment',
    ];

    public function appraisal(): BelongsTo
    {
        return $this->belongsTo(Appraisal::class);
    }
}
