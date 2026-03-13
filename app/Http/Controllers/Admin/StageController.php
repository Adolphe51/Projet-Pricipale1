<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Stage;
use App\Models\Etudiant;
use App\Models\Entreprise;
use App\Models\Tuteur;
use Illuminate\Http\Request;

class StageController extends Controller
{
    public function index() {
        $stages = Stage::with(['etudiant','entreprise'])->latest()->paginate(20);
        $stats  = [
            'total'     => Stage::count(),
            'en_attente'=> Stage::where('statut','en_attente')->count(),
            'en_cours'  => Stage::where('statut','en_cours')->count(),
            'termines'  => Stage::where('statut','termine')->count(),
        ];
        return view('admin.stages.index', compact('stages','stats'));
    }

    public function create() {
        $etudiants   = Etudiant::orderBy('nom')->get();
        $entreprises = Entreprise::orderBy('nom')->get();
        $tuteurs     = Tuteur::orderBy('nom')->get();
        return view('admin.stages.create', compact('etudiants','entreprises','tuteurs'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'titre'=>'required','etudiant_id'=>'required|exists:etudiants,id',
            'entreprise_id'=>'nullable|exists:entreprises,id',
            'date_debut'=>'required|date','date_fin'=>'required|date|after:date_debut',
            'type'=>'required','objectifs'=>'nullable','description'=>'nullable',
        ]);
        $data['reference'] = 'STG-'.strtoupper(substr(uniqid(),0,6));
        $data['statut']    = 'en_attente';
        Stage::create($data);
        return redirect()->route('stages.index')->with('success','Stage créé');
    }

    public function show($id) {
        $stage = Stage::with(['etudiant','entreprise','tuteurAcademique','tuteurProfessionnel'])->findOrFail($id);
        return view('admin.stages.show', compact('stage'));
    }

    public function edit($id) {
        $stage       = Stage::findOrFail($id);
        $etudiants   = Etudiant::orderBy('nom')->get();
        $entreprises = Entreprise::orderBy('nom')->get();
        return view('admin.stages.edit', compact('stage','etudiants','entreprises'));
    }

    public function update(Request $request, $id) {
        $stage = Stage::findOrFail($id);
        $stage->update($request->only(['titre','statut','date_debut','date_fin','type','objectifs','evaluation','note','commentaires']));
        return redirect()->route('stages.show',$id)->with('success','Stage mis à jour');
    }

    public function destroy($id) {
        Stage::findOrFail($id)->delete();
        return redirect()->route('stages.index')->with('success','Stage supprimé');
    }

    public function valider($id) {
        Stage::findOrFail($id)->update(['statut'=>'valide','valide_par'=>auth()->id(),'valide_at'=>now()]);
        return back()->with('success','Stage validé !');
    }

    public function convention($id) {
        $stage = Stage::with(['etudiant','entreprise','tuteurAcademique','tuteurProfessionnel'])->findOrFail($id);
        return view('admin.stages.convention', compact('stage'));
    }
}
