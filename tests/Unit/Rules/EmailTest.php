<?php

use Actengage\Sanitize\Rules\Email;
use Illuminate\Support\Facades\Validator;

it('validates email addresses', function (): void {
    $rules = ['email' => [new Email]];

    expect(Validator::make(['email' => 'test@test.com'], $rules)->passes())->toBeTrue()
        ->and(Validator::make(['email' => 'test.test@gmail.com'], $rules)->passes())->toBeTrue()
        ->and(Validator::make(['email' => 'test@gmail'], $rules)->errors()->get('email'))->toBe([
            'Please enter a valid email address.',
        ]);
});
