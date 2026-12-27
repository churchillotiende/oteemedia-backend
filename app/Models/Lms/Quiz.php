<?php

namespace App\Models\Lms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $table = 'lms_quizzes';
    protected $fillable = ['lesson_id', 'passing_score', 'time_limit_minutes', 'attempt_limit', 'shuffle_questions', 'show_correct_answers'];
    protected $casts = ['shuffle_questions' => 'boolean', 'show_correct_answers' => 'boolean'];

    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class, 'lesson_id'); }
    public function questions(): HasMany { return $this->hasMany(QuizQuestion::class, 'quiz_id')->orderBy('sort_order'); }
    public function attempts(): HasMany { return $this->hasMany(QuizAttempt::class, 'quiz_id'); }
}
