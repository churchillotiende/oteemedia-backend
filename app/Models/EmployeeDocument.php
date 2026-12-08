<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeDocument extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'front_id',

        'back_of_id',

        'cv',

        'kcse_certficate',

        'kcpe_certficate',

        'other',

        'front_id_path',

        'back_of_id_path',

        'cv_path',

        'kcse_certficate_path',

        'kcpe_certficate_path',

        'other_path',

    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
