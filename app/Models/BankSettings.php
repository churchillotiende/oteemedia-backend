<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'company',
        'bank',
        'bank_code',
        'branch',
        'branch_code',
        'swift',
        'bank_settings_id',
    ];

    public function branches(): HasMany
    {
        return $this->hasMany(BankBranch::class, 'bank_settings_id');
    }
}
