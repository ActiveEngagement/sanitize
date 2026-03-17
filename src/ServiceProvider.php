<?php

namespace Actengage\Sanitize;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->app->bind('sanitize', fn (): Sanitize => new Sanitize);
    }
}
