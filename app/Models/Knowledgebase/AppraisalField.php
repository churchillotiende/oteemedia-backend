<?php

namespace App\Models\Knowledgebase;

use App\Models\Knowledgebase\Appraisals\AppraisalTemplateSubSection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppraisalField extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'type',
        'appraisal_template_sub_section_id',
    ];

    public function subSection(): BelongsTo
    {
        return $this->belongsTo(AppraisalTemplateSubSection::class, 'appraisal_template_sub_section_id');
    }
}
