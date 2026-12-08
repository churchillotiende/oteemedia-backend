<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Discussion
 *
 * @property int $referenceable_id
 * @property int $referenceable_type
 */
class Discussion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'referenceable_id',
        'referenceable_type',
    ];

    public function referenceable(): MorphTo
    {
        return $this->morphTo();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(DiscussionMessage::class, 'discussion_id')->orderBy('id', 'ASC');
    }
}
