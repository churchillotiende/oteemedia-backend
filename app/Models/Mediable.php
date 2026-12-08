<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Storage;

class Mediable extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['media_id', 'mediable_id', 'mediable_type'];

    protected static function booted(): void
    {
        static::deleting(function (self $mediable) {
            if (! empty($mediable->media->path)) {
                Storage::delete($mediable->media->path);
            }
        });
    }

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'media_id');
    }
}
