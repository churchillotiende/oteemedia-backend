<?php

namespace App\Models\Knowledgebase;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppraisalMeeting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'appraisal_id',
        'meeting_date',
        'meeting_description',
    ];
}
