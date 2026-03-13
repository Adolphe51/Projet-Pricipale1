<?php
namespace App\Http\Controllers;

use App\Models\HoneypotSession;
use App\Models\Attack;
use App\Services\SecurityService;
use Illuminate\Http\Request;

class HoneypotTrapController extends Controller
{
    public function __construct(private SecurityService $security) {}

    public function trap(Request $request)
    {
        $ip      = $request->ip();
        $token   = bin2hex(random_bytes(16));
        $url     = $request->getRequestUri();

        // Créer session honeypot
        try {
            $session = HoneypotSession::create([
                'session_token' => $token,
                'ip_address'    => $ip,
                'country'       => null,
                'city'          => null,
                'actions'       => json_encode([['time' => now()->toIso8601String(), 'url' => $url]]),
                'is_active'     => true,
            ]);

            // Logger comme attaque
            $this->security->logAttack(
                $ip, 'honeypot_probe', 'medium',
                $url, $request->method(),
                "Sonde honeypot: {$url}",
                $request
            );

            // Géolocaliser en background
            $geo = $this->security->geolocate($ip);
            $session->update(['country' => $geo['country'], 'city' => $geo['city']]);

        } catch (\Exception $e) {}

        return view('honeypot.fake_admin', compact('token'));
    }
}
