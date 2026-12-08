<?php

namespace App\Models;

use App\Models\Shared\ThematicArea;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'thematic_area', 'user_id', 'phone_number',
    ];

    protected static function booted(): void
    {
        static::creating(function (Donor $donor) {
            $user = User::factory()->create([
                'first_name' => $donor->name,
                'surname' => 'Donor',
                'email' => $donor->email,
            ]);

            $donor->user_id = $user->id;
        });

        static::updating(function (Donor $donor) {
            $donor->user->update([
                'first_name' => $donor->name,
                'surname' => 'Donor',
                'email' => $donor->email,
            ]);
        });
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_donors');
    }

    public function grants()
    {
        return $this->hasMany(Grant::class, 'donor_id');
    }

    public function thematicAreas(): BelongsToMany
    {
        return $this->belongsToMany(ThematicArea::class, 'donor_thematic_areas');
    }

    public function expensePayment(): HasMany
    {
        return $this->hasMany(ExpensePayment::class, 'donor_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'donor_id');
    }
}
