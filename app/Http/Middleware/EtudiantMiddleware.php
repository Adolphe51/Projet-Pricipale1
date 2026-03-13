<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EtudiantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) return redirect()->route('login');
        // Admin ne peut pas accéder à l'espace étudiant
        if (auth()->user()->isAdmin()) return redirect()->route('dashboard');
        return $next($request);
    }
}
