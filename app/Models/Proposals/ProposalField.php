<?php

namespace App\Models\Proposals;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Proposal Field
 *
 * @property int $proposal_id
 * @property int $proposal_template_field_id
 * @property ?string $text_value
 * @property ?float $numeric_value
 * @property ?string $file_path_value
 * @property ?string $file_name
 */
class ProposalField extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'proposal_id',
        'proposal_template_field_id',

        'text_value',
        'numeric_value',

        'file_path_value',
        'file_name',
    ];

    public function templateField(): BelongsTo
    {
        return $this->belongsTo(ProposalTemplateField::class, 'proposal_template_field_id');
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class, 'proposal_id');
    }
}
