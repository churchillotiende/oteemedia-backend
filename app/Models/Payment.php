<?php

namespace App\Models;

use App\Models\Banking\Cheque;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['reference_number',
        'project_id',
        'sub_project_id', 'donor_id', 'payment_date', 'payment_method', 'amount', 'receipt_no', 'payable_type', 'payable_id', 'notes', 'user_id', 'withholding_tax', 'amount_paid', 'cheque_number', 'cash_number'];

    const INVOICE = 'App\Models\Invoice';

    const SALARYPAYSLIP = 'App\Models\Payroll\SalaryPayslip';

    protected static function booted(): void
    {
        static::saving(function ($payment) {
            if (empty($payment->cheque_number) && empty($payment->cash_number)) {
                throw new \Exception('Either cheque number or cash number must be provided.');
            }
        });
    }

    public function invoice(): MorphToMany
    {
        return $this->morphedByMany(Invoice::class, 'payable');
    }

    public function expense(): MorphToMany
    {
        return $this->morphedByMany(Expense::class, 'payable');
    }

    public function cheque(): HasOne
    {
        return $this->hasOne(Cheque::class);
    }
}
