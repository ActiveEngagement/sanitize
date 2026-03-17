<?php

namespace Actengage\Sanitize\Sanitizers;

use Actengage\Sanitize\Contracts\Sanitizer;

class Email implements Sanitizer
{
    public function __invoke(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = $this->removeWhitespace($value);
        $value = $this->toLowerCase($value);
        $value = $this->removePeriodsFromGmail($value);

        return $this->checkSyntax($value);
    }

    protected function removeWhitespace(string $value): string
    {
        return (string) preg_replace('/\s/', '', $value);
    }

    protected function toLowerCase(string $value): string
    {
        return strtolower($value);
    }

    protected function removePeriodsFromGmail(string $value): string
    {
        return (string) preg_replace('/\.(?=.*?@gmail\.com)/', '', $value);
    }

    protected function checkSyntax(string $value): ?string
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) ? $value : null;
    }
}
