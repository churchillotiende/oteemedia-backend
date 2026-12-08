<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayeeSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'company',
        'lower_limit',
        'upper_limit',
        'deduction',
        'highest_band',
        'tfr_with_housing',
        'tfr_without_housing',
        'validate_from',
        'validate_to',
        'created_by ',
        'last_update_date',
    ];
}
