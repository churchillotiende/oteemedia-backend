<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequisitionItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'requisition_id',
        'item',
        'description',
        'quantity',
        'market_rate',
        'amount',
    ];
}
