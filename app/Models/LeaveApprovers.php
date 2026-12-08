<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string $approver_id
 * @property string $approval_level
 * @property string $final_approver
 * @property string $comments
 * @property string $approver_department
 * @property string $approver_name
 * @property string $request
 * @property string $employee_id
 * @property string $employee_name
 * @property string $emp_id
 */
class LeaveApprovers extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'approver_id',
        'approval_level',
        'final_approver',
        'comments',
        'approver_department',
        'approver_name',
        'request',
        'employee_id',
        'employee_name',
        'emp_id',

    ];
}
