<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ManualJournalRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        foreach ($value as $val) {
            // Check if debit has a value and credit is zero
            if ($value['debit'] != 0 && $value['credit'] != 0) {
                $fail('Only debit or credit can be filled per account.');
            }
        }
    }
}
