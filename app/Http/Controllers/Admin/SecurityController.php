<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\SecurityEvent;
use App\Models\BlockedIp;
use App\Services\SecurityService;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    public function __construct(private SecurityService $security) {}
    public function index() {
        $events  = SecurityEvent::latest()->paginate(30);
        $blocked = BlockedIp::orderByDesc('attack_count')->get();
        return view('admin.security.index', compact('events','blocked'));
    }
    public function live() { return view('security.live'); }
    public function apiEvents() {
        return response()->json(SecurityEvent::latest()->limit(20)->get()->map(fn($e) => [
            'id'=>$e->id,'type'=>$e->type,'action'=>$e->action,'ip'=>$e->source_ip,
            'severity'=>$e->severity,'time'=>$e->created_at->format('H:i:s'),'description'=>$e->description,
        ]));
    }
    public function apiDefenseActions() {
        return response()->json(SecurityEvent::latest()->limit(15)->get()->map(fn($e) => [
            'type'=>$e->type,'action'=>$e->action,'severity'=>$e->severity,'time'=>$e->created_at->format('H:i:s'),'ip'=>$e->source_ip,
        ]));
    }
    public function blockIp(Request $request) {
        $request->validate(['ip'=>'required','reason'=>'required']);
        BlockedIp::updateOrCreate(
            ['ip_address'=>$request->ip],
            ['reason'=>$request->reason,'attack_count'=>\DB::raw('attack_count + 1'),'is_permanent'=>$request->boolean('permanent'),'blocked_until'=>$request->boolean('permanent')?null:now()->addDays(7)]
        );
        $this->security->logSecurityEvent('block',"IP {$request->ip} bloquée manuellement",$request->ip,'high');
        return back()->with('success',"IP {$request->ip} bloquée avec succès");
    }
    public function unblockIp(Request $request) {
        BlockedIp::where('ip_address',$request->ip)->delete();
        return back()->with('success',"IP {$request->ip} débloquée");
    }
    public function blockedIps() {
        $blocked = BlockedIp::orderByDesc('attack_count')->paginate(20);
        return view('admin.security.blocked', compact('blocked'));
    }
    Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/security/live', [SecurityController::class, 'live'])->name('security.live');
});
}
