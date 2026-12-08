<?php

namespace App\Models;

use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Travel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'email',
        'staff',
        'programme',
        'project_id',
        'travel_date',
        'country',
        'hotel_contact',
        'visited_party',
        'hotel_name',
        'hotel_address',
        'approval_date',
        'passport_number',
        'state',
        'phone',
        'visited_party_phone',
        'donor',
        'kin_name',
        'kin_relationship',
        'kin_contact',
        'allergies',
        'dietary_needs',
        'medical_conditions',
        'blood_group',
        'travel_purpose',
        'visited_again',
        'speak_local_language',
        'travel_refusal',
        'security_awareness',
        'country_experience',
        'nationality',
        'reference_no',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employee_travels');
    }

    public function scopeAccessControlled(Builder $query): void
    {
        $can_not_view_all_travels = ! Auth::user()->hasPermissionTo('travel.view');
        $is_employee = Gate::check('do-employee-actions');

        $query->when($can_not_view_all_travels && $is_employee, function (Builder $q) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $q->where('user_id', $user->id);
        })
            ->when($can_not_view_all_travels && ! $is_employee, function (Builder $q) {
                $q->where('id', -1);
            });
    }
}
