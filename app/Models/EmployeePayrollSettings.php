<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePayrollSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'company',
        'employee_id',
        'pay_group',
        'pay_type',
        'pay_frequency',
        'payment_mode',
        'bank_name',
        'branch',
        'account_no',
        'salary_type',
        'salary_value',
        'allow_overtime',
        'pay_per_hour',
        'allow_leave_payment',
        'leave_daily_rate',
        'house_type',
        'owner_occupier_interest',
        'housing_value',
        'rent_paid_to_employer',
        'home_ownership_savings_plan',
        'tax_free_renumeration',
        'deduct_paye',
        'deduct_withholding_tax',
        'withholding_tax',
        'pin_no',
        'deduct_nssf',
        'nssf_no',
        'nssf_opening_balance',
        'deduct_nhif',
        'nhif_no',
        'nhif_opening_balance',
        'allow_personal_relief',
        'allow_employer_pension',
        'insurance_relief',
        'car_provided',
        'reg_no',
    ];
}
