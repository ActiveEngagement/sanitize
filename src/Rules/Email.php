<?php

namespace Actengage\Sanitize\Rules;

use Actengage\Sanitize\Facades\Sanitize;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Email implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $sanitized = Sanitize::email(is_string($value) ? $value : null);

        if (! $sanitized) {
            $fail('Please enter a valid email address.');
        }
    }
}
