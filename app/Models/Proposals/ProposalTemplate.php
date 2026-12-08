<?php

namespace App\Models\Proposals;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Proposal Template
 *
 * @property string $name
 * @property ?string $description
 * @property ?\Carbon\Carbon $start_date
 * @property ?\Carbon\Carbon $end_date
 * @property ?float $budget
 */
class ProposalTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'deactivated_at',
        'start_date',
        'end_date',
        'budget',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(ProposalTemplateSection::class, 'proposal_template_id');
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class, 'proposal_template_id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereNull('deactivated_at');
    }
}
