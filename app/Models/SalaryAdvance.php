<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $employee_id
 * @property string $name
 * @property ?float $amount
 * @property string $applicants_comment
 * @property string $emp_id
 */
class SalaryAdvance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'name',
        'amount',
        'applicants_comment',
        'date',
        'emp_id',
    ];
}
