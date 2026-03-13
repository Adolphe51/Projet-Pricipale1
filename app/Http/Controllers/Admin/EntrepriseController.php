<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Entreprise;
use Illuminate\Http\Request;

class EntrepriseController extends Controller
{
    public function index() {
        $entreprises = Entreprise::withCount('stages')->latest()->paginate(20);
        return view('admin.entreprises.index', compact('entreprises'));
    }
    public function create() { return view('admin.entreprises.create'); }
    public function store(Request $request) {
        $request->validate(['nom'=>'required','secteur'=>'required','adresse'=>'required','ville'=>'required']);
        Entreprise::create($request->only(['nom','secteur','email','telephone','adresse','ville','pays','site_web','contact_nom','contact_poste','is_partenaire']));
        return redirect()->route('entreprises.index')->with('success','Entreprise ajoutée');
    }
    public function show($id) {
        $entreprise = Entreprise::with('stages.etudiant')->findOrFail($id);
        return view('admin.entreprises.show', compact('entreprise'));
    }
    public function edit($id) {
        $entreprise = Entreprise::findOrFail($id);
        return view('admin.entreprises.edit', compact('entreprise'));
    }
    public function update(Request $request, $id) {
        Entreprise::findOrFail($id)->update($request->only(['nom','secteur','email','telephone','adresse','ville','pays','site_web','contact_nom','contact_poste']));
        return back()->with('success','Mis à jour');
    }
}
