<?php

namespace App\Models\Payroll;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryPayslipKeyValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'salary_payroll_id',
        'salary_payslip_id',
        'employee_id',
        'index_no',

        'key',
        'amount',
        'type',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
