<?php

namespace App\Models\Knowledgebase;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Policy
 *
 * @property int $id
 * @property string $title
 * @property int $department_id
 * @property ?string $description
 */
class Policy extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'department_id',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(PolicyMedia::class, 'policy_id')->orderByDesc('id');
    }

    public function currentMedia(): HasOne
    {
        return $this->hasOne(PolicyMedia::class, 'policy_id')->latestOfMany();
    }
}
