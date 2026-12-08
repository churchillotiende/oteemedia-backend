<?php

namespace App\Models\Proposals;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Proposal Template Sub Section
 *
 * @property string $title
 * @property ?string $description
 * @property int $proposal_template_section_id
 */
class ProposalTemplateSubSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'proposal_template_section_id',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(ProposalTemplateSection::class, 'proposal_template_section_id');
    }

    public function templateFields(): HasMany
    {
        return $this->hasMany(ProposalTemplateField::class, 'proposal_template_sub_section_id');
    }
}
