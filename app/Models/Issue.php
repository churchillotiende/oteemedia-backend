<?php

namespace App\Models;

use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Issue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'priority', 'due_date', 'milestone_id', 'project_id', 'status', 'user_id'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'user_issues');
    }

    public function scopeAccessControlled(Builder $query)
    {
        $can_not_view_all_issues = ! Auth::user()->hasPermissionTo('issues.view');
        $is_employee = Gate::check('do-employee-actions');

        $query
            ->when($can_not_view_all_issues && $is_employee, function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('user_id', $user->id);
            })
            ->when($can_not_view_all_issues && ! $is_employee, function (Builder $q) {
                $q->where('id', -1);
            });
    }
}
