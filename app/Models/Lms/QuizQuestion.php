<?php

namespace App\Models\Lms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizQuestion extends Model
{
    protected $table = 'lms_quiz_questions';
    protected $fillable = ['quiz_id', 'question_type', 'prompt', 'options', 'correct_answer', 'explanation', 'points', 'sort_order'];
    protected $casts = ['options' => 'array', 'correct_answer' => 'array'];

    public function quiz(): BelongsTo { return $this->belongsTo(Quiz::class, 'quiz_id'); }
}
