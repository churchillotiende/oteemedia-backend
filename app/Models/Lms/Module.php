<?php

namespace App\Models\Lms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lms_modules';
    protected $fillable = ['course_id', 'title', 'description', 'sort_order'];

    public function course(): BelongsTo { return $this->belongsTo(Course::class, 'course_id'); }
    public function lessons(): HasMany { return $this->hasMany(Lesson::class, 'module_id')->orderBy('sort_order'); }
    public function lectures(): HasMany { return $this->lessons(); }
}
