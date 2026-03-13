<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon Profil — AutoDefender</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--bg:#0a0e1a;--card:#111827;--border:#1f2937;--cyan:#06b6d4;--green:#10b981;--red:#ef4444;--text:#f1f5f9;--muted:#64748b}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text)}
.nav{background:#0f172a;border-bottom:1px solid var(--border);padding:0 24px;height:60px;display:flex;align-items:center;justify-content:space-between}
.nav-brand{font-weight:900;color:var(--green)}
.back{color:var(--muted);text-decoration:none;font-size:13px}
.back:hover{color:var(--cyan)}
.wrap{max-width:680px;margin:32px auto;padding:0 24px}
.card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:36px;margin-bottom:20px}
h1{font-size:22px;font-weight:900;margin-bottom:24px}
.section{font-size:11px;font-weight:700;color:var(--cyan);text-transform:uppercase;letter-spacing:2px;margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--border);font-family:'JetBrains Mono',monospace}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fg{margin-bottom:16px}
label{display:block;font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:2px;margin-bottom:6px;font-family:'JetBrains Mono',monospace}
input,select{width:100%;padding:11px 14px;background:rgba(0,0,0,0.4);border:1px solid var(--border);border-radius:10px;color:var(--text);font-size:13px;transition:all .2s}
input:focus,select:focus{outline:none;border-color:var(--cyan);box-shadow:0 0 0 3px rgba(6,182,212,0.15)}
select option{background:var(--card)}
.btn{padding:11px 24px;border-radius:10px;font-size:13px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:all .2s}
.btn-cyan{background:linear-gradient(135deg,#0891b2,#06b6d4);color:#000}
.btn-cyan:hover{box-shadow:0 4px 15px rgba(6,182,212,0.4)}
.alert-success{background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:8px;padding:12px;color:var(--green);font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px}
</style>
</head>
<body>
<nav class="nav">
  <div class="nav-brand">🎓 AutoDefender — Mon Profil</div>
  <a href="<?php echo e(route('etudiant.dashboard')); ?>" class="back">← Retour</a>
</nav>
<div class="wrap">
  <?php if(session('success')): ?>
  <div class="alert-success">✅ <?php echo e(session('success')); ?></div>
  <?php endif; ?>
  <div class="card">
    <h1>👤 Mon Profil Étudiant</h1>
    <form method="POST" action="<?php echo e(route('etudiant.profil.update')); ?>">
      <?php echo csrf_field(); ?>
      <div class="section">Informations personnelles</div>
      <div class="row2">
        <div class="fg"><label>Nom *</label><input type="text" name="nom" value="<?php echo e(old('nom', $etudiant?->nom ?? '')); ?>" required></div>
        <div class="fg"><label>Prénom *</label><input type="text" name="prenom" value="<?php echo e(old('prenom', $etudiant?->prenom ?? '')); ?>" required></div>
      </div>
      <div class="fg"><label>Téléphone</label><input type="tel" name="telephone" value="<?php echo e(old('telephone', $etudiant?->telephone ?? '')); ?>" placeholder="+229 0X XX XX XX"></div>
      <div class="fg"><label>Adresse</label><input type="text" name="adresse" value="<?php echo e(old('adresse', $etudiant?->adresse ?? '')); ?>" placeholder="Votre adresse"></div>
      <div class="section">Informations académiques</div>
      <div class="fg"><label>Université *</label><input type="text" name="universite" value="<?php echo e(old('universite', $etudiant?->universite ?? '')); ?>" required></div>
      <div class="row2">
        <div class="fg"><label>Filière *</label><input type="text" name="filiere" value="<?php echo e(old('filiere', $etudiant?->filiere ?? '')); ?>" required></div>
        <div class="fg"><label>Niveau *</label>
          <select name="niveau" required>
            <?php $__currentLoopData = ['Licence 1','Licence 2','Licence 3','Master 1','Master 2','Doctorat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($n); ?>" <?php echo e(($etudiant?->niveau ?? old('niveau')) === $n ? 'selected' : ''); ?>><?php echo e($n); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>
      <div style="margin-top:8px">
        <button type="submit" class="btn btn-cyan">💾 Sauvegarder</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/etudiant/profil.blade.php ENDPATH**/ ?>