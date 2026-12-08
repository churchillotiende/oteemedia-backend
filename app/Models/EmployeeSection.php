<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'emp_id',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'emp_id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(EmployeeField::class, 'employee_section_id');
    }
}
