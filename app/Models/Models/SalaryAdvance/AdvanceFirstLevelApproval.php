<?php

namespace App\Models\Models\SalaryAdvance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvanceFirstLevelApproval extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'name',
        'amount',
        'applicants_comment',
        'status',
        'request_id',
        'date',
        'emp_id',
    ];
}
