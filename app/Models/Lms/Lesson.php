<?php

namespace App\Models\Lms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lms_lessons';
    protected $fillable = ['module_id', 'title', 'type', 'content', 'video_url', 'video_provider', 'video_asset_id', 'duration_seconds', 'is_free_preview', 'publish_at', 'is_published', 'sort_order'];
    protected $casts = ['is_free_preview' => 'boolean', 'is_published' => 'boolean', 'publish_at' => 'datetime'];

    public function module(): BelongsTo { return $this->belongsTo(Module::class, 'module_id'); }
    public function progress(): HasMany { return $this->hasMany(LessonProgress::class, 'lesson_id'); }
    public function resources(): HasMany { return $this->hasMany(LessonResource::class, 'lesson_id')->orderBy('sort_order'); }
    public function quiz(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(Quiz::class, 'lesson_id'); }
}
