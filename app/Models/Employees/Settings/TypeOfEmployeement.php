<?php

namespace App\Models\Employees\Settings;

use App\Models\JobDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TypeOfEmployeement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'employee_id',
    ];

    public function jobDetail(): BelongsTo
    {
        return $this->belongsTo(JobDetail::class);
    }
}
