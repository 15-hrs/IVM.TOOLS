<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActivated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_active) {
            return redirect()->route('activation.show')
                ->with('notice', 'Activate your account to read the private journal.');
        }

        return $next($request);
    }
}
