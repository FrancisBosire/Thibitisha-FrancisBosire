<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TwoNames implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (str_word_count($value) != 2 || !preg_match('/^[a-zA-Z]+\s[a-zA-Z]+$/u', $value)) {
    $fail('The :attribute must consist of exactly two names.');


    }
}
}