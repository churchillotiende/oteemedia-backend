<?php

namespace App\Models\Lms;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Instructor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lms_instructors';
    protected $fillable = ['user_id', 'headline', 'bio', 'avatar_path', 'social_links'];
    protected $casts = ['social_links' => 'array'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function courses(): BelongsToMany { return $this->belongsToMany(Course::class, 'lms_course_instructor', 'instructor_id', 'course_id'); }
}
