<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankReconciliation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'account_id',
        'start_date',
        'end_date',
        'system_amount',
        'open_amount',
        'close_amount',
        'transactions',
        'user_id',
    ];

    protected $casts = [
        'transactions' => 'json',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function items()
    {
        return $this->hasMany(Transaction::class);
    }
}
