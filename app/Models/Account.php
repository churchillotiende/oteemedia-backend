<?php

namespace App\Models;

use App\Models\Shared\CurrencyConversionRate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'number',
        'name',
        'code',
        'account_type',
        'note',
        'account_type_id',
        'category_id',
        'opening_balance',
        'opening_balance_date',
        'is_manual_journal',
        'debit',
        'credit',
        'currency',
        'grant_id',
        'description',
        'system',
        'currency_conversion_rate_id',
        'opening_balance_in_dollars',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'account_id');
    }

    public function conversionRate(): HasMany
    {
        return $this->hasMany(CurrencyConversionRate::class, 'id');
    }
}
