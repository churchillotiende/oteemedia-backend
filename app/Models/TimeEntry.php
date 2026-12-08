<?php

namespace App\Models;

use App\Jobs\StopTimerJob;
use App\Services\Projects\TaskService;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class TimeEntry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'start_time', 'end_time', 'duration'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public static function booted(): void
    {
        static::created(function (TimeEntry $time_entry) {
            // Dispatch a job, event, or perform some action when a new TimeEntry is created
            StopTimerJob::dispatch($time_entry->id)
                ->delay(now()->addHours(3));  // Delay the start timer job by 3 hours;
        });
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_time_entries');
    }

    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'project_time_entries');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function projectTimeEntry(): HasOne
    {
        return $this->hasOne(ProjectTimeEntry::class, 'time_entry_id')->latestOfMany();
    }

    public function pause(): void
    {
        TaskService::pauseTimeEntry($this);
    }

    public function stop(): void
    {
        TaskService::stopTimeEntry($this);
    }

    public function isRunning()
    {
        return $this->end_time === null;
    }

    public function scopeAccessControlled(Builder $query): void
    {
        $can_not_view_all_tasks = ! Auth::user()->hasPermissionTo('time_entries.view');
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
}
