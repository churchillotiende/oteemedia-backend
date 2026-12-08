<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountryNode extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_region_node_id',
        'country_id',
        'no_of_partners',
    ];
}
