<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollData extends Model
{
    use HasFactory;

    protected $table = 'payroll_data'; // Assuming your table is named 'payroll_data'

    protected $fillable = [
        'house_allowance',
        'basic_salary',
        'car_allowance',
        'airtime_allowance',
        'employee_id',
        'employee_name',
        'tax_status',
        'nhif_amount',
        'nssf_amount',
        'emp_id',
        'payee_amount',
        'loan',
        'gross_salary',
        'net_pay',
        'year',
        'month',
        'total_allowances',
        'status',
        'total_deductions_before_tax',
        'taxable_pay',
        'tax_relief',
        'income_tax',
        'nhif_relief',
        'salary_advance',
        'gross_pay_after_tax',
        'total_deductions_after_tax',
        'employee_contribution',
        'job_title',
        'housing_levy',
        'voluntary_nssf',
        'pension',
    ];

    protected $dates = ['date_created', 'last_updated_date'];

    protected $casts = [
        'amount' => 'double',
        'actual_amount' => 'double',
    ];

    protected $primaryKey = 'id';

    public $timestamps = false; // Assuming you have date_created and last_updated_date fields for timestamps

    // Override the snakeAttributes method to ensure lowercase field names
    public function snakeAttributes($key)
    {
        return strtolower($key);
    }

    public function employeeFields()
    {
        return $this->hasMany(EmployeeField::class, 'employee_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    // Your relationships or additional methods can be added here if needed
}
