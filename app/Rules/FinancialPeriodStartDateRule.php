<?php

namespace App\Rules;

use App\Models\FinancialPeriod;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class FinancialPeriodStartDateRule implements ValidationRule
{
    // /**
    //  * Run the validation rule.
    //  *
    //  * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
    //  */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        //
    }

    // TODO::Validate start date

    // public function passes($attribute, $value)
    // {
    //     // Check if the start date falls within the start and end dates of any existing financial period
    //     return !FinancialPeriod::where('start_date', '<=', $value)
    //         ->where('end_date', '>=', $value)
    //         ->exists();
    // }

    // public function message()
    // {
    //     return 'The start date falls within the start and end dates of an existing financial period.';
    // }
}
