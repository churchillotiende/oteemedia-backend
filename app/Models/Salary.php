<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salary extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'pay_group',
        'pay_type',
        'net_salary',
        'basic_salary',
        'house_allowance',
        'pay_frequency',
        'bank',
        'branch',
        'pay_third_party',
        'third_party_name',
        'third_party_reference',
        'currency',
        'amount',
        'comments',
        'account_number',
        'account_name',
        'account_type',
        'mode_of_payment',
        'routing_number',
        'routing_amount',
        'current_salary',
        'effective_date',
        'created_by',
        'deduct_nhif',
        'deduct_payee',
        'deduct_nssf',
        'allow_personal_relief',
        'housing_levy',
        'voluntary_nssf',
        'pension',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    protected $casts = [
        'employee_id' => 'integer',
    ];
}
