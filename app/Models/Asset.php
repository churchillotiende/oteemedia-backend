<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'model',
        'warrenty_duration',
        'status',
        'purchase_date',
        'current_date',
        'purchase_amount',
        'current_amount',
        'depreciation_rate',
        'warrenty_end_date',
        'account_id',
        'account_type_id',
        'category',
    ];

    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'asset_assignes');
    }
}
