<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FirstLevelApproval extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee',
        'employee_id',
        'emp_id',
        'start_date',
        'end_date',
        'delegated_to',
        'status',
        'no_of_days',
        'leave_type',
        'validate_from',
        'validate_to',
        'leave_reason',
        'leave_id',
    ];

    public function leave()
    {
        return $this->belongsTo(Leave::class, 'leave_id');
    }
}
