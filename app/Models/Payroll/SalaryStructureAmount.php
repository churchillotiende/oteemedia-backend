<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryStructureAmount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'salary_structure_id',
        'name',
        'type',
        'amount',
        'amount_type',
        'is_taxable',
    ];

    const TYPE_EARNING = 'earning';

    const TYPE_DEDUCTION = 'deduction';

    protected $casts = [
        'is_taxable' => 'boolean',
    ];

    public function structure(): BelongsTo
    {
        return $this->belongsTo(SalaryStructure::class, 'salary_structure_id');
    }
}
