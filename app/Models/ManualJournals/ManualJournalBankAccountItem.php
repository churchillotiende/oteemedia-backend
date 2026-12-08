<?php

namespace App\Models\ManualJournals;

use App\Models\BankAccount;
use App\Models\ManualJournal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManualJournalBankAccountItem extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'manual_journal_id',
        'bank_account_id',
        'debit',
        'credit',
    ];

    public function ManualJournal(): BelongsTo
    {
        return $this->belongsTo(ManualJournal::class, 'manual_journal_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }
}
