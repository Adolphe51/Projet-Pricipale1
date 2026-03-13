<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\SecurityService;

class SecurityMiddleware
{
    public function __construct(private SecurityService $security) {}

    public function handle(Request $request, Closure $next): Response
    {
        try {
            $ip = $request->ip();
            if ($this->security->isBlocked($ip)) {
                return response()->view('security.blocked', ['ip' => $ip], 403);
            }
            if ($request->is('dashboard*') || $request->is('login*') || $request->is('up') || $request->is('etudiant*')) {
                return $next($request);
            }
            $attack = $this->security->analyzeRequest($request);
            if ($attack && !isset($attack['blocked'])) {
                return redirect()->route('honeypot.admin');
            }
        } catch (\Exception $e) {
            \Log::warning('SecurityMiddleware: ' . $e->getMessage());
        }
        return $next($request);
    }
}
