<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemCode extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'name',
    ];
}
