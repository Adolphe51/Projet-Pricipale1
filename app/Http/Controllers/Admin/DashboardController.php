<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Services\SecurityService;
use App\Models\Attack;
use App\Models\Stage;
use App\Models\Etudiant;
use App\Models\SecurityEvent;
use App\Models\Scan;
use App\Models\BlockedIp;
use App\Models\HoneypotSession;

class DashboardController extends Controller
{
    public function __construct(private SecurityService $security) {}

    public function index() {
        $stats = $this->security->getStats();
        $stats['stages_total']    = Stage::count();
        $stats['stages_pending']  = Stage::where('statut','en_attente')->with('etudiant')->latest()->limit(5)->get();
        $stats['etudiants_total'] = Etudiant::count();
        $stats['recent_attacks']  = Attack::latest()->limit(8)->get();
        return view('admin.dashboard', compact('stats'));
    }

    public function apiStats() {
        return response()->json([
            'attacks_today'    => Attack::whereDate('created_at',today())->count(),
            'blocked_ips'      => BlockedIp::count(),
            'active_honeypots' => HoneypotSession::where('is_active',true)->count(),
            'recent_events'    => SecurityEvent::latest()->limit(5)->get()->map(fn($e) => [
                'id'       => $e->id,
                'type'     => $e->type,
                'action'   => $e->action,
                'severity' => $e->severity,
                'time'     => $e->created_at->diffForHumans(),
            ]),
        ]);
    }
}
