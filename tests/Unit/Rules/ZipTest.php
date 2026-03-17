<?php

use Actengage\Sanitize\Rules\Zip;
use Illuminate\Support\Facades\Validator;

it('validates zip codes', function (): void {
    $rules = ['zip' => [new Zip]];

    expect(Validator::make(['zip' => '00000'], $rules)->passes())->toBeFalse()
        ->and(Validator::make(['zip' => '22801-0000'], $rules)->passes())->toBeFalse()
        ->and(Validator::make(['zip' => '00000'], $rules)->errors()->get('zip'))->toBe([
            'Please enter a valid zip code.',
        ]);
});
