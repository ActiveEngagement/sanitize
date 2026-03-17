<?php

namespace Actengage\Sanitize\Contracts;

interface Sanitizer
{
    /**
     * Define the sanitizer class.
     */
    public function __invoke(?string $value): ?string;
}
