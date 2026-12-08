<?php

namespace App\Models\Employees\Settings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayrollYear extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'year',
    ];
}
