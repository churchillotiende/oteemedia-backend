<?php

namespace App\Models\Proposals;

use App\Models\Partner;
use App\Models\Shared\ModelBudget;
use App\Models\Shared\ThematicArea;
use App\Traits\Shared\HasPaddedIdString;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Proposal
 *
 * @property string $title
 * @property int $proposal_template_id
 * @property int $partner_id
 * @property int $thematic_area_id
 * @property ?float $budget
 * @property ?\Carbon\Carbon $deactivated_at
 */
class Proposal extends Model
{
    use HasFactory, HasPaddedIdString, SoftDeletes;

    protected $fillable = [
        'title',
        'proposal_template_id',
        'partner_id',
        'thematic_area_id',
        'budget',
        'deactivated_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (Proposal $proposal) {
            activity()
                ->performedOn($proposal)
                ->log('new proposal created');
        });

        static::updating(function (Proposal $proposal) {
            if ($proposal->isClean()) {
                return;
            }

            $name = auth()->user()->name;
            $dirty_fields = implode(', ', array_keys($proposal->getDirty()));
            $log = "{$name} updated the fields: $dirty_fields.";

            $log = str_replace('_id', '', $log);
            $log = str_replace('_', ' ', $log);

            activity()
                ->performedOn($proposal)
                ->log($log);
        });
    }

    public function thematicArea(): BelongsTo
    {
        return $this->belongsTo(ThematicArea::class, 'thematic_area_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(ProposalTemplate::class, 'proposal_template_id');
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(ProposalField::class, 'proposal_id');
    }

    public function modelBudget(): MorphOne
    {
        return $this->morphOne(ModelBudget::class, 'referenceable');
    }
}
