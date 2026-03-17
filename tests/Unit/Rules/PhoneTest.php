<?php

use Actengage\Sanitize\Rules\Phone;
use Illuminate\Support\Facades\Validator;

it('validates phone numbers', function (): void {
    $rules = ['phone' => [new Phone]];

    expect(Validator::make(['phone' => '8009991234'], $rules)->passes())->toBeTrue()
        ->and(Validator::make(['phone' => '800-999-1234'], $rules)->passes())->toBeTrue()
        ->and(Validator::make(['phone' => '1-800-999-1234'], $rules)->passes())->toBeTrue()
        ->and(Validator::make(['phone' => '0-800-999-1234'], $rules)->passes())->toBeTrue()
        ->and(Validator::make(['phone' => '567123'], $rules)->passes())->toBeFalse()
        ->and(Validator::make(['phone' => '5551212'], $rules)->passes())->toBeFalse()
        ->and(Validator::make(['phone' => '8005551212'], $rules)->passes())->toBeFalse()
        ->and(Validator::make(['phone' => '(123) 123-1234'], $rules)->passes())->toBeFalse()
        ->and(Validator::make(['phone' => '1234'], $rules)->errors()->get('phone'))->toBe([
            'Please enter a valid phone number.',
        ]);
});
