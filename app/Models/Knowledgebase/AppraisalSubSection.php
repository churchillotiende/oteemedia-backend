<?php

namespace App\Models\Knowledgebase;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppraisalSubSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'appraisal_section_id',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(AppraisalSection::class, 'appraisal_section_id');
    }

    public function appraisalFields(): HasMany
    {
        return $this->hasMany(AppraisalField::class, 'appraisal_sub_section_id');
    }
}
