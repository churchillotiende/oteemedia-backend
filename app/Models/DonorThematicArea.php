<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorThematicArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id', 'thematic_area_id',
    ];
}
