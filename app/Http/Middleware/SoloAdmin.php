<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // Si no está logueado O su rol no es administrador, para afuera
        if (!auth()->check() || auth()->user()->rol !== 'administrador') {
            return redirect('/dashboard')->with('error', 'No tienes permisos de administrador.');
        }

        return $next($request);
    }
}
