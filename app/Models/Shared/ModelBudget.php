<?php

namespace App\Models\Shared;

use App\Models\Proposals\Proposal;
use App\Traits\Shared\HasPaddedIdString;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Budget
 *
 * @property int $referenceable_id
 * @property string $referenceable_type
 * @property float $gross_total
 * @property float $tax_total
 * @property float $net_total
 * @property ?string $notes
 * @property ?Proposal $referenceable
 */
class ModelBudget extends Model
{
    use HasFactory, HasPaddedIdString, SoftDeletes;

    protected $fillable = [
        'referenceable_id',
        'referenceable_type',
        'gross_total',
        'tax_total',
        'net_total',
        'notes',
    ];

    public function referenceable(): MorphTo
    {
        return $this->morphTo();
    }

    public function items(): HasMany
    {
        return $this->hasMany(ModelBudgetItem::class, 'model_budget_id');
    }
}
