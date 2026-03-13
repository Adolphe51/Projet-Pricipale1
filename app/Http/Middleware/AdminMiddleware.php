<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) return redirect()->route('login');
        if (!auth()->user()->isAdmin()) {
            // Étudiant redirigé vers son espace
            return redirect()->route('etudiant.dashboard');
        }
        return $next($request);
    }
}
