<?php

namespace App\Models\Shared;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Budget Item
 *
 * @property int $model_budget_id
 * @property string $name
 * @property ?int $tax_id
 * @property ?string $tax_method
 * @property ?float $tax_percentage
 * @property ?float $before_tax
 * @property ?float $tax_amount
 * @property ?float $after_tax
 * @property float $quantity
 * @property float $unit_price
 * @property float $total
 */
class ModelBudgetItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'model_budget_id',
        'name',

        'tax_id',
        'tax_method',
        'tax_percentage',
        'before_tax',
        'tax_amount',
        'after_tax',

        'quantity',
        'unit_price',
        'total',
    ];

    public function budget(): BelongsTo
    {
        return $this->belongsTo(ModelBudget::class, 'model_budget_id');
    }
}
