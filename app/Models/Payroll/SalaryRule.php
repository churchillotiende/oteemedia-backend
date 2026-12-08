<?php

namespace App\Models\Payroll;

use App\Models\EmployeeField;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryRule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'name_key',
        'type',
        'amount',
        'amount_type',
        'is_taxable',
        'deducts_from',
        'employer_amount',
        'cap_limit',
    ];

    public const AMOUNT_PERCENTAGE = 'percentage';

    public const AMOUNT_FIXED = 'fixed';

    public const TYPE_EARNING = 'earning';

    public const TYPE_DEDUCTION = 'deduction';

    public const DEDUCTS_GROSS = 'gross';

    public const DEDUCTS_BASIC = 'basic';

    public static function booted(): void
    {
        static::creating(function (SalaryRule $salaryRule) {
            $salaryRule->name_key = strtolower(str_replace(' ', '', $salaryRule->name));
        });

        static::updating(function (SalaryRule $salaryRule) {
            $salaryRule->name_key = strtolower(str_replace(' ', '', $salaryRule->name));
            $salaryRule->employeeFields()->update([
                'type' => $salaryRule->type,
                'name' => $salaryRule->name,
                'amount' => $salaryRule->amount,
                'amount_type' => $salaryRule->amount_type,
                'deducts_or_adds_from' => $salaryRule->deducts_from,
            ]);
        });
    }

    public function employeeFields(): HasMany
    {
        return $this->hasMany(EmployeeField::class, 'salary_rule_id');
    }
}
