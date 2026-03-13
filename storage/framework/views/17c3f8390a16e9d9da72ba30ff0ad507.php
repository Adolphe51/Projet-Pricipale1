<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nouvelle Demande de Stage</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--bg:#0a0e1a;--card:#111827;--border:#1f2937;--cyan:#06b6d4;--green:#10b981;--red:#ef4444;--text:#f1f5f9;--muted:#64748b}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}
.nav{background:#0f172a;border-bottom:1px solid var(--border);padding:0 24px;height:60px;display:flex;align-items:center;justify-content:space-between}
.nav-brand{display:flex;align-items:center;gap:10px;font-weight:900;color:var(--green)}
.back{color:var(--muted);text-decoration:none;font-size:13px;display:flex;align-items:center;gap:6px;transition:color .2s}
.back:hover{color:var(--cyan)}
.wrap{max-width:680px;margin:32px auto;padding:0 24px}
.card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:36px}
h1{font-size:22px;font-weight:900;margin-bottom:6px}
.subtitle{color:var(--muted);font-size:14px;margin-bottom:28px}
.section{font-size:11px;font-weight:700;color:var(--green);text-transform:uppercase;letter-spacing:2px;margin:24px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--border);font-family:'JetBrains Mono',monospace}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fg{margin-bottom:16px}
label{display:block;font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:2px;margin-bottom:6px;font-family:'JetBrains Mono',monospace}
input,select,textarea{width:100%;padding:11px 14px;background:rgba(0,0,0,0.4);border:1px solid var(--border);border-radius:10px;color:var(--text);font-size:13px;font-family:'Inter',sans-serif;transition:all .2s}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--green);box-shadow:0 0 0 3px rgba(16,185,129,0.15)}
select option{background:var(--card)}
textarea{resize:vertical;min-height:100px}
.actions{display:flex;gap:12px;justify-content:flex-end;margin-top:24px}
.btn{padding:11px 24px;border-radius:10px;font-size:13px;font-weight:700;border:none;cursor:pointer;text-decoration:none;transition:all .2s;display:inline-flex;align-items:center;gap:8px}
.btn-green{background:linear-gradient(135deg,#059669,#10b981);color:#000}
.btn-green:hover{box-shadow:0 4px 15px rgba(16,185,129,0.4)}
.btn-ghost{background:var(--bg);border:1px solid var(--border);color:var(--text)}
.btn-ghost:hover{border-color:var(--cyan);color:var(--cyan)}
.error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:12px;color:var(--red);font-size:12px;margin-bottom:16px}
</style>
</head>
<body>
<nav class="nav">
  <div class="nav-brand">🎓 AutoDefender — Nouvelle demande</div>
  <a href="<?php echo e(route('etudiant.dashboard')); ?>" class="back">← Retour au tableau de bord</a>
</nav>
<div class="wrap">
  <div class="card">
    <h1>📝 Demande de Stage</h1>
    <p class="subtitle">Remplissez ce formulaire pour soumettre votre demande. Elle sera examinée par l'administration.</p>

    <?php if($errors->any()): ?>
    <div class="error"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div>❌ <?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('etudiant.stage.store')); ?>">
      <?php echo csrf_field(); ?>
      <div class="section">📋 Informations du stage</div>
      <div class="fg"><label>Titre du stage *</label><input type="text" name="titre" value="<?php echo e(old('titre')); ?>" placeholder="Ex: Développement d'une application web..." required></div>
      <div class="fg"><label>Description</label><textarea name="description" placeholder="Décrivez le contenu du stage..."><?php echo e(old('description')); ?></textarea></div>

      <div class="section">🏢 Entreprise d'accueil</div>
      <div class="fg">
        <label>Entreprise</label>
        <select name="entreprise_id">
          <option value="">Choisir une entreprise partenaire...</option>
          <?php $__currentLoopData = $entreprises; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($e->id); ?>" <?php echo e(old('entreprise_id')==$e->id?'selected':''); ?>><?php echo e($e->nom); ?> — <?php echo e($e->ville); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      <div class="section">📅 Période</div>
      <div class="row2">
        <div class="fg"><label>Date de début *</label><input type="date" name="date_debut" value="<?php echo e(old('date_debut')); ?>" required></div>
        <div class="fg"><label>Date de fin *</label><input type="date" name="date_fin" value="<?php echo e(old('date_fin')); ?>" required></div>
      </div>
      <div class="fg">
        <label>Type de stage *</label>
        <select name="type" required>
          <option value="">Choisir...</option>
          <option value="observation" <?php echo e(old('type')==='observation'?'selected':''); ?>>Observation</option>
          <option value="application" <?php echo e(old('type')==='application'?'selected':''); ?>>Application</option>
          <option value="fin_etudes"  <?php echo e(old('type')==='fin_etudes'?'selected':''); ?>>Fin d'études</option>
          <option value="professionnel" <?php echo e(old('type')==='professionnel'?'selected':''); ?>>Professionnel</option>
        </select>
      </div>
      <div class="fg"><label>Objectifs</label><textarea name="objectifs" placeholder="Quels sont vos objectifs pour ce stage ?"><?php echo e(old('objectifs')); ?></textarea></div>

      <div class="actions">
        <a href="<?php echo e(route('etudiant.dashboard')); ?>" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-green">✅ Soumettre la demande</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/etudiant/stage-create.blade.php ENDPATH**/ ?>