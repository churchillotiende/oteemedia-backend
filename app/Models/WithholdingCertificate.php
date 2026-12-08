<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WithholdingCertificate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_number',
        'client_id',
        'invoice_id',
        'certificate_date',
        'amount_withheld',
        'certificate_serial_no',
        'payment_date',
        'withholding_certificate',
        'notes',
        'user_id',
        'account_id',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
