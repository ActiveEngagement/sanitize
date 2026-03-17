<?php

namespace Actengage\Sanitize;

use Actengage\Sanitize\Sanitizers\Email;
use Actengage\Sanitize\Sanitizers\Phone;
use Actengage\Sanitize\Sanitizers\Zip;
use Illuminate\Http\Request;
use Illuminate\Support\Traits\Macroable;

class Sanitize
{
    use Macroable;

    public function request(Request $request): Request
    {
        /** @var array<string, mixed> $input */
        $input = $request->input();

        return $request->merge(
            collect($input)->mapWithKeys(
                fn (mixed $value, string $key): array => [
                    $key => match (true) {
                        method_exists($this, $key) => $this->$key(is_string($value) ? $value : null),
                        static::hasMacro($key) => $this->$key($value),
                        default => $value
                    },
                ]
            )->all()
        );
    }

    public function email(?string $value): ?string
    {
        return with($value, new Email);
    }

    public function phone(?string $value): ?string
    {
        return with($value, new Phone);
    }

    public function zip(?string $value): ?string
    {
        return with($value, new Zip);
    }
}
