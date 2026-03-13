<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attack;
use App\Models\BlockedIp;
use App\Models\HoneypotSession;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CyberDefenseController extends Controller
{
    protected SecurityService $security;

    public function __construct(SecurityService $security)
    {
        $this->security = $security;
    }

    public function index()
    {
        $stats = [
            'total_attacks'   => Attack::count(),
            'attacks_today'   => Attack::whereDate('created_at', today())->count(),
            'blocked_ips'     => BlockedIp::count(),
            'critical_today'  => Attack::where('severity','critical')->whereDate('created_at', today())->count(),
            'honeypot_active' => HoneypotSession::where('is_active', true)->count(),
            'defense_level'   => Cache::get('defense_level', 'NORMAL'),
            'alarm_active'    => Cache::get('alarm_active', false),
            'alarm_volume'    => Cache::get('alarm_volume', 80),
        ];

        $recentAttacks = Attack::latest()->limit(20)->get();
        $mapData       = $this->getMapData();

        return view('admin.cyber-defense', compact('stats', 'recentAttacks', 'mapData'));
    }

    public function simulateAttack(Request $request)
    {
        $request->validate([
            'type'     => 'required|string',
            'severity' => 'required|string',
        ]);

        $types = [
            'sql_injection' => ["payload"=>"' OR 1=1 --", 'icon'=>"🗄️"],
            'xss'           => ["payload"=>"<script>alert('xss')</script>", 'icon'=>"⚡"],
            'ddos'          => ["payload"=>"Botnet traffic 50k req/s", 'icon'=>"💥"],
        ];

        $typeData = $types[$request->type] ?? ['payload'=>"Attaque simulée", 'icon'=>"⚠️"];

        $location = [
            'country' => 'France',
            'city'    => 'Paris',
            'lat'     => 48.8566,
            'lng'     => 2.3522,
        ];

        $attack = Attack::create([
            'ip_address'     => rand(1,254).'.'.rand(1,254).'.'.rand(1,254).'.'.rand(1,254),
            'type'           => $request->type,
            'severity'       => $request->severity,
            'payload'        => $typeData['payload'],
            'url'            => '/api/v1/'.Str::random(5),
            'method'         => 'POST',
            'country'        => $location['country'],
            'city'           => $location['city'],
            'latitude'       => $location['lat'],
            'longitude'      => $location['lng'],
            'isp'            => 'Fictif ISP',
            'user_agent'     => 'Mozilla/5.0 (Simulation)',
            'status'         => 'detected',
            'defense_action' => $this->getDefenseAction($request->type),
        ]);

        if ($request->severity === 'critical') {
            Cache::put('alarm_active', true, 3600);
        }

        return response()->json([
            'success' => true,
            'attack'  => $attack,
            'message' => "Attaque simulée avec succès",
        ]);
    }

    public function defend(Request $request)
    {
        $request->validate(['attack_id'=>'required|integer', 'action'=>'required|string']);

        $attack = Attack::find($request->attack_id);
        if (!$attack) return response()->json(['success'=>false,'message'=>'Attaque introuvable']);

        $message = match($request->action) {
            'block_ip' => "IP {$attack->ip_address} bloquée",
            'honeypot' => "Honeypot activé pour {$attack->ip_address}",
            default    => "Action exécutée"
        };

        if ($request->action === 'block_ip') {
            BlockedIp::updateOrCreate(
                ['ip_address'=>$attack->ip_address],
                ['blocked_until'=>now()->addDays(30)]
            );
        }

        $attack->update(['status'=>'blocked','defense_action'=>$message]);

        $this->security->logSecurityEvent('defense',$message,$attack->ip_address,'info',['attack_id'=>$attack->id]);

        return response()->json(['success'=>true,'message'=>$message]);
    }

    private function getDefenseAction(string $type): string
    {
        return match($type) {
            'sql_injection' => 'Requête SQL bloquée',
            'xss'           => 'XSS neutralisé',
            'ddos'          => 'DDoS absorbé',
            default         => 'Attaque bloquée',
        };
    }

    private function getMapData(): array
    {
        return Attack::latest()->limit(50)->get()->map(fn($a)=>[
            'ip'=>$a->ip_address,
            'lat'=>(float)$a->latitude,
            'lng'=>(float)$a->longitude,
            'type'=>$a->type,
            'severity'=>$a->severity,
        ])->toArray();
    }
}