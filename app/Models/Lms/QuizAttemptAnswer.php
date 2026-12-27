<?php

namespace App\Models\Lms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttemptAnswer extends Model
{
    protected $table = 'lms_quiz_attempt_answers';
    protected $fillable = ['attempt_id', 'question_id', 'answer', 'is_correct', 'points_awarded'];
    protected $casts = ['answer' => 'array', 'is_correct' => 'boolean'];

    public function attempt(): BelongsTo { return $this->belongsTo(QuizAttempt::class, 'attempt_id'); }
    public function question(): BelongsTo { return $this->belongsTo(QuizQuestion::class, 'question_id'); }
}
