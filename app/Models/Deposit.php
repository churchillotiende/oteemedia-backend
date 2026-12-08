<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deposit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'account_id',
        'from_account_id',
        'is_user',
        'received_from',
        'payment_method',
        'amount',
        'transaction_reference',
        'date',
        'user_id',
        'note',
    ];
}
