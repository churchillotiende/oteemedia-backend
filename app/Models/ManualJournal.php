<?php

namespace App\Models;

use App\Models\ManualJournals\ManualJournalBankAccountItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManualJournal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_number',
        'date',
        'notes',
        'total_debit',
        'total_credit',
        'user_id',
        'is_opening_balance',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ManualJournalItem::class, 'manual_journal_id');
    }

    public function bankAccountItems(): HasMany
    {
        return $this->hasMany(ManualJournalBankAccountItem::class, 'manual_journal_id');
    }
}
