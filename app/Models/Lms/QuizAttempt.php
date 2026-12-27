<?php

namespace App\Models\Lms;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    protected $table = 'lms_quiz_attempts';
    protected $fillable = ['quiz_id', 'user_id', 'score', 'max_score', 'passed', 'started_at', 'submitted_at'];
    protected $casts = ['passed' => 'boolean', 'started_at' => 'datetime', 'submitted_at' => 'datetime'];

    public function quiz(): BelongsTo { return $this->belongsTo(Quiz::class, 'quiz_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function answers(): HasMany { return $this->hasMany(QuizAttemptAnswer::class, 'attempt_id'); }
}
