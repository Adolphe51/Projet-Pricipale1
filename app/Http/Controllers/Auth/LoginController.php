<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin() {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isAdmin() ? 'dashboard' : 'etudiant.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $user = auth()->user();
            $user->update(['last_login_at' => now(), 'last_login_ip' => $request->ip()]);
            try {
                app(\App\Services\SecurityService::class)->logSecurityEvent('auth', "Connexion réussie: {$user->email}", $request->ip(), 'info');
            } catch (\Exception $e) {}
            return redirect()->route($user->isAdmin() ? 'dashboard' : 'etudiant.dashboard');
        }
        try {
            app(\App\Services\SecurityService::class)->logSecurityEvent('defense', "Tentative connexion échouée: {$request->email}", $request->ip(), 'medium');
        } catch (\Exception $e) {}
        return back()->withErrors(['email' => 'Identifiants incorrects'])->withInput();
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }
}
