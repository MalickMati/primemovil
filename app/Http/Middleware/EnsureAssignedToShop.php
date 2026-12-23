<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAssignedToShop
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isSuperOrAuditor()) {
            if ($user->company_id === null || ! $user->company || ! $user->company->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $message = $user->company_id === null
                    ? 'Tu usuario no está asignado a ninguna tienda. Contacta con un administrador.'
                    : 'La tienda asignada a tu usuario está desactivada o eliminada. Contacta con el Auditor.';

                return redirect()->route('login')->withErrors(['email' => $message]);
            }
        }

        return $next($request);
    }
}
