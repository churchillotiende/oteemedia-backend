<?php

namespace App\Models\Payroll;

use App\Models\Employee;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryPayslip extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'salary_payroll_id',
        'basic_salary',
        'gross_salary',
        'taxable_salary',
        'nssf',
        'gross_income_tax',
        'insurance_relief',
        'personal_relief',
        'net_income_tax',
        'nhif',
        'net_salary',
        'status',
    ];

    const STATUS_PENDING = 'pending';

    const STATUS_REJECTED = 'rejected';

    const STATUS_APPROVED = 'approved';

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(SalaryPayroll::class, 'salary_payroll_id');
    }

    public function amountsTaxable(): HasMany
    {
        return $this->hasMany(SalaryPayslipAmount::class, 'salary_payslip_id')->where('is_taxable', true);
    }

    public function amountsUntaxable(): HasMany
    {
        return $this->hasMany(SalaryPayslipAmount::class, 'salary_payslip_id')->where('is_taxable', false);
    }

    public function keyValues(): HasMany
    {
        return $this->hasMany(SalaryPayslipKeyValue::class, 'salary_payslip_id');
    }

    public function totalNetSalary()
    {
        return $this->sum('net_salary');
    }

    public function totalNssf()
    {
        return $this->sum('nssf');
    }

    public function totalNhif()
    {
        return $this->sum('nhif');
    }

    public function totalInsuranceRelief()
    {
        return $this->sum('insurance_relief');
    }

    public function totalPersonalRelief()
    {
        return $this->sum('personal_relief');
    }

    public function totalNetIncomeTax()
    {
        return $this->sum('net_income_tax');
    }

    public function totalGrossIncomeTax()
    {
        return $this->sum('gross_income_tax');
    }

    public function payment(): MorphToMany
    {
        return $this->morphToMany(Payment::class, 'payable');
    }

    public function paid()
    {
        return $this->payment()->sum('amount_paid');
    }

    public function totalAmount()
    {
        return $this->sum('total');
    }

    public function withheldAmount()
    {
        return $this->payment()->sum('withholding_tax');
    }

    public static function totalWithheldAmount()
    {
        return Payment::sum('withholding_tax');
    }
}
