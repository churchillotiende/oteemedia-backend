<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * User
 *
 * @property \Illuminate\Support\Collection<int, \Illuminate\Notifications\DatabaseNotification> $unreadNotifications
 * @property string $name
 * @property ?int $partner_id
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'surname',
        'other_names',
        'avatar',
        'email',
        'password',
        'password_invalidated_at',
        'phone_number',
        'id_number',
        'address',
        'gender',
        'birthday',
        'country',
        'religion',
        'marital_status',
        'employee_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected function name(): Attribute
    {
        return Attribute::make(get: fn () => "{$this->first_name} {$this->surname}");
    }

    public function employee(): HasOne
    {
        return $this->HasOne(Employee::class, 'user_id');
    }

    public static function isEmployee()
    {
        return once(function () {
            return (bool) auth()->user()->employee?->id;
        });
    }

    public static function isPartner(): bool
    {
        return once(function () {
            return (bool) Partner::query()
                ->where('user_id', auth()->id())
                ->first()
                ?->id;
        });
    }

    public static function isSupervisor(): bool
    {
        return once(function () {
            return (bool) Employee::query()
                ->where('employee_id', auth()->id())
                ->first()
                ?->id;
        });
    }

    public function partnerId(): Attribute
    {
        return Attribute::make(
            get: fn () => Partner::query()
                ->where('user_id', auth()->id())
                ->first()
                ?->id
        );
    }

    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class, 'user_id');
    }

    public function donor(): HasOne
    {
        return $this->hasOne(Donor::class, 'user_id');
    }

    public function assets(): BelongsToMany
    {
        return $this->belongsToMany(Asset::class, 'asset_assignes');
    }

    public function time_entries(): HasMany
    {
        return $this->hasMany(TimeEntry::class);
    }

    public function getUnreadNotifications()
    {
        return $this->unreadNotifications;
    }
}
