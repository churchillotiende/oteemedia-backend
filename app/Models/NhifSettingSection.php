<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class NhifSettingSection extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'nhif_setting_id',
    ];

    public function fields(): HasMany
    {
        return $this->hasMany(NhifSettingsFields::class, 'nhif_setting_id');
    }
}
