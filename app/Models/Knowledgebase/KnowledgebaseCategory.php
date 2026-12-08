<?php

namespace App\Models\Knowledgebase;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Knowledgebase Category
 *
 * @property int $id
 * @property string $name
 */
class KnowledgebaseCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
    ];
}
