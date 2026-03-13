<?php
namespace App\Http\Controllers\Etudiant;
use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Entreprise;
use App\Models\Stage;
use Illuminate\Http\Request;

class EtudiantDashboardController extends Controller
{
    private function getEtudiant() {
        return Etudiant::where('user_id', auth()->id())->first();
    }

    public function index() {
        $etudiant = $this->getEtudiant();
        $stages   = $etudiant ? Stage::where('etudiant_id', $etudiant->id)->with('entreprise')->latest()->get() : collect();
        return view('etudiant.dashboard', compact('etudiant', 'stages'));
    }

    public function stages() {
        $etudiant = $this->getEtudiant();
        $stages   = $etudiant ? Stage::where('etudiant_id', $etudiant->id)->with('entreprise')->latest()->paginate(10) : collect();
        return view('etudiant.stages', compact('etudiant', 'stages'));
    }

    public function createStage() {
        $etudiant   = $this->getEtudiant();
        $entreprises = Entreprise::orderBy('nom')->get();
        return view('etudiant.stage-create', compact('etudiant', 'entreprises'));
    }

    public function storeStage(Request $request) {
        $etudiant = $this->getEtudiant();
        if (!$etudiant) return redirect()->route('etudiant.profil')->with('error', 'Complétez votre profil d\'abord.');

        $request->validate([
            'titre'       => 'required|string|max:255',
            'entreprise_id' => 'nullable|exists:entreprises,id',
            'date_debut'  => 'required|date',
            'date_fin'    => 'required|date|after:date_debut',
            'type'        => 'required|in:observation,application,fin_etudes,professionnel',
            'objectifs'   => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Stage::create([
            'reference'    => 'STG-' . strtoupper(substr(uniqid(), -6)),
            'titre'        => $request->titre,
            'description'  => $request->description,
            'etudiant_id'  => $etudiant->id,
            'entreprise_id'=> $request->entreprise_id,
            'date_debut'   => $request->date_debut,
            'date_fin'     => $request->date_fin,
            'type'         => $request->type,
            'objectifs'    => $request->objectifs,
            'statut'       => 'en_attente',
        ]);

        return redirect()->route('etudiant.stages')->with('success', 'Demande de stage soumise avec succès !');
    }

    public function showStage($id) {
        $etudiant = $this->getEtudiant();
        $stage    = Stage::where('etudiant_id', $etudiant->id)->with('entreprise')->findOrFail($id);
        return view('etudiant.stage-show', compact('stage', 'etudiant'));
    }

    public function profil() {
        $etudiant = $this->getEtudiant();
        return view('etudiant.profil', compact('etudiant'));
    }

    public function updateProfil(Request $request) {
        $etudiant = $this->getEtudiant();
        $request->validate([
            'nom'        => 'required|string|max:100',
            'prenom'     => 'required|string|max:100',
            'telephone'  => 'nullable|string|max:20',
            'universite' => 'required|string|max:200',
            'filiere'    => 'required|string|max:200',
            'niveau'     => 'required|string|max:50',
            'adresse'    => 'nullable|string|max:255',
        ]);
        if ($etudiant) {
            $etudiant->update($request->only('nom','prenom','telephone','universite','filiere','niveau','adresse'));
        }
        auth()->user()->update(['name' => $request->prenom . ' ' . $request->nom]);
        return back()->with('success', 'Profil mis à jour !');
    }
}
