<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AutoDefender — Inscription Étudiant</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--bg:#0a0e1a;--card:#111827;--border:#1f2937;--cyan:#06b6d4;--green:#10b981;--red:#ef4444;--text:#f1f5f9;--muted:#64748b}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
.bg{position:fixed;inset:0;background:radial-gradient(ellipse at 30% 40%,rgba(16,185,129,0.08) 0%,transparent 60%)}
.grid{position:fixed;inset:0;background-image:linear-gradient(rgba(16,185,129,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(16,185,129,0.04) 1px,transparent 1px);background-size:50px 50px}
.wrap{position:relative;z-index:10;width:100%;max-width:560px}
.logo{text-align:center;margin-bottom:24px}
.logo-box{display:inline-flex;align-items:center;justify-content:center;width:52px;height:52px;background:linear-gradient(135deg,#059669,#10b981);border-radius:12px;font-family:'JetBrains Mono',monospace;font-size:18px;font-weight:700;color:#000;box-shadow:0 0 30px rgba(16,185,129,0.4);margin-bottom:12px}
.logo-name{font-size:22px;font-weight:900;letter-spacing:3px;color:var(--green)}
.logo-sub{font-size:10px;color:var(--muted);letter-spacing:3px;font-family:'JetBrains Mono',monospace}
.card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:32px;box-shadow:0 25px 60px rgba(0,0,0,0.5)}
.card-title{font-size:13px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:3px;text-align:center;margin-bottom:24px;font-family:'JetBrains Mono',monospace}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fg{margin-bottom:16px}
label{display:block;font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:2px;margin-bottom:6px;font-family:'JetBrains Mono',monospace}
input,select{width:100%;padding:11px 14px;background:rgba(0,0,0,0.4);border:1px solid var(--border);border-radius:10px;color:var(--text);font-size:13px;font-family:'Inter',sans-serif;transition:all .2s}
input:focus,select:focus{outline:none;border-color:var(--green);box-shadow:0 0 0 3px rgba(16,185,129,0.15)}
input::placeholder{color:#374151}
select option{background:var(--card)}
.btn{width:100%;padding:13px;background:linear-gradient(135deg,#059669,#10b981);border:none;border-radius:10px;color:#000;font-size:14px;font-weight:700;cursor:pointer;transition:all .3s;margin-top:8px}
.btn:hover{box-shadow:0 0 30px rgba(16,185,129,0.5);transform:translateY(-1px)}
.error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:12px;color:var(--red);font-size:12px;margin-bottom:16px}
.back{display:block;text-align:center;color:var(--muted);font-size:13px;text-decoration:none;margin-top:16px;transition:color .2s}
.back:hover{color:var(--cyan)}
.section-title{font-size:11px;font-weight:700;color:var(--green);text-transform:uppercase;letter-spacing:2px;margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--border);font-family:'JetBrains Mono',monospace}
</style>
</head>
<body>
<div class="bg"></div><div class="grid"></div>
<div class="wrap">
  <div class="logo">
    <div class="logo-box">🎓</div>
    <div class="logo-name">INSCRIPTION ÉTUDIANT</div>
    <div class="logo-sub">AUTODEFENDER — GESTION DES STAGES</div>
  </div>
  <div class="card">
    <div class="card-title">Créer votre compte</div>
    @if($errors->any())
    <div class="error">@foreach($errors->all() as $e)<div>❌ {{ $e }}</div>@endforeach</div>
    @endif
    <form method="POST" action="{{ route('register.post') }}">
      @csrf
      <div class="section-title">👤 Informations personnelles</div>
      <div class="row2">
        <div class="fg"><label>Nom *</label><input type="text" name="nom" value="{{ old('nom') }}" placeholder="Votre nom" required></div>
        <div class="fg"><label>Prénom *</label><input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Votre prénom" required></div>
      </div>
      <div class="fg"><label>Email *</label><input type="email" name="email" value="{{ old('email') }}" placeholder="votre@email.com" required></div>
      <div class="fg"><label>Téléphone</label><input type="tel" name="telephone" value="{{ old('telephone') }}" placeholder="+229 0X XX XX XX"></div>

      <div class="section-title">🏫 Informations académiques</div>
      <div class="fg"><label>Université *</label><input type="text" name="universite" value="{{ old('universite') }}" placeholder="Université Abomey-Calavi..." required></div>
      <div class="row2">
        <div class="fg"><label>Filière *</label><input type="text" name="filiere" value="{{ old('filiere') }}" placeholder="Informatique, Droit..." required></div>
        <div class="fg"><label>Niveau *</label>
          <select name="niveau" required>
            <option value="">Choisir...</option>
            @foreach(['Licence 1','Licence 2','Licence 3','Master 1','Master 2','Doctorat'] as $n)
            <option value="{{ $n }}" {{ old('niveau')===$n?'selected':'' }}>{{ $n }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="section-title">🔒 Sécurité</div>
      <div class="row2">
        <div class="fg"><label>Mot de passe *</label><input type="password" name="password" placeholder="Min. 8 caractères" required></div>
        <div class="fg"><label>Confirmer *</label><input type="password" name="password_confirmation" placeholder="Répéter le mot de passe" required></div>
      </div>

      <button type="submit" class="btn">🎓 Créer mon compte</button>
    </form>
    <a href="{{ route('login') }}" class="back">← Déjà un compte ? Se connecter</a>
  </div>
</div>
</body>
</html>
