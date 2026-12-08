<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entitlement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'emp_id',
        'name',
        'maximum_consecutive_days_taken',
        'leave_period_id',
        'days_allocated',
        'carry_over_expiry_date',
        'previous_leave_balance',
        'leave_type',
    ];
}
