<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryStructure extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'has_paye',
        'has_nssf',
        'has_nhif',
    ];

    protected $casts = [
        'has_paye' => 'boolean',
        'has_nssf' => 'boolean',
        'has_nhif' => 'boolean',
    ];

    public function amounts(): HasMany
    {
        return $this->hasMany(SalaryStructureAmount::class, 'salary_structure_id');
    }

    public function salaryStructureEmployees(): HasMany
    {
        return $this->hasMany(SalaryStructureEmployee::class, 'salary_structure_id');
    }
}
