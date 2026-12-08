<?php

namespace App\Models\Knowledgebase\Appraisals;

use App\Models\Knowledgebase\Appraisal;
use App\Models\Knowledgebase\AppraisalField;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** EmployeeAppraisal Field
 *
 * @property int $appraisal_id
 * @property int $appraisal_field_id
 * @property ?string $text_value
 * @property ?float $numeric_value
 * @property ?string $file_path_value
 * @property ?string $file_name
 */
class EmployeeAppraisalField extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'appraisal_id',
        'appraisal_field_id',

        'text_value',
        'numeric_value',
        'file_path_value',
        'file_name',
    ];

    public function templateField(): BelongsTo
    {
        return $this->belongsTo(AppraisalField::class, 'appraisal_field_id');
    }

    public function appraisal(): BelongsTo
    {
        return $this->belongsTo(Appraisal::class, 'appraisal_id');
    }
}
