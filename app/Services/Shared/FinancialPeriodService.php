<?php

namespace App\Services\Shared;

use App\Models\FinancialPeriod;

class FinancialPeriodService
{
    public function isDateInOpenPeriod($date)
    {
        $openPeriod = FinancialPeriod::where('status', 'open')->first();

        if ($openPeriod && $openPeriod->start <= $date && $date <= $openPeriod->end) {
            return true;
        }

        return false;
    }
}
