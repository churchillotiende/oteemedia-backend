<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name_of_leave_type',
        'code',
        'maximum_carry_over',
        'maximum_consecutive_days_taken',
        'days_earned_per_month',
        'notes',
        'maximum_days_borrowed',
        'treat_holidays_as_leaves',
        'allow_multiple_entitlements_for_the_same_period',
        'before_start_date',
        'leave_period_id',
    ];
}
