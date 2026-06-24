<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RequireMpin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::user() && ! Auth::user()->mpin_hash) {
            return redirect()->route('auth.create-mpin');
        }
        return $next($request);
    }
}
