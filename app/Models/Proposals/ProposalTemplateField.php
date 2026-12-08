<?php

namespace App\Models\Proposals;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Proposal Template Field
 *
 * @property string $title
 * @property ?string $description
 * @property string $type
 * @property ?int $proposal_template_sub_section_id
 */
class ProposalTemplateField extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'type',
        'proposal_template_sub_section_id',
    ];

    public function subSection(): BelongsTo
    {
        return $this->belongsTo(ProposalTemplateSubSection::class, 'proposal_template_sub_section_id');
    }
}
