<?php

namespace App\Traits\Shared;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property int $id
 * @property string $id_string
 */
trait HasPaddedIdString
{
    public function idString(): Attribute
    {
        return ATtribute::make(
            get: fn () => str_pad((string) $this->id, 4, '0', STR_PAD_LEFT),
        );
    }
}
