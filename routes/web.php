<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AttackController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\ScannerController;
use App\Http\Controllers\Admin\HoneypotController;
use App\Http\Controllers\Admin\StageController;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Admin\EntrepriseController;
use App\Http\Controllers\Admin\CyberDefenseController;

use App\Http\Controllers\Etudiant\EtudiantDashboardController;
use App\Http\Controllers\HoneypotTrapController;
use App\Http\Controllers\Controller;


/*
|--------------------------------------------------------------------------
| ACCUEIL
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION
|--------------------------------------------------------------------------
*/
Route::get('/login',    [LoginController::class, 'showLogin'])->name('login');
Route::post('/login',   [LoginController::class, 'login'])->name('login.post');
Route::post('/logout',  [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register',[RegisterController::class, 'store'])->name('register.post');

/*
|--------------------------------------------------------------------------
| HONEYPOT TRAPS
|--------------------------------------------------------------------------
*/
Route::get('/wp-admin',     [HoneypotTrapController::class, 'trap']);
Route::get('/wp-login.php', [HoneypotTrapController::class, 'trap']);
Route::get('/phpmyadmin',   [HoneypotTrapController::class, 'trap']);
Route::get('/.env',         [HoneypotTrapController::class, 'trap']);
Route::get('/shell.php',    [HoneypotTrapController::class, 'trap']);
Route::get('/config.php',   [HoneypotTrapController::class, 'trap']);
Route::get('/backup.zip',   [HoneypotTrapController::class, 'trap']);

/*
|--------------------------------------------------------------------------
| ESPACE ÉTUDIANT
|--------------------------------------------------------------------------
*/
Route::prefix('etudiant')
    ->middleware(['auth', 'etudiant'])
    ->group(function () {

        Route::get('/dashboard',       [EtudiantDashboardController::class, 'index'])->name('etudiant.dashboard');

        Route::get('/stages',          [EtudiantDashboardController::class, 'stages'])->name('etudiant.stages');
        Route::get('/stages/create',   [EtudiantDashboardController::class, 'createStage'])->name('etudiant.stage.create');
        Route::post('/stages',         [EtudiantDashboardController::class, 'storeStage'])->name('etudiant.stage.store');
        Route::get('/stages/{id}',     [EtudiantDashboardController::class, 'showStage'])->name('etudiant.stage.show');

        Route::get('/profil',          [EtudiantDashboardController::class, 'profil'])->name('etudiant.profil');
        Route::post('/profil',         [EtudiantDashboardController::class, 'updateProfil'])->name('etudiant.profil.update');

});

/*
|--------------------------------------------------------------------------
| ESPACE ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')
    ->middleware(['auth', 'admin'])
    ->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/stats', [DashboardController::class, 'apiStats'])->name('api.stats');

    /*
    |--------------------------------------------------------------------------
    | CYBER DEFENSE
    |--------------------------------------------------------------------------
    */
    Route::get('/cyber-defense', [CyberDefenseController::class, 'index'])->name('cyber.defense');

    Route::get('/api/cyber/status', [CyberDefenseController::class, 'status']);
    Route::get('/api/cyber/attacks/live', [CyberDefenseController::class, 'liveAttacks']);
    Route::get('/api/cyber/map', [CyberDefenseController::class, 'mapData']);
    Route::post('/api/cyber/simulate', [CyberDefenseController::class, 'simulateAttack']);
    Route::post('/api/cyber/defend', [CyberDefenseController::class, 'defend']);
    Route::post('/api/cyber/alarm/toggle', [CyberDefenseController::class, 'toggleAlarm']);
    Route::post('/api/cyber/alarm/volume', [CyberDefenseController::class, 'setVolume']);
    Route::post('/api/cyber/block/{id}', [CyberDefenseController::class, 'blockAttack']);
    Route::post('/api/cyber/countermeasure', [CyberDefenseController::class, 'countermeasure']);

    // ✅ Nouvelle route ajoutée pour dashboard.js
    Route::get('/api/defense', [CyberDefenseController::class, 'apiDefense'])->name('api.defense');

    /*
|--------------------------------------------------------------------------
| ATTAQUES
|--------------------------------------------------------------------------
*/
Route::get('/attacks', [AttackController::class, 'index'])->name('attacks.index');
Route::get('/attacks/{id}', [AttackController::class, 'show'])->name('attacks.show');
Route::delete('/attacks/{id}', [AttackController::class, 'destroy'])->name('attacks.destroy');
Route::post('/attacks/clear', [AttackController::class, 'clearAll'])->name('attacks.clear');

// ✅ Nouvelle route API live attacks
Route::get('/api/attacks/live', [AttackController::class, 'liveAttacks'])->name('api.attacks.live');
// Route API pour les attaques en direct
Route::get('/api/attacks/live', [AttackController::class, 'liveAttacks'])->name('api.attacks.live');

Route::middleware(['auth', 'admin'])->group(function () {
    // Page Sécurité Live
    Route::get('/security/live', [SecurityController::class, 'live'])
        ->name('security.live');
});

    /*
    |--------------------------------------------------------------------------
    | SECURITE
    |--------------------------------------------------------------------------
    */
    Route::get('/security', [SecurityController::class, 'index'])->name('security.index');
    Route::get('/security/live', [SecurityController::class, 'live']);
    Route::get('/api/security/events', [SecurityController::class, 'apiEvents']);
    Route::post('/security/block-ip', [SecurityController::class, 'blockIp']);
    Route::post('/security/unblock-ip', [SecurityController::class, 'unblockIp']);

    /*
    |--------------------------------------------------------------------------
    | SCANNER
    |--------------------------------------------------------------------------
    */
    Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
    Route::post('/scanner/scan', [ScannerController::class, 'scan'])->name('scanner.scan');
    Route::get('/scanner/results/{id}', [ScannerController::class, 'results'])->name('scanner.results');

    /*
    |--------------------------------------------------------------------------
    | HONEYPOT
    |--------------------------------------------------------------------------
    */
    Route::get('/honeypot', [HoneypotController::class, 'index'])->name('honeypot.index');
    Route::get('/honeypot/sessions', [HoneypotController::class, 'sessions']);

    /*
    |--------------------------------------------------------------------------
    | STAGES
    |--------------------------------------------------------------------------
    */
    Route::resource('stages', StageController::class);

    /*
    |--------------------------------------------------------------------------
    | ETUDIANTS
    |--------------------------------------------------------------------------
    */
    Route::resource('etudiants', EtudiantController::class);

    /*
    |--------------------------------------------------------------------------
    | ENTREPRISES
    |--------------------------------------------------------------------------
    */
    Route::resource('entreprises', EntrepriseController::class);
});

/*
|--------------------------------------------------------------------------
| FALLBACK (HACKERS)
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return app(HoneypotTrapController::class)->trap(request());
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/security/live', [SecurityController::class, 'live'])->name('security.live');
});