<?php

namespace App\Models\Procurement;

use App\Enum\Status;
use App\Models\Requisition\RequisitionMedia;
use App\Models\RequisitionApproval;
use App\Models\RequisitionItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Imprest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'requested_by',
        'reference_no',
        'user_id',
        'date',
        'expected_delivery_date',
        'notes',
        'total',
        'approved_by_procurement',
        'approved_by_accounts',
        'approved_by_directors',
        'title',
        'donor_id',
        'project_id',
        'sub_project_id',
    ];

    protected $casts = [
        'date' => 'datetime',
        'expected_delivery_date' => 'datetime',
        'total' => 'float',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(RequisitionItem::class, 'requisition_id');
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(RequisitionApproval::class, 'approved_by');
    }

    public function approvals()
    {
        return $this->hasMany(RequisitionApproval::class, 'requisition_id');
    }

    public function approvedStatus(): HasOne
    {
        return $this->hasOne(RequisitionApproval::class, 'requisition_id')
            ->latestOfMany('id')
            ->where('status', Status::APPROVED->value);
    }

    public function media(): HasMany
    {
        return $this->hasMany(RequisitionMedia::class, 'imprest_id');
    }

    public function currentMedia(): HasOne
    {
        return $this->hasOne(RequisitionMedia::class, 'imprest_id')->latestOfMany();
    }
}
