<?php

namespace App\Models;

use App\Models\Banking\Cheque;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpensePayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_number',
        'expense_id',
        'date',
        'payment_mode',
        'amount',
        'reference',
        'account_id',
        'notes',
        'user_id',
        'requires_declaration',
        'employee_id',
        'declaration_date',
        'donor_id',
        'expense_account',
        'cheque_number',
        'cheque_id',
        'project_id',
        'sub_project_id',
    ];

    public function paidFrom()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }

    public function expenseAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'expense_account');
    }

    public function paidBy()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function expensePaymentField(): HasMany
    {
        return $this->hasMany(ExpensePaymentField::class);
    }

    public function mediables(): MorphMany
    {
        return $this->morphMany(Mediable::class, 'mediable');
    }

    public function cheque(): HasOne
    {
        return $this->hasOne(Cheque::class, 'cheque_id');
    }
}
