<?php

namespace App\Models\Payroll;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property ?string $month_string
 */
class SalaryPayroll extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'record_no',
        'record_no_string',
        'batch_name',
        'month',
        'year',
        'gross_total',
        'net_total',
    ];

    const STATUS_PENDING = 'pending';

    const STATUS_CLOSED = 'closed';

    public function payslips(): HasMany
    {
        return $this->hasMany(SalaryPayslip::class, 'salary_payroll_id');
    }

    public function monthString(): Attribute
    {
        return Attribute::make(
            get: fn () => Carbon::parse(
                "{$this->year}-{$this->month}-01"
            )->format('F')
        );
    }

    public function basicSalary(): HasMany
    {
        return $this->hasMany(
            SalaryPayslipKeyValue::class,
            'salary_payroll_id'
        )->where('key', 'basic salary');
    }

    public function payslipKeyValues(): HasMany
    {
        return $this->hasMany(
            SalaryPayslipKeyValue::class,
            'salary_payroll_id'
        )->orderBy('index_no', 'ASC');
    }
}
