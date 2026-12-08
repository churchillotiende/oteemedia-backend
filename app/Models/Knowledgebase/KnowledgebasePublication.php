<?php

namespace App\Models\Knowledgebase;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Knowledgebase Publication
 *
 * @property int $id
 * @property string $title
 * @property ?string $description
 */
class KnowledgebasePublication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
    ];

    public function media(): HasMany
    {
        return $this->hasMany(KnowledgebasePublicationMedia::class, 'knowledgebase_publication_id');
    }
}
