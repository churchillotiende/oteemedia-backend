<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinalLevelApproval extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'employee',
        'employee_id',
        'start_date',
        'end_date',
        'delegated_to',
        'leave_period',
        'no_of_days',
        'leave_type',
        'validate_from',
        'validate_to',
        'status',
        'leave_reason',
        'leave_id',
    ];

    public function leave()
    {
        return $this->belongsTo(Leave::class, 'leave_id');
    }
}
