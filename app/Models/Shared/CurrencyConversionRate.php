<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurrencyConversionRate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'currency_from',
        'currency_to',
        'currency_conversion_rates',
    ];
}
