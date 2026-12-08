<?php

namespace App\Models;

use App\Models\Payroll\SalaryRule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeField extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'type',
        'employee_id',
        'name',
        'amount_type',
        'deducts_or_adds_from',
        'amount',
        'salary_rule_id',
        'deleted_at',
        'deducts_from',
        'employer_contribution',
        'cap_limit',
    ];

    public static function boot()
    {
        parent::boot();

        // Event to generate and ensure uniqueness of name_key during creation
        static::creating(function (EmployeeField $employeeField) {
            $employeeField->name_key = strtolower(str_replace(' ', '', $employeeField->name));
            $employeeField->ensureUniqueNameKey();
        });

        // Event to update name_key and related records during updating
        static::updating(function (EmployeeField $employeeField) {
            // Check if name has been modified
            if ($employeeField->isDirty('name')) {
                $employeeField->name_key = strtolower(str_replace(' ', '', $employeeField->name));
                $employeeField->ensureUniqueNameKey();
            }
        });
    }

    // Method to ensure uniqueness of name_key
    protected function ensureUniqueNameKey()
    {
        $suffix = '';
        $count = 1;

        // Check if name_key is already taken, and if so, append a suffix to make it unique
        while (EmployeeField::where('name_key', $this->name_key.$suffix)->where('id', '!=', $this->id)->exists()) {
            $suffix = '_'.$count++;
        }

        $this->name_key .= $suffix;
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(EmployeeSection::class, 'employee_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function payrollData(): BelongsTo
    {
        return $this->belongsTo(PayrollData::class, 'employee_id');
    }

    public function salaryRule(): BelongsTo
    {
        return $this->belongsTo(SalaryRule::class, 'salary_rule_id');
    }
}
