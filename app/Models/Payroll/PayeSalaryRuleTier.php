<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayeSalaryRuleTier extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'from',
        'to',
        'amount',
    ];

    protected $casts = [
        'from' => 'float',
        'to' => 'float',
        'amount' => 'float',
    ];
}
