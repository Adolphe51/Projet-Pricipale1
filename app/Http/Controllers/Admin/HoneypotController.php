<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\HoneypotSession;
use App\Models\Attack;

class HoneypotController extends Controller
{
    public function index() {
        $stats = [
            'total'          => HoneypotSession::count(),
            'active'         => HoneypotSession::where('is_active', true)->count(),
            'trapped_attacks'=> Attack::where('honeypot_triggered', true)->count(),
        ];
        $sessions = HoneypotSession::latest()->paginate(20);
        return view('admin.honeypot.index', compact('stats', 'sessions'));
    }

    public function sessions() {
        $sessions = HoneypotSession::latest()->paginate(20);
        return view('admin.honeypot.sessions', compact('sessions'));
    }
}
