<?php

namespace App\Models;

use App\Models\Employees\Settings\PositionLevel;
use App\Models\Employees\Settings\TypeOfEmployeement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobDetail extends Model
{
    use HasFactory, softDeletes;

    protected $fillable = [
        'type_of_employment_id',
        'employee_id',
        'job_title',
        'position_level_id',
        'start_date',
        'supervisor_id',
        'end_date',
        'contract_details',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function typeOfEmployment(): HasOne
    {
        return $this->HasOne(TypeOfEmployeement::class, 'type_of_employment_id');
    }

    public function positionLevel(): HasOne
    {
        return $this->hasOne(PositionLevel::class, 'position_level_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'supervisor_id');
    }
}
