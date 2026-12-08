<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeavePeriod extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'leave_period_name',
        'leave_period_start_date',
        'leave_period_end_date',
        'leave_period_status',
        'selected',
    ];

    public function entitlements()
    {
        return $this->HasMany(Entitlement::class, 'leave_period_id');
    }

    public function leaveTypes()
    {
        return $this->HasMany(LeaveType::class, 'leave_period_id');
    }
}
