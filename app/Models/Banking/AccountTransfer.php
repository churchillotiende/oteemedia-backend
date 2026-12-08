<?php

namespace App\Models\Banking;

use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountTransfer extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'name',
        'from_account',
        'to_account',
        'amount',
        'date',
    ];

    public function toAccount()
    {
        $bankAccount = BankAccount::findOrFail($this->to_account);
        $name = $bankAccount->account_name;

        return $name;

    }

    public function fromAccount()
    {
        $bankAccount = BankAccount::findOrFail($this->from_account);
        $name = $bankAccount->account_name;

        return $name;

    }
}
