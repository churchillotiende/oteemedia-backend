<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequisitionApproval extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'requisition_id',
        'user_id',
        'department',
        'status',
        'notes',
    ];

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
