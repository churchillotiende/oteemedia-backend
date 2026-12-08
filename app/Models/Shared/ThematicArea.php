<?php

namespace App\Models\Shared;

use App\Models\Project;
use App\Models\Proposals\Proposal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Thematic Area
 *
 * @property string $title
 * @property ?string $description
 * @property ?\Carbon\Carbon $deactivated_at
 */
class ThematicArea extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'deactivated_at',
    ];

    protected $casts = [
        'deactivated_at' => 'datetime',
    ];

    // public function project(): HasOne
    // {
    //     return $this->hasOne(Project::class);
    // }
    public function projects(): BelongsToMany
    {
        // return $this->belongsTo(Project::class);
        return $this->belongsToMany(Project::class, 'project_thematic_areas');
    }

    public function proposal(): HasMany
    {
        return $this->hasMany(Proposal::class, 'thematic_area_id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereNull('deactivated_at');
    }

    public function donors(): BelongsToMany
    {
        return $this->belongsToMany(ThematicArea::class, 'donor_thematic_areas');
    }
}
