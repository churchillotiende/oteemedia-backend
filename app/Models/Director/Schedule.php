<?php

namespace App\Models\Director;

use App\Models\Department;
use App\Models\Director\SheduleMedia as ScheduleMedia;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Schedule
 *
 * @property int $id
 * @property string $title
 * @property int $department_id
 * @property ?string $description
 * @property ?string $time
 * @property ?string $location
 * @property ?string $employee_id
 * @property ?string $attatchement_to
 * @property ?string $attatchement_to_partner
 * @property ?string $attatchement_to_donor
 * @property ?string $status
 */
class Schedule extends Model
{
    use HasFactory , SoftDeletes;

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected $fillable = [
        'title',
        'start_date',
        'end_date',
        'status',
        'start_time',
        'end_time',
        'attatchement_to',
        'attatchement_to_partner',
        'attatchement_to_donor',
        'department_id',
        'description',
        'time',
        'location',
        'employee_id',
    ];

    protected $dates = ['start_date', 'end_date'];

    public function getStatusAttribute($value)
    {
        if ($value === 'completed') {
            return 'Completed';
        }

        if ($value === 'cancelled') {
            return 'Cancelled';
        }

        $today = Carbon::today();

        if ($this->start_date && $this->start_date->isToday()) {
            return 'In Progress';
        } elseif ($this->end_date && $this->end_date->isToday()) {
            return 'Overdue';
        } elseif ($this->end_date && $this->end_date->lt($today)) {
            return 'Pending';
        }

        return 'Pending'; // Default status if none of the conditions are met
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(ScheduleMedia::class, 'schedule_id')->orderByDesc('id');
    }

    public function currentMedia(): HasOne
    {
        return $this->hasOne(ScheduleMedia::class, 'schedule_id')->latestOfMany();
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attatchement_to_partner');
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attatchement_to_partner');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attatchment_to');
    }
}
