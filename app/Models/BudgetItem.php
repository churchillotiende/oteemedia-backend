<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'budget_id',
        'item',
        'description',
        'quantity',
        'unit_price',
        'sub_total',
    ];
}
