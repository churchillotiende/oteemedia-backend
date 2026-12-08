<?php

namespace App\Models\Payroll;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayeSalaryRule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'relief_amount',
    ];

    public function tiers(): HasMany
    {
        return $this->hasMany(PayeSalaryRuleTier::class, 'paye_salary_rule_id');
    }
}
