<?php

use Actengage\Sanitize\Http\Middleware\SanitizeInputs;
use Illuminate\Http\Request;

it('sanitizes inputs using middleware', function (): void {
    $request = request()->merge([
        'email' => ' TEST @test.com ',
        'phone' => '1-800-567-1234',
        'zip' => ' 80863 ',
        'name' => 'Foo Bar',
    ]);

    $middleware = new SanitizeInputs;

    $middleware->handle($request, function (Request $request) {
        expect($request->email)->toBe('test@test.com')
            ->and($request->phone)->toBe('8005671234')
            ->and($request->zip)->toBe('80863')
            ->and($request->name)->toBe('Foo Bar');

        return response()->make();
    });
});
