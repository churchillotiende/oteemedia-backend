<?php

namespace App\Models\Lms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lms_subscription_plans';
    protected $fillable = ['name', 'slug', 'description', 'price', 'currency', 'billing_interval', 'interval_count', 'trial_days', 'is_active'];
    protected $casts = ['price' => 'decimal:2', 'is_active' => 'boolean'];

    public function courses(): BelongsToMany { return $this->belongsToMany(Course::class, 'lms_subscription_plan_course', 'subscription_plan_id', 'course_id'); }
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class, 'subscription_plan_id'); }
}
