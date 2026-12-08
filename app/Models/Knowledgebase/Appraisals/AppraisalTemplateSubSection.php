<?php

namespace App\Models\Knowledgebase\Appraisals;

use App\Models\Knowledgebase\AppraisalField;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppraisalTemplateSubSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'appraisal_template_section_id',
        'title',
        'description',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(AppraisalTemplateSection::class, 'appraisal_template_section_id');
    }

    public function appraisalTemplateSectionFields(): HasMany
    {
        return $this->hasMany(AppraisalTemplateSectionField::class, 'appraisal_template_sub_section_id');
    }

    public function appraisalFields(): HasMany
    {
        return $this->hasMany(AppraisalField::class, 'appraisal_template_sub_section_id');
    }
}
