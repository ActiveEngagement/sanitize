<?php

namespace Actengage\Sanitize\Http\Middleware;

use Actengage\Sanitize\Facades\Sanitize;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInputs
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next(Sanitize::request($request));
    }
}
