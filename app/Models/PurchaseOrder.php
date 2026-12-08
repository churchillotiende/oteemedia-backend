<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_no',
        'supplier_id',
        'user_id',
        'order_date',
        'due_date',
        'tax',
        'tax_type',
        'notes',
        'subtotal',
        'tax_amount',
        'total_amount',
        'approved_by_accounts',
        'approved_by_directors',
        'referenceable_id',
        'referenceable_type',
        'project_id',
        'sub_project_id',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class, 'purchase_order_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(PurchaseOrderApproval::class, 'purchase_order_id');
    }

    public function referenceable(): MorphTo
    {
        return $this->morphTo();
    }
}
