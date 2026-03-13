<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function show() {
        if (Auth::check()) return redirect()->route(Auth::user()->isAdmin() ? 'dashboard' : 'etudiant.dashboard');
        return view('auth.register');
    }

    public function store(Request $request) {
        $request->validate([
            'nom'        => 'required|string|max:100',
            'prenom'     => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8|confirmed',
            'universite' => 'required|string|max:200',
            'filiere'    => 'required|string|max:200',
            'niveau'     => 'required|string|max:50',
            'telephone'  => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $request->prenom . ' ' . $request->nom,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'etudiant',
        ]);

        $etudiant = Etudiant::create([
            'user_id'    => $user->id,
            'nom'        => $request->nom,
            'prenom'     => $request->prenom,
            'email'      => $request->email,
            'telephone'  => $request->telephone,
            'universite' => $request->universite,
            'filiere'    => $request->filiere,
            'niveau'     => $request->niveau,
            'matricule'  => 'ETU-' . strtoupper(substr(uniqid(), -6)),
        ]);

        Auth::login($user);
        return redirect()->route('etudiant.dashboard')->with('success', 'Bienvenue ' . $request->prenom . ' !');
    }
}
