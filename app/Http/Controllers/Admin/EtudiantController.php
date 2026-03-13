<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index() {
        $etudiants = Etudiant::withCount('stages')->latest()->paginate(20);
        return view('admin.etudiants.index', compact('etudiants'));
    }
    public function create() { return view('admin.etudiants.create'); }
    public function store(Request $request) {
        $d = $request->validate(['nom'=>'required','prenom'=>'required','email'=>'required|email|unique:etudiants,email','filiere'=>'required','niveau'=>'required','universite'=>'required']);
        $d['matricule'] = 'ETU-'.strtoupper(substr(uniqid(),0,6));
        Etudiant::create($d);
        return redirect()->route('etudiants.index')->with('success','Étudiant ajouté');
    }
    public function show($id) {
        $etudiant = Etudiant::with('stages.entreprise')->findOrFail($id);
        return view('admin.etudiants.show', compact('etudiant'));
    }
    public function edit($id) {
        $etudiant = Etudiant::findOrFail($id);
        return view('admin.etudiants.edit', compact('etudiant'));
    }
    public function update(Request $request, $id) {
        Etudiant::findOrFail($id)->update($request->only(['nom','prenom','telephone','filiere','niveau','universite','adresse']));
        return back()->with('success','Mis à jour');
    }
    public function destroy($id) {
        Etudiant::findOrFail($id)->delete();
        return redirect()->route('etudiants.index')->with('success','Supprimé');
    }
}
