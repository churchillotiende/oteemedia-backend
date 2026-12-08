<?php

namespace App\Models\Knowledgebase;

use App\Models\Employee;
use App\Models\Knowledgebase\Appraisals\AppraisalTemplate;
use App\Models\Knowledgebase\Appraisals\EmployeeAppraisalField;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appraisal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'subject',
        'description',
        'desired_deadline',
        'appraisal_template_id',
        'deactivated_at',
        'employee_id',
        'status',
        'supervisor_id',
    ];

    protected static function booted(): void
    {
        static::creating(function (Appraisal $appraisal) {
            activity()
                ->performedOn($appraisal)
                ->log('new appraisal created');
        });

        static::updating(function (Appraisal $appraisal) {
            if ($appraisal->isClean()) {
                return;
            }

            $name = auth()->user()->name;
            $dirty_fields = implode(', ', array_keys($appraisal->getDirty()));
            $log = "{$name} updated the fields: $dirty_fields.";

            $log = str_replace('_id', '', $log);
            $log = str_replace('_', ' ', $log);

            activity()
                ->performedOn($appraisal)
                ->log($log);
        });
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function meeting(): HasMany
    {
        return $this->hasMany(AppraisalMeeting::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(AppraisalSection::class, 'appraisal_id');
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class);
    }

    public function supervisors(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'appraisal_supervisor');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(AppraisalTemplate::class, 'appraisal_template_id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(EmployeeAppraisalField::class, 'appraisal_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(AppraisalComment::class);
    }
}
