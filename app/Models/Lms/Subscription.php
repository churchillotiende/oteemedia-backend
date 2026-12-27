<?php

namespace App\Models\Lms;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lms_subscriptions';
    protected $fillable = ['user_id', 'subscription_plan_id', 'status', 'gateway', 'gateway_subscription_id', 'starts_at', 'ends_at', 'canceled_at'];
    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'canceled_at' => 'datetime'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function plan(): BelongsTo { return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id'); }
    public function payments(): HasMany { return $this->hasMany(Payment::class, 'subscription_id'); }
    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class, 'subscription_id'); }

    public function isActive(): bool
    {
        return $this->status === 'active' && ($this->ends_at === null || $this->ends_at->isFuture());
    }
}
