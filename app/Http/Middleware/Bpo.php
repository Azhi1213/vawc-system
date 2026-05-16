<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Bpo
{
    public function handle(Request $request, Closure $next): Response
    {
        // Example check: ensure user has "bpo" role
        if (auth()->check() && auth()->user()->role === 'bpo') {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
