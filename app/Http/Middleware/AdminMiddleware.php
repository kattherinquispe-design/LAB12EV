<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Debe iniciar sesión para acceder al sistema.');
        }

        if (auth()->user()->rol !== 'admin') {
            abort(403, 'Acceso denegado');
        }

        return $next($request);
    }
}