<?php

namespace Actengage\Sanitize\Rules;

use Actengage\Sanitize\Facades\Sanitize;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Phone implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Sanitize::phone(is_string($value) ? $value : null)) {
            $fail('Please enter a valid phone number.');
        }
    }
}
