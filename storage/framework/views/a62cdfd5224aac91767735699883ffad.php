<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon Espace — AutoDefender</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--bg:#0a0e1a;--card:#111827;--card2:#0f172a;--border:#1f2937;--cyan:#06b6d4;--green:#10b981;--orange:#f59e0b;--red:#ef4444;--purple:#8b5cf6;--text:#f1f5f9;--muted:#64748b}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}
/* NAV */
.nav{background:var(--card2);border-bottom:1px solid var(--border);padding:0 24px;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;backdrop-filter:blur(10px)}
.nav-brand{display:flex;align-items:center;gap:10px}
.nav-logo{width:36px;height:36px;background:linear-gradient(135deg,#059669,#10b981);border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace;font-size:13px;font-weight:700;color:#000}
.nav-title{font-weight:900;font-size:16px;color:var(--green);letter-spacing:1px}
.nav-links{display:flex;gap:4px}
.nav-link{padding:8px 14px;border-radius:8px;font-size:13px;font-weight:500;color:var(--muted);text-decoration:none;transition:all .2s;display:flex;align-items:center;gap:6px}
.nav-link:hover,.nav-link.active{background:rgba(16,185,129,0.1);color:var(--green)}
.nav-user{display:flex;align-items:center;gap:10px}
.avatar{width:36px;height:36px;background:linear-gradient(135deg,var(--cyan),var(--green));border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#000}
.logout{padding:7px 14px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);border-radius:8px;color:var(--red);font-size:12px;font-weight:600;text-decoration:none;transition:all .2s}
.logout:hover{background:rgba(239,68,68,0.2)}
/* HERO */
.hero{background:linear-gradient(135deg,rgba(16,185,129,0.1) 0%,rgba(6,182,212,0.05) 100%);border-bottom:1px solid var(--border);padding:32px 24px}
.hero-inner{max-width:1100px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap}
.hero-text h1{font-size:24px;font-weight:900;margin-bottom:6px}
.hero-text h1 span{color:var(--green)}
.hero-text p{color:var(--muted);font-size:14px}
.hero-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);padding:6px 14px;border-radius:20px;font-size:12px;font-weight:600;color:var(--green);margin-top:10px;font-family:'JetBrains Mono',monospace}
.hero-stats{display:flex;gap:16px;flex-wrap:wrap}
.hstat{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px 24px;text-align:center;min-width:120px}
.hstat-val{font-size:28px;font-weight:900;font-family:'JetBrains Mono',monospace;margin-bottom:4px}
.hstat-label{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1px}
/* CONTENT */
.content{max-width:1100px;margin:0 auto;padding:28px 24px}
.section-title{font-size:16px;font-weight:700;margin-bottom:16px;display:flex;align-items:center;gap:8px}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px}
.card{background:var(--card);border:1px solid var(--border);border-radius:16px;overflow:hidden}
.card-head{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-head-title{font-size:14px;font-weight:700;display:flex;align-items:center;gap:8px}
.card-body{padding:20px}
/* STAGE CARD */
.stage-item{padding:14px;border:1px solid var(--border);border-radius:10px;margin-bottom:10px;transition:all .2s;display:flex;align-items:center;justify-content:space-between;gap:12px}
.stage-item:hover{border-color:var(--green);background:rgba(16,185,129,0.04)}
.stage-ref{font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--cyan);margin-bottom:4px}
.stage-titre{font-size:13px;font-weight:700;margin-bottom:4px}
.stage-meta{font-size:11px;color:var(--muted)}
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;font-family:'JetBrains Mono',monospace}
.badge-pending{background:rgba(245,158,11,0.15);color:var(--orange);border:1px solid rgba(245,158,11,0.3)}
.badge-ok{background:rgba(16,185,129,0.15);color:var(--green);border:1px solid rgba(16,185,129,0.3)}
.badge-info{background:rgba(6,182,212,0.15);color:var(--cyan);border:1px solid rgba(6,182,212,0.3)}
.badge-danger{background:rgba(239,68,68,0.15);color:var(--red);border:1px solid rgba(239,68,68,0.3)}
/* BOUTON */
.btn{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;border:none;cursor:pointer;transition:all .2s}
.btn-green{background:linear-gradient(135deg,#059669,#10b981);color:#000}
.btn-green:hover{box-shadow:0 4px 15px rgba(16,185,129,0.4);transform:translateY(-1px)}
.btn-ghost{background:var(--card2);border:1px solid var(--border);color:var(--text)}
.btn-ghost:hover{border-color:var(--cyan);color:var(--cyan)}
/* ALERT */
.alert{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;display:flex;align-items:center;gap:10px}
.alert-success{background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);color:var(--green)}
.alert-error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:var(--red)}
/* INFO PROFIL */
.profil-info-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);font-size:13px}
.profil-info-row:last-child{border:none}
.profil-info-label{color:var(--muted);font-size:12px}
/* EMPTY */
.empty{text-align:center;padding:40px;color:var(--muted)}
.empty-icon{font-size:48px;margin-bottom:12px}
@media(max-width:768px){.grid2{grid-template-columns:1fr}.nav-links{display:none}.hero-inner{flex-direction:column}}
</style>
</head>
<body>
<nav class="nav">
  <div class="nav-brand">
    <div class="nav-logo">AD</div>
    <span class="nav-title">AutoDefender</span>
    <span style="font-size:11px;color:var(--muted);font-family:'JetBrains Mono',monospace;margin-left:8px">ESPACE ÉTUDIANT</span>
  </div>
  <div class="nav-links">
    <a href="<?php echo e(route('etudiant.dashboard')); ?>" class="nav-link active">🏠 Tableau de bord</a>
    <a href="<?php echo e(route('etudiant.stages')); ?>" class="nav-link">📋 Mes stages</a>
    <a href="<?php echo e(route('etudiant.stage.create')); ?>" class="nav-link">➕ Nouvelle demande</a>
    <a href="<?php echo e(route('etudiant.profil')); ?>" class="nav-link">👤 Mon profil</a>
  </div>
  <div class="nav-user">
    <div class="avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
    <span style="font-size:13px;font-weight:600"><?php echo e(auth()->user()->name); ?></span>
    <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button type="submit" class="logout">⏻ Déconnexion</button></form>
  </div>
</nav>

<div class="hero">
  <div class="hero-inner">
    <div class="hero-text">
      <h1>Bonjour, <span><?php echo e($etudiant ? $etudiant->prenom : auth()->user()->name); ?></span> 👋</h1>
      <p>Bienvenue sur votre espace de gestion des stages académiques.</p>
      <?php if($etudiant): ?>
      <div class="hero-badge">🎓 <?php echo e($etudiant->matricule); ?> — <?php echo e($etudiant->filiere); ?> <?php echo e($etudiant->niveau); ?></div>
      <?php endif; ?>
    </div>
    <div class="hero-stats">
      <div class="hstat">
        <div class="hstat-val" style="color:var(--cyan)"><?php echo e($stages->count()); ?></div>
        <div class="hstat-label">Demandes</div>
      </div>
      <div class="hstat">
        <div class="hstat-val" style="color:var(--orange)"><?php echo e($stages->where('statut','en_attente')->count()); ?></div>
        <div class="hstat-label">En attente</div>
      </div>
      <div class="hstat">
        <div class="hstat-val" style="color:var(--green)"><?php echo e($stages->where('statut','valide')->count()); ?></div>
        <div class="hstat-label">Validés</div>
      </div>
    </div>
  </div>
</div>

<div class="content">
  <?php if(session('success')): ?>
  <div class="alert alert-success">✅ <?php echo e(session('success')); ?></div>
  <?php endif; ?>
  <?php if(session('error')): ?>
  <div class="alert alert-error">❌ <?php echo e(session('error')); ?></div>
  <?php endif; ?>

  <?php if(!$etudiant || !$etudiant->universite): ?>
  <div class="alert" style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);color:var(--orange)">
    ⚠️ Votre profil est incomplet.
    <a href="<?php echo e(route('etudiant.profil')); ?>" style="color:var(--cyan);margin-left:8px;font-weight:700">Compléter mon profil →</a>
  </div>
  <?php endif; ?>

  <div class="grid2">
    <!-- STAGES RÉCENTS -->
    <div class="card">
      <div class="card-head">
        <div class="card-head-title">📋 Mes demandes de stage</div>
        <a href="<?php echo e(route('etudiant.stage.create')); ?>" class="btn btn-green" style="padding:7px 14px;font-size:12px;">+ Nouvelle</a>
      </div>
      <div class="card-body">
        <?php $__empty_1 = true; $__currentLoopData = $stages->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="stage-item">
          <div>
            <div class="stage-ref"><?php echo e($stage->reference); ?></div>
            <div class="stage-titre"><?php echo e($stage->titre); ?></div>
            <div class="stage-meta"><?php echo e($stage->entreprise->nom ?? 'Entreprise non définie'); ?> — <?php echo e($stage->date_debut ? \Carbon\Carbon::parse($stage->date_debut)->format('d/m/Y') : '—'); ?></div>
          </div>
          <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px">
            <span class="badge <?php echo e($stage->statut === 'valide' ? 'badge-ok' : ($stage->statut === 'en_cours' ? 'badge-info' : ($stage->statut === 'annule' ? 'badge-danger' : 'badge-pending'))); ?>">
              <?php echo e(ucfirst($stage->statut)); ?>

            </span>
            <a href="<?php echo e(route('etudiant.stage.show', $stage->id)); ?>" class="btn btn-ghost" style="padding:5px 10px;font-size:11px;">Voir</a>
          </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty">
          <div class="empty-icon">📭</div>
          <p>Aucune demande de stage</p>
          <a href="<?php echo e(route('etudiant.stage.create')); ?>" class="btn btn-green" style="margin-top:12px;display:inline-flex">+ Faire une demande</a>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- PROFIL RAPIDE -->
    <div class="card">
      <div class="card-head">
        <div class="card-head-title">👤 Mon profil</div>
        <a href="<?php echo e(route('etudiant.profil')); ?>" class="btn btn-ghost" style="padding:7px 14px;font-size:12px;">Modifier</a>
      </div>
      <div class="card-body">
        <?php if($etudiant): ?>
        <div class="profil-info-row"><span class="profil-info-label">Matricule</span><span style="font-family:'JetBrains Mono',monospace;color:var(--cyan)"><?php echo e($etudiant->matricule); ?></span></div>
        <div class="profil-info-row"><span class="profil-info-label">Nom complet</span><span><?php echo e($etudiant->prenom); ?> <?php echo e($etudiant->nom); ?></span></div>
        <div class="profil-info-row"><span class="profil-info-label">Email</span><span><?php echo e($etudiant->email); ?></span></div>
        <div class="profil-info-row"><span class="profil-info-label">Université</span><span><?php echo e($etudiant->universite ?? '—'); ?></span></div>
        <div class="profil-info-row"><span class="profil-info-label">Filière</span><span><?php echo e($etudiant->filiere ?? '—'); ?></span></div>
        <div class="profil-info-row"><span class="profil-info-label">Niveau</span><span><?php echo e($etudiant->niveau ?? '—'); ?></span></div>
        <div class="profil-info-row"><span class="profil-info-label">Téléphone</span><span><?php echo e($etudiant->telephone ?? '—'); ?></span></div>
        <?php else: ?>
        <div class="empty"><div class="empty-icon">👤</div><p>Profil non configuré</p><a href="<?php echo e(route('etudiant.profil')); ?>" class="btn btn-green" style="margin-top:12px;display:inline-flex">Configurer</a></div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- LIENS RAPIDES -->
  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <a href="<?php echo e(route('etudiant.stage.create')); ?>" class="btn btn-green">📝 Nouvelle demande de stage</a>
    <a href="<?php echo e(route('etudiant.stages')); ?>" class="btn btn-ghost">📋 Voir toutes mes demandes</a>
    <a href="<?php echo e(route('etudiant.profil')); ?>" class="btn btn-ghost">👤 Modifier mon profil</a>
  </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/etudiant/dashboard.blade.php ENDPATH**/ ?>