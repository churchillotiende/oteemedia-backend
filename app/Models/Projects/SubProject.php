<?php

namespace App\Models\Projects;

use App\Models\ExpensePayment;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubProject extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
    ];

    public function expensePayments(): HasMany
    {
        return $this->hasMany(ExpensePayment::class, 'sub_project_id');
    }

    public function invoicePayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'sub_project_id');
    }
}
