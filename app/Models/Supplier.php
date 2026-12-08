<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Supplier extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name', 'contact_person', 'phone_number', 'email', 'country_id', 'address', 'vat_number', 'is_tax_exempted', 'notes', 'bank_id', 'bank_code', 'account_name', 'account_number', 'branch_id', 'supplier_type', 'company_name', 'billed_from', 'shipped_to', 'billing_rate_level', 'payment_terms', 'spouse_name', 'supplier_since', 'contacts_birthday', 'website', 'currency', 'credit_limit', 'name_on_cheque', 'business_number', 'tax_code', 'work_phone', 'branch_id', 'supply_type', 'currency', 'company_name', 'billed_from', 'shipped_to', 'billing_rate_level', 'payment_terms', 'spouse_name', 'supplier_since', 'contacts_birthday', 'website', 'credit_limit', 'name_on_cheque', 'tax_code', 'business_number;            '];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(BankBranch::class, 'branch_id');
    }
}
