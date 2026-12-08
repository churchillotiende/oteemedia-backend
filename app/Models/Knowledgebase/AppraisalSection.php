<?php

namespace App\Models\Knowledgebase;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppraisalSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'appraisal_id',
        'title',
        'description',
    ];

    public function appraisal(): BelongsTo
    {
        return $this->belongsTo(Appraisal::class, 'appraisal_id');
    }

    public function subSections(): HasMany
    {
        return $this->hasMany(AppraisalSubSection::class, 'appraisal_section_id');
    }

    public function secondAppraisalTemplate(): BelongsTo
    {
        return $this->belongsTo(SecondAppraisalTemplate::class, 'second_appraisal_template_id');
    }

    public function thirdAppraisalTemplate(): BelongsTo
    {
        return $this->belongsTo(ThirdAppraisalTemplate::class, 'third_appraisal_template_id');
    }
}
