<?php

namespace App\Models\Proposals;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Proposal Template Section
 *
 * @property string $title
 * @property ?string $description
 * @property int $proposal_template_id
 */
class ProposalTemplateSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'proposal_template_id',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(ProposalTemplate::class, 'proposal_template_id');
    }

    public function subSections(): HasMany
    {
        return $this->hasMany(ProposalTemplateSubSection::class, 'proposal_template_section_id');
    }
}
