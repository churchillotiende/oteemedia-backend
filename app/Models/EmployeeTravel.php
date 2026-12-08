<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeTravel extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'travel_id',
    ];
}
