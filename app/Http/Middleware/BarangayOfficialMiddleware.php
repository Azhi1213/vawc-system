<?php
// File: app/Http/Middleware/BarangayOfficialMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BarangayOfficialMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isBarangayOfficial()) {
            return redirect()->route('login')->with('error', 'Unauthorized access. Barangay Official access only.');
        }

        return $next($request);
    }
}