<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IncomeTax extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'nhif_relief',

        'pension_fund',

        'home_ownership_savings_plan',

        'january_to_november',

        'allowable_owner_occupier_intereset_december',

        'personal_relief',

        'max_allowed_relief',

        'january_to_march',

        'april_to_june',

        'july_to_september',

        'december_mkir',

        'first_band_threshold',

        'second_band_threshold',

        'third_band_threshold',

        'fourth_band_threshold',

        'excess_band_threshold',

        'first_band_percentage',

        'second_band_percentage',

        'third_band_percentage',

        'fourth_band_percentage',

        'excess_band_percentage',
    ];
}
