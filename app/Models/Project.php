<?php

namespace App\Models;

use App\Models\Projects\SubProject;
use App\Models\Shared\ThematicArea;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'employee_id',
        'priority',
        'thematic_area_id',
        'status',
        'budget',
        'start_date',
        'end_date',
        'reference_no',
        'user_id',
        'sub_project_id',
    ];

    public function title(): Attribute
    {
        return Attribute::make(get: fn () => $this->name);
    }

    public function thematicAreas(): BelongsToMany
    {
        return $this->belongsToMany(ThematicArea::class, 'project_thematic_areas');
    }

    public function donors(): BelongsToMany
    {
        return $this->belongsToMany(Donor::class, 'project_donors'); // Replace 'project_donors' with your pivot table name
    }

    public function partners(): BelongsToMany
    {
        return $this->belongsToMany(Partner::class, 'project_partners'); // Replace 'project_partners' with your pivot table name
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class);
    }

    public function time_entries(): BelongsToMany
    {
        return $this->belongsToMany(TimeEntry::class, 'project_time_entries');
    }

    public function budget(): HasOne
    {
        return $this->hasone(Budget::class);
    }

    public function travel(): BelongsTo
    {
        return $this->belongsTo(Travel::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'project_id');
    }

    public function invoicePayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'project_id');
    }

    public function expensePayments(): HasManyThrough
    {
        return $this->hasManyThrough(ExpensePayment::class, Expense::class);
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'project_employees');
    }

    public function subProjects(): HasMany
    {
        return $this->hasMany(SubProject::class);
    }

    public function scopeAccessControlled(Builder $query)
    {
        $can_not_view_all_projects = ! Auth::user()->hasPermissionTo('projects.view');
        $is_employee = Gate::check('do-employee-actions');

        $query->when($can_not_view_all_projects && $is_employee, function (Builder $q) {
            $q->where('user_id', Auth::id());
        });
        $query->when($can_not_view_all_projects && ! $is_employee, function (Builder $q) {
            $q->where('user_id', -1);
        });
    }

    public function mediables(): MorphMany
    {
        return $this->morphMany(Mediable::class, 'mediable');
    }
}
