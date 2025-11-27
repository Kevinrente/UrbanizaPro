<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // En una aplicación simple de un solo usuario, Auth::id() === 1 es suficiente.
        // Si no, usar Auth::user()->is_admin
        if (!Auth::check() || Auth::id() !== 1) { 
            abort(403, 'Acceso no autorizado. Solo el Administrador principal.');
        }

        return $next($request);
    }
}