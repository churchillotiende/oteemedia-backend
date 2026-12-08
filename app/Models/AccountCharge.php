<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountCharge extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bank_account_id',
        'account_id',
        'payment_mode',
        'payment_date',
        'payment_reference',
        'amount',
        'notes',
        'user_id',
    ];

    public function bankAccount()
    {
        return $this->belongsTo(Account::class, 'bank_account_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
