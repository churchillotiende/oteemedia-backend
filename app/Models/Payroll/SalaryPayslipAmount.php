<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryPayslipAmount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'salary_payslip_id',
        'salary_structure_amount_id',
        'name',
        'type',
        'amount',
        'amount_type',
        'is_taxable',
    ];

    public function payslip(): BelongsTo
    {
        return $this->belongsTo(SalaryPayslip::class, 'salary_payslip_id');
    }
}
