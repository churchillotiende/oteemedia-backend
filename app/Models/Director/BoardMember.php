<?php

namespace App\Models\Director;

use App\Models\Employees\Settings\Gender;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BoardMember extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'gender_id',
        'nationality',
        'address',
        'industry',
        'professional_experience',
        'education',
        'committee_membership',
        'designation',
        'organization',
        'phone_number',
        'email',
        'avatar',
        'position',
        'date_of_birth',
    ];

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class, 'gender_id');
    }
}
