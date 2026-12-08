<?php

namespace App\Models\Knowledgebase\Appraisals;

use App\Models\Employee;
use App\Models\Knowledgebase\AppraisalMeeting;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppraisalTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'subject',
        'description',
        'desired_deadline',
        'manager_id',
        'employee_id',
        'status',
    ];

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function meeting(): HasMany
    {
        return $this->hasMany(AppraisalMeeting::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(AppraisalTemplateSection::class);
    }

    public function supervisors(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'appraisal_template_supervisor');
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class);
    }
}
