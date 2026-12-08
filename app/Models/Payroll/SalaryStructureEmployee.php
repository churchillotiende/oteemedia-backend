<?php

namespace App\Models\Payroll;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryStructureEmployee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'salary_structure_id',
        'employee_id',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function amounts(): HasManyThrough
    {
        return $this->hasManyThrough(
            SalaryStructureAmount::class,
            SalaryStructure::class,
            'id',
            'salary_structure_id',
            'salary_structure_id',
            'id'
        );
    }
}
