<?php

namespace App\Models\Accounts;

use App\Models\Account;
use App\Models\BankAccount;
use App\Models\Donor;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherIncome extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_number',

        'donor_id',
        'project_id',
        'date',
        'amount',
        'account_id',
        'bank_account_id',
        'title',
        'notes',
        'sub_project_id',
        'type',
        'name',
        'currency_conversion_rate_id',
        'class',
        'system_code_id',
    ];

    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
