<?php

namespace App\Models\Lms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lms_courses';
    protected $fillable = ['category_id', 'primary_instructor_id', 'title', 'subtitle', 'slug', 'summary', 'description', 'learning_objectives', 'requirements', 'target_audience', 'thumbnail_path', 'welcome_message', 'congratulations_message', 'level', 'language', 'estimated_duration_minutes', 'status', 'price', 'currency', 'is_featured'];
    protected $casts = ['price' => 'decimal:2', 'is_featured' => 'boolean', 'learning_objectives' => 'array', 'requirements' => 'array', 'target_audience' => 'array'];

    public function category(): BelongsTo { return $this->belongsTo(Category::class, 'category_id'); }
    public function primaryInstructor(): BelongsTo { return $this->belongsTo(Instructor::class, 'primary_instructor_id'); }
    public function instructors(): BelongsToMany { return $this->belongsToMany(Instructor::class, 'lms_course_instructor', 'course_id', 'instructor_id'); }
    public function modules(): HasMany { return $this->hasMany(Module::class, 'course_id')->orderBy('sort_order'); }
    public function sections(): HasMany { return $this->modules(); }
    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class, 'course_id'); }
    public function subscriptionPlans(): BelongsToMany { return $this->belongsToMany(SubscriptionPlan::class, 'lms_subscription_plan_course', 'course_id', 'subscription_plan_id'); }
}
