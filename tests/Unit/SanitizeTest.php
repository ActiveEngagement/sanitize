<?php

use Actengage\Sanitize\Facades\Sanitize;
use Tests\User;

it('sanitizes request inputs', function (): void {
    $request = Sanitize::request(request()->merge([
        'name' => 'Foo Bar',
        'email' => ' TEST @test.com ',
        'phone' => '1-800-567-1234',
        'zip' => ' 80863 ',
    ]));

    expect($request->name)->toBe('Foo Bar')
        ->and($request->email)->toBe('test@test.com')
        ->and($request->phone)->toBe('8005671234')
        ->and($request->zip)->toBe('80863');
});

it('sanitizes email', function (): void {
    expect(Sanitize::email(' TEST @test.com '))->toBe('test@test.com')
        ->and(Sanitize::email('test.test@gmail.com'))->toBe('testtest@gmail.com')
        ->and(Sanitize::email('test'))->toBeNull()
        ->and(Sanitize::email(' '))->toBeNull()
        ->and(Sanitize::email(null))->toBeNull();
});

it('sanitizes phone', function (): void {
    expect(Sanitize::phone('(888) 123-1234'))->toBe('8881231234')
        ->and(Sanitize::phone('0-800-567-1234'))->toBe('8005671234')
        ->and(Sanitize::phone('1-800-567-1234 x1234'))->toBe('8005671234')
        ->and(Sanitize::phone('567123'))->toBeNull()
        ->and(Sanitize::phone('8005551212'))->toBeNull()
        ->and(Sanitize::phone('800-555-1212'))->toBeNull()
        ->and(Sanitize::phone(null))->toBeNull();
});

it('sanitizes zip', function (): void {
    expect(Sanitize::zip('2801'))->toBe('02801')
        ->and(Sanitize::zip('22801'))->toBe('22801')
        ->and(Sanitize::zip('228011234'))->toBe('22801-1234')
        ->and(Sanitize::zip('22801-1234'))->toBe('22801-1234')
        ->and(Sanitize::zip('00000'))->toBeNull()
        ->and(Sanitize::zip('228011'))->toBeNull()
        ->and(Sanitize::zip('22801-12345'))->toBeNull()
        ->and(Sanitize::zip('22801-0000'))->toBeNull();
});

it('sanitizes cast attributes', function (): void {
    $user = User::make([
        'name' => 'Foo Bar',
        'email' => ' TEST @test.com ',
        'phone' => '1-800-567-1234',
        'zip' => ' 80863 ',
    ]);

    expect($user->name)->toBe('Foo Bar')
        ->and($user->email)->toBe('test@test.com')
        ->and($user->phone)->toBe('8005671234')
        ->and($user->zip)->toBe('80863');
});

it('supports custom sanitizer macros', function (): void {
    Sanitize::macro('number', fn (?string $value) => is_numeric($value) ? $value : null);

    expect(Sanitize::number('123'))->toBe('123')
        ->and(Sanitize::number('test'))->toBeNull();
});
