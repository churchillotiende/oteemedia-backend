<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

interface RequisitionContract
{
    public function items(): HasMany;

    public function supplier(): BelongsTo;
}
