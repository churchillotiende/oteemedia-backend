<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequisitionTravelList extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'requisition_id',
        'travel_item',
        'travel_quantity',
        'cost',
        'travel_requisition_id',
    ];
}
