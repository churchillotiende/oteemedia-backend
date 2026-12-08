<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bank extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bank',
        'name',
        'code',
        'swift',
    ];

    public function bankBranches(): HasMany
    {
        return $this->hasMany(BankBranch::class, 'bank_id');
    }
}
