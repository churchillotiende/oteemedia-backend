<?php

namespace App\Models;

use App\Enum\TimerStatus;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

/** @property \App\Models\TimeEntry|null $time_entry */
class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'priority',
        'project_id',
        'status',
        'start_date',
        'end_date',
        'user_id',
        'timer_status',
    ];

    protected $casts = [
        'timer_status' => TimerStatus::class,
    ];

    public static function booted(): void
    {
        static::creating(function (self $task) {
            $task->timer_status = TimerStatus::PENDING;
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function time_entries(): BelongsToMany
    {
        return $this->belongsToMany(TimeEntry::class, 'project_time_entries');
    }

    public function project_time_entry(): HasOne
    {
        return $this->hasOne(ProjectTimeEntry::class, 'task_id')->latestOfMany();
    }

    public function time_entry(): HasOneThrough
    {
        return $this->hasOneThrough(
            TimeEntry::class,
            ProjectTimeEntry::class,
            'task_id', // Foreign key on project_time_entry, (link tasks.id to project_time_entries.TASK_ID)
            'id', // Foreign key on the time_entry (link project_time_entries.time_entry_id to TIME_ENTRIES.ID)
            'id', // Local key on the tasks table
            'time_entry_id', // local key on the project_time_entry table
        );
    }

    public function timesheet_approvals(): BelongsToMany
    {
        return $this->belongsToMany(TimesheetApproval::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'user_id');
    }

    public function scopeAccessControlled(Builder $query): void
    {
        $can_not_view_all_tasks = ! Auth::user()->hasPermissionTo('tasks.view');
        $is_employee = Gate::check('do-employee-actions');

        $query->when($can_not_view_all_tasks && $is_employee, function (Builder $q) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $q->where('user_id', $user->id);
        })
            ->when($can_not_view_all_tasks && ! $is_employee, function (Builder $q) {
                $q->where('id', -1);
            });
    }

    public function scopeNotStopped(Builder $query): void
    {
        $query->where('timer_status', '<>', TimerStatus::STOPPED);
    }
}
