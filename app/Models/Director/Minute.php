<?php

namespace App\Models\Director;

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
 * @property string $start_date
 * @property string $end_date
 * @property ?string $description
 * @property ?string $meeting_date
 * @property ?string $status
 */
class Minute extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'title',
        'start_date',
        'meeting_date',
        'status',
        'end_date',
        'description',
        'department_id',
        'employee_id',
    ];

    public function media(): HasMany
    {
        return $this->hasMany(MinuteMedia::class, 'minute_id');
    }

    public function currentMedia(): HasOne
    {
        return $this->hasOne(MinuteMedia::class, 'minute_id')->latestOfMany();
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
