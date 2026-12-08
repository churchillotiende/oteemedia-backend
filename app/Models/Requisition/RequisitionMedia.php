<?php

namespace App\Models\Requisition;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Storage;

class RequisitionMedia extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'requisition_id',
        'name',
        'path',
    ];

    protected static function booted(): void
    {
        static::deleting(function (self $media) {
            Storage::delete($media->path);
        });
    }
}
