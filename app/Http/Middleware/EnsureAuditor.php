<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAuditor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAuditor()) {
            abort(403, 'Acceso restringido al Auditor del sistema.');
        }

        return $next($request);
    }
}
