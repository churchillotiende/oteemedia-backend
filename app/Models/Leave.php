<?php

namespace App\Models;

use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property ?string $employee
 * @property ?string $leave_type
 * @property ?string $validate_from
 * @property ?string $validate_to
 * @property ?string $leave_reason
 * @property ?string $status
 * @property ?string $approved_by
 * @property ?string $rejected_by
 * @property ?int $employee_id
 * @property ?int $leave_id
 * @property ?string $delegated_to
 * @property ?string $comments
 * @property ?string $start_date
 * @property ?string $end_date
 * @property ?int $first_level_id
 * @property ?int $final_level_id
 * @property ?string $no_of_days
 * @property ?string $leave_period
 * @property ?string $emp_id
 */
class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee',
        'leave_type',
        'validate_from',
        'validate_to',
        'leave_reason',
        'status',
        'approved_by',
        'rejected_by',
        'employee_id',
        'leave_id',
        'delegated_to',
        'comments',
        'start_date',
        'end_date',
        'first_level_id',
        'final_level_id',
        'no_of_days',
        'leave_period',
        'emp_id',
        'number_of_days_remaining',
    ];

    public function getRemainingDaysAttribute()
    {
        $entitlement = Entitlement::where('employee_id', $this->employee_id)
            ->where('leave_type', $this->leave_type)
            ->first();

        if ($entitlement) {
            // Ensure $days_taken and $days_allocated are integers, defaulting to 0 if they are null or non-integer
            $days_taken = is_numeric($this->no_of_days) ? (int) $this->no_of_days : 0;
            $days_allocated = is_numeric($entitlement->days_allocated) ? (int) $entitlement->days_allocated : 0;

            return $days_allocated - $days_taken;
        }

        return null;
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(LeaveApproval::class, 'leave_id');
    }

    public function first_level_approval(): BelongsTo
    {
        return $this->belongsTo(FirstLevelApproval::class, 'first_level_id');
    }

    public function final_level_approval(): BelongsTo
    {
        return $this->belongsTo(FinalLevelApproval::class, 'first_level_id');
    }

    public function scopeAccessControlled(Builder $query)
    {
        $can_not_view_all_leaves = ! Auth::user()->hasPermissionTo('leaves.view');
        $is_employee = Gate::check('do-employee-actions');

        $query->when($can_not_view_all_leaves && $is_employee, function (Builder $q) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $q->where('employee_id', $user->employee->id);
        })
            ->when($can_not_view_all_leaves && ! $is_employee, function (Builder $q) {
                $q->where('id', -1);
            });
    }
}
