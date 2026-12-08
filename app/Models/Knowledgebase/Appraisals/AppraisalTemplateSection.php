<?php

namespace App\Models\Knowledgebase\Appraisals;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppraisalTemplateSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'appraisal_template_id',
        'title',
        'description',
    ];

    public function appraisalTemplate(): BelongsTo
    {
        return $this->belongsTo(AppraisalTemplate::class, 'appraisal_template_id');
    }

    public function subSections(): HasMany
    {
        return $this->hasMany(AppraisalTemplateSubSection::class, 'appraisal_template_section_id');
    }
}
