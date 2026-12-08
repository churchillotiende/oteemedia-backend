<?php

namespace App\Models;

use App\Models\Shared\CurrencyConversionRate;
use App\Models\Shared\SystemCode;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property ?string $transaction_type;
 */
class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['system_code_id', 'donor_id', 'sub_project_id', 'type', 'description', 'name', 'class', 'currency_conversion_rate_id', 'project_id', 'approved_by', 'reference_number', 'dollar_credit', 'dollar_debit', 'account_id', 'debit_account_id', 'transaction_category_id', 'debit', 'credit', 'transaction_date', 'due_date', 'transaction_type', 'transaction_reference', 'user_id', 'client_id', 'supplier_id', 'donor_id', 'note'];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    protected function transactionType(): Attribute
    {
        return Attribute::make(
            get: function (string $value) {
                $types = [
                    'receipt' => 'Receipt',
                    'purchase_of_raw_materials' => 'Purchase of Raw Materials',
                    'purchase_of_fixed_assets' => 'Purchase of Fixed Assets',
                    'transfer' => 'Transfer',
                    'debit_note' => 'Debit Note',
                    'credit_note' => 'Credit Note',
                    'withholding_tax' => 'Withholding Tax',
                    'grant' => 'Grant',
                    'sale' => 'Sale',
                    'loan' => 'Loan',
                    'wages_and_salary' => 'Wages and Salary',
                    'expense' => 'Expense',
                    'asset_depreciation' => 'Asset Depreciation',
                    'journal_entry' => 'Journal Entry',
                    'end_project' => 'End Project',
                    'payment' => 'Payment',
                    'advance_payment' => 'Advance Payment',
                    'deposit' => 'Deposit',
                    'bank_charge' => 'Bank Charge',
                    'goods_receive_note' => 'Goods Receive Note',
                    'other_income' => 'Other Income',
                ];

                return $types[$value] ?? ucfirst(str_replace('_', ' ', $value));
            },
        );
    }

    protected function isPosted(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? 'Posted' : 'Non Posted',
        );
    }

    public function creditTotal()
    {
        return $this->sum('credit');
    }

    public function debitTotal()
    {
        return $this->sum('debit');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'approved_by');
    }

    public function conversionRate(): BelongsTo
    {
        return $this->belongsTo(CurrencyConversionRate::class, 'currency_conversion_rate_id');
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function systemCode(): BelongsTo
    {
        return $this->belongsTo(SystemCode::class, 'system_code_id');
    }
}
