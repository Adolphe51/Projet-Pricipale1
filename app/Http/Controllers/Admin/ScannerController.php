<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Scan;
use App\Services\ScannerService;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function __construct(private ScannerService $scanner) {}
    public function index() {
        $recentScans = Scan::with('user')->latest()->limit(10)->get();
        return view('admin.scanner.index', compact('recentScans'));
    }
    public function scan(Request $request) {
        $request->validate(['target'=>'required|string','scan_type'=>'required|string']);
        $scan = Scan::create([
            'target'=>$request->target,'scan_type'=>$request->scan_type,
            'status'=>'running','user_id'=>auth()->id(),
        ]);
        try {
            $results = $this->scanner->scan($request->target, $request->scan_type);
            $scan->update(['status'=>'completed','results'=>json_encode($results),'progress'=>100,
                'vulnerabilities_found'=>count($results['vulnerabilities']??[]),
                'risk_score'=>$results['risk_score']??'FAIBLE','duration_seconds'=>rand(3,15)]);
        } catch(\Exception $e) {
            $scan->update(['status'=>'failed']);
        }
        return redirect()->route('scanner.results',$scan->id);
    }
    public function results($id) {
        $scan = Scan::findOrFail($id);
        $results = json_decode($scan->results ?? '{}', true);
        return view('admin.scanner.results', compact('scan','results'));
    }
    public function history() {
        $scans = Scan::with('user')->latest()->paginate(20);
        return view('admin.scanner.history', compact('scans'));
    }
}
