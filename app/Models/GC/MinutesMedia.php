<?php

namespace App\Models\GC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Policy Media
 *
 * @property int $id
 * @property string $name
 * @property string $path
 * @property int $knowledgebase_publication_id
 */
class MinutesMedia extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'path',
        'minute_id',
    ];
}
