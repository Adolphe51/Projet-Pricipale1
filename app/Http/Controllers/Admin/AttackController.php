<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Attack;
use App\Models\BlockedIp;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttackController extends Controller
{
    public function __construct(private SecurityService $security) {}

    public function index() {
        $attacks = Attack::latest()->paginate(25);
        $stats = [
            'total'    => Attack::count(),
            'critical' => Attack::where('severity','critical')->count(),
            'today'    => Attack::whereDate('created_at',today())->count(),
            'blocked'  => Attack::where('status','blocked')->count(),
        ];
        return view('admin.attacks.index', compact('attacks','stats'));
    }

    public function show($id) {
        $attack = Attack::findOrFail($id);
        return view('admin.attacks.show', compact('attack'));
    }

    public function destroy($id) {
        Attack::findOrFail($id)->delete();
        return back()->with('success','Attaque supprimée');
    }

    public function clearAll() {
        Attack::truncate();
        return back()->with('success','Historique effacé');
    }

    public function blockFromAttack(Request $request, $id) {
        $attack = Attack::findOrFail($id);
        BlockedIp::updateOrCreate(
            ['ip_address' => $attack->ip_address],
            ['reason' => 'Bloqué depuis attaque #'.$id, 'attack_count' => \DB::raw('attack_count + 1'), 'blocked_until' => now()->addDays(7)]
        );
        $this->security->logSecurityEvent('block', "IP {$attack->ip_address} bloquée manuellement", $attack->ip_address, 'high');
        return back()->with('success', "IP {$attack->ip_address} bloquée pendant 7 jours");
    }

    public function liveAttacks()
    {
        // Retourne les 10 dernières attaques pour le dashboard
        $attacks = Attack::latest()->take(10)->get()->map(function($attack){
            return [
                'ip' => $attack->ip_address,
                'type' => $attack->type,
                'severity' => $attack->severity,
                'country' => $attack->country,
                'time' => $attack->created_at->format('H:i:s'),
                'icon' => match($attack->type){
                    'sql_injection'=>'🛡️',
                    'xss'=>'⚠️',
                    'brute_force'=>'🔒',
                    'path_traversal'=>'📂',
                    'command_injection'=>'💣',
                    'lfi_rfi'=>'📝',
                    'honeypot_probe'=>'🍯',
                    default=>'❗'
                }
            ];
        });
        return response()->json($attacks);
    }

    public function apiLive() {
        return response()->json(
            Attack::latest()->limit(10)->get()->map(fn($a) => [
                'id'      => $a->id,
                'ip'      => $a->ip_address,
                'type'    => $a->type,
                'icon'    => $a->type_icon,
                'severity'=> $a->severity,
                'color'   => $a->severity_color,
                'country' => $a->country,
                'time'    => $a->created_at->diffForHumans(),
                'defense' => $a->defense_action,
            ])
        );
    }
}
