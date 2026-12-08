<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NhifSettingsFields extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'lower_limit',
        'upper_limit',
        'monthly_premium',
        'nhif_setting_id',
        'deduction_percent',
    ];

    // public function nhifsetting(): BelongsTo
    // {
    //     return $this->belongsTo(NhifSettings::class, 'nhif_setting_id');
    // }
}
