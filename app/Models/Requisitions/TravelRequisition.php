<?php

namespace App\Models\Requisitions;

use App\Models\RequisitionApproval;
use App\Models\RequisitionTravelList;
use App\Models\Supplier;
use App\Models\Travel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TravelRequisition extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'reference_number',
        'destination',
        'departure_date',
        'return_date',
        'departure_time',
        'return_time',
        'accommodation',
        'flight_number',
        'hotel_name',
        'hotel_address',
        'hotel_contact_person',
        'hotel_phone_number',
        'hotel_email',
        'additional_info',
        'user_id',
        'country_id',
        'amount',
        'total',
        'note',
        'travel_duration',
        'travel_id',
        'city',
        'donor_id',
        'project_id',
        'sub_project_id',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(RequisitionTravelList::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function approvals()
    {
        return $this->hasMany(RequisitionApproval::class, 'requisition_id');
    }

    public function travel(): BelongsTo
    {
        return $this->belongsTo(Travel::class);
    }
}
