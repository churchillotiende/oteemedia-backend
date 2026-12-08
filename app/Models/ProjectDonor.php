<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectDonor extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'donor_id',
    ];
}
