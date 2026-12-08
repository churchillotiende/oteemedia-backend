<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Validator;

class Currency extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'currency',
        'status',
    ];

    public function mainCurrency()
    {
        $mainCurrency = Currency::where('status', 'open')->first();

        return $mainCurrency;
    }

    public static function boot()
    {
        // TODO::Validate status for currency.
        parent::boot();

        static::saving(function ($model) {
            if ($model->status == 'open' && self::where('status', 'open')->exists()) {
                // throw new \Exception('Only one entry can have "open" status.');
                // return ('There exist a period with an open status');

                $validator = Validator::make([], []);
                $validator->errors()->add('status', 'There already exists a currency with an open status.');
                throw new \Illuminate\Validation\ValidationException($validator);
            }
        });
    }
}
