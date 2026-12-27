<?php

namespace App\Models\Lms;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;
    protected $table = 'lms_payments';
    protected $fillable = ['user_id', 'subscription_id', 'course_id', 'provider', 'provider_payment_id', 'status', 'amount', 'currency', 'provider_payload', 'paid_at'];
    protected $casts = ['amount' => 'decimal:2', 'provider_payload' => 'array', 'paid_at' => 'datetime'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function subscription(): BelongsTo { return $this->belongsTo(Subscription::class, 'subscription_id'); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class, 'course_id'); }
}
