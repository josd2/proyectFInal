<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEstado
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    // Verificamos si el usuario está logueado
    if (auth()->check()) {
        // Si el estado NO es 'activo', cerramos sesión y redirigimos
        if (auth()->user()->estado !== 'activo') {
            auth()->logout();
            
            return redirect()->route('login')
                ->with('error', 'Tu cuenta ha sido dada de baja. Contacta al administrador.');
        }
    }

    return $next($request);
}
}
