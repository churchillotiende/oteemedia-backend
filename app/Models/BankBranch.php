<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankBranch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bank_id',
        'branch_name',
        'branch_code',
    ];

    // public function branches(): BelongsTo
    // {
    //     return $this->belongsTo(Bank::class, 'bank_id');
    // }
}
