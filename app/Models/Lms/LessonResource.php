<?php

namespace App\Models\Lms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LessonResource extends Model
{
    use SoftDeletes;

    protected $table = 'lms_lesson_resources';
    protected $fillable = ['lesson_id', 'name', 'resource_type', 'storage_disk', 'storage_path', 'external_url', 'file_size_bytes', 'sort_order'];

    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class, 'lesson_id'); }
}
