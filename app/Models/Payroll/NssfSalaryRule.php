<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NssfSalaryRule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tier_one_upper_limit',
        'tier_one_employee_pc',
        'tier_one_employer_pc',
        'tier_two_employee_pc',
        'tier_two_employer_pc',
        'total_amount_cap',
    ];
}
