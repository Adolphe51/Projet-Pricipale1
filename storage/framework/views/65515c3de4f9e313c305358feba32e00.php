<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AutoDefender — Connexion</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--bg:#0a0e1a;--card:#111827;--border:#1f2937;--cyan:#06b6d4;--green:#10b981;--red:#ef4444;--text:#f1f5f9;--muted:#64748b}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;overflow:hidden}
.bg{position:fixed;inset:0;background:radial-gradient(ellipse at 20% 50%,rgba(6,182,212,0.08) 0%,transparent 60%),radial-gradient(ellipse at 80% 20%,rgba(16,185,129,0.06) 0%,transparent 50%)}
.grid{position:fixed;inset:0;background-image:linear-gradient(rgba(6,182,212,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(6,182,212,0.04) 1px,transparent 1px);background-size:50px 50px}
.wrap{position:relative;z-index:10;width:100%;max-width:440px;padding:24px}
.logo{text-align:center;margin-bottom:32px}
.logo-box{display:inline-flex;align-items:center;justify-content:center;width:64px;height:64px;background:linear-gradient(135deg,#0891b2,#06b6d4);border-radius:16px;font-family:'JetBrains Mono',monospace;font-size:22px;font-weight:700;color:#000;box-shadow:0 0 40px rgba(6,182,212,0.4);margin-bottom:16px}
.logo-name{font-size:28px;font-weight:900;letter-spacing:3px;color:var(--cyan)}
.logo-sub{font-size:11px;color:var(--muted);letter-spacing:4px;font-family:'JetBrains Mono',monospace;margin-top:4px}
.card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:36px;box-shadow:0 25px 60px rgba(0,0,0,0.5)}
.card-title{font-size:13px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:3px;text-align:center;margin-bottom:28px;font-family:'JetBrains Mono',monospace}
.fg{margin-bottom:18px}
label{display:block;font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:2px;margin-bottom:7px;font-family:'JetBrains Mono',monospace}
.inp-wrap{position:relative}
.inp-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:16px}
input[type=email],input[type=password]{width:100%;padding:12px 14px 12px 42px;background:rgba(0,0,0,0.4);border:1px solid var(--border);border-radius:10px;color:var(--text);font-size:14px;font-family:'Inter',sans-serif;transition:all .2s}
input:focus{outline:none;border-color:var(--cyan);box-shadow:0 0 0 3px rgba(6,182,212,0.15)}
input::placeholder{color:#374151}
.remember{display:flex;align-items:center;gap:8px;margin-bottom:24px;font-size:13px;color:var(--muted);cursor:pointer}
.remember input{width:16px;height:16px;accent-color:var(--cyan)}
.btn{width:100%;padding:14px;background:linear-gradient(135deg,#0891b2,#06b6d4);border:none;border-radius:10px;color:#000;font-size:14px;font-weight:700;font-family:'Inter',sans-serif;letter-spacing:1px;cursor:pointer;transition:all .3s}
.btn:hover{box-shadow:0 0 30px rgba(6,182,212,0.5);transform:translateY(-1px)}
.error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:12px 16px;color:var(--red);font-size:13px;margin-bottom:18px;display:flex;align-items:center;gap:8px}
.divider{display:flex;align-items:center;gap:12px;margin:20px 0;color:var(--muted);font-size:12px}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--border)}
.link{display:block;text-align:center;color:var(--cyan);font-size:13px;text-decoration:none;padding:10px;border:1px solid rgba(6,182,212,0.2);border-radius:8px;transition:all .2s}
.link:hover{background:rgba(6,182,212,0.08);border-color:rgba(6,182,212,0.4)}
.status{display:flex;align-items:center;gap:6px;font-size:11px;font-family:'JetBrains Mono',monospace;justify-content:center;margin-top:20px;color:var(--muted)}
.dot{width:7px;height:7px;background:var(--green);border-radius:50%;box-shadow:0 0 6px var(--green);animation:p 2s ease-in-out infinite}
@keyframes p{0%,100%{opacity:1}50%{opacity:.3}}
</style>
</head>
<body>
<div class="bg"></div><div class="grid"></div>
<div class="wrap">
  <div class="logo">
    <div class="logo-box">AD</div>
    <div class="logo-name">AUTODEFENDER</div>
    <div class="logo-sub">PLATEFORME SÉCURISÉE</div>
  </div>
  <div class="card">
    <div class="card-title">Authentification</div>
    <?php if($errors->any()): ?>
    <div class="error">⚠️ <?php echo e($errors->first()); ?></div>
    <?php endif; ?>
    <form method="POST" action="<?php echo e(route('login.post')); ?>">
      <?php echo csrf_field(); ?>
      <div class="fg"><label>Email</label><div class="inp-wrap"><span class="inp-icon">✉️</span><input type="email" name="email" placeholder="votre@email.com" value="<?php echo e(old('email')); ?>" required autofocus></div></div>
      <div class="fg"><label>Mot de passe</label><div class="inp-wrap"><span class="inp-icon">🔒</span><input type="password" name="password" placeholder="••••••••••" required></div></div>
      <label class="remember"><input type="checkbox" name="remember"> Se souvenir de moi</label>
      <button type="submit" class="btn">⚡ Se connecter</button>
    </form>
    <div class="divider">ou</div>
    <a href="<?php echo e(route('register')); ?>" class="link">🎓 Créer un compte étudiant</a>
    <div class="status"><div class="dot"></div> Connexion chiffrée SSL</div>
  </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/auth/login.blade.php ENDPATH**/ ?>