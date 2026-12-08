<?php

namespace App\Models;

/**
 * @property \App\Models\InvoiceItem $items
 */

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'reference_number',
        'invoice_date',
        'due_date',
        'tax',
        'tax_type',
        'currency',
        'exchange_rate',
        'title',
        'subtotal',
        'tax_amount',
        'total',
        'bank_account_id',
        'credit_period',
        'terms',
        'generated_by',
        'status',
        'account_id',
        'notes',
        'donor_id',
        'project_id',
        'sub_projct_id',
        'type',
        'name',
        'currency_conversion_rate_id',
        'class',
        'system_code_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function payment(): MorphToMany
    {
        return $this->morphToMany(Payment::class, 'payable');
    }

    public function paid()
    {
        return $this->payment()->sum('amount_paid');
    }

    public function totalAmount()
    {
        return $this->sum('total');
    }

    public function withheldAmount()
    {
        return $this->payment()->sum('withholding_tax');
    }

    public static function totalWithheldAmount()
    {
        return Payment::sum('withholding_tax');
    }

    public function refund(): HasMany
    {
        return $this->hasMany(Refund::class, 'invoice_id');
    }

    public function refunded()
    {
        return $this->refund()->sum('amount_to_be_refunded');
    }

    public function debitNote(): BelongsTo
    {
        return $this->belongsTo(DebitNote::class, 'invoice_id');
    }

    public function creditNote(): BelongsTo
    {
        return $this->belongsTo(CreditNote::class, 'invoice_id');
    }

    public function withholding(): BelongsTo
    {
        return $this->belongsTo(WithholdingCertificate::class, 'invoice_id');
    }
}
