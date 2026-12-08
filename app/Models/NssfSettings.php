<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NssfSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'lower_limit',
        'upper_limit',
        'deduction_type',
        'deduction',
        'deduction_percent',
        'highest_band',
        'first_lower_limit',
        'first_upper_limit',
        'second_lower_limit',
        'second_upper_limit',
        'first_employer_contribution',
        'first_employee_contribution',
        'second_employer_contribution',
        'second_employee_contribution',
    ];
}
