<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            auth()->check() &&
            $request->routeIs('dashboard') &&
            auth()->user()->hasRole('Admin')
        ) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
