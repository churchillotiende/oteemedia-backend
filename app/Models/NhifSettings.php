<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class NhifSettings extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lower_limit',
        'upper_limit',
        'deduction_type',
        'deduction',
        'first_lower_limit',

        'first_upper_limit',

        'second_lower_limit',

        'second_upper_limit',

        'third_lower_limit',

        'third_upper_limit',

        'fourth_lower_limit',

        'fourth_upper_limit',

        'fifth_lower_limit',

        'fifth_upper_limit',

        'sixth_lower_limit',

        'sixth_upper_limit',

        'seventh_lower_limit',

        'seventh_upper_limit',

        'eighth_lower_limit',

        'eighth_upper_limit',

        'ninth_lower_limit',

        'ninth_upper_limit',

        'tenth_lower_limit',

        'tenth_upper_limit',

        'eleventh_lower_limit',

        'eleventh_upper_limit',

        'twelve_lower_limit',

        'tweleve_upper_limit',

        'thirteenth_lower_limit',

        'thirteenth_upper_limit',

        'fourteenth_lower_limit',

        'fourteenth_upper_limit',

        'fifteenth_lower_limit',

        'fifteenth_upper_limit',

        'sixteenth_lower_limit',

        'sixteenth_upper_limit',

        'first_monthly_premium',

        'second_monthly_premium',

        'third_monthly_premium',

        'fourth_monthly_premium',

        'fifth_monthly_premium',

        'sixth_monthly_premium',

        'seventh_monthly_premium',

        'eighth_monthly_premium',

        'ninth_monthly_premium',

        'tenth_monthly_premium',

        'eleventh_monthly_premium',

        'tweleveth_monthly_premium',

        'thirteenth_monthly_premium',

        'fourteenth_monthly_premium',

        'fifteenth_premium',

        'sixteenth_premium',

        'deduction_percent',

        'checkbox',
        'nhif_setting_id',
    ];

    public function fields(): HasMany
    {
        return $this->hasMany(NhifSettingsFields::class, 'nhif_setting_id');
    }
}
