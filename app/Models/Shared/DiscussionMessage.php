<?php

namespace App\Models\Shared;

use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Discussion Message
 *
 * @property int $user_id
 * @property int $discussion_id
 * @property bool $is_current_user
 * @property string $message
 */
class DiscussionMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'discussion_id',
        'user_id',
        'message',
    ];

    public static function booted(): void
    {
        static::creating(function (DiscussionMessage $message) {
            $message->user_id = auth()->id();
        });
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(Discussion::class, 'discussion_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isCurrentUser(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->user_id == auth()->id()
        );
    }
}
