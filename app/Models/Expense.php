<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_number',
        'reference_type',
        'document_reference_number',
        'date',
        'supplier_id',
        'project_id',
        'proposal_id',
        'amount',
        'due_date',
        'notes',
        'user_id',
        'document_id',
        'referenceable_id',
        'referenceable_type',
        'donor_id',
        'sub_project_id',
        'type',
        'name',
        'currency_conversion_rate_id',
        'class',
        'system_code_id',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function referenceable(): MorphTo
    {
        return $this->morphTo();
    }

    public function expensePayments(): HasMany
    {
        return $this->hasMany(ExpensePayment::class, 'expense_id');
    }

    public function paid()
    {
        return $this->expensePayments()->sum('amount');
    }

    public function refund(): HasMany
    {
        return $this->hasMany(Refund::class, 'expense_id');
    }

    public function refunded()
    {
        return $this->refund()->sum('amount_to_be_refunded');
    }

    public function mediables(): MorphMany
    {
        return $this->morphMany(Mediable::class, 'mediable');
    }

    public function payment(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }
}
