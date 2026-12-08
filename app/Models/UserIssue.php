<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserIssue extends Model
{
    use HasFactory;

    protected $fillable = [
        'issue_id', 'employee_id',
    ];
}
