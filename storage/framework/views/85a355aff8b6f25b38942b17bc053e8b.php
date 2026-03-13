<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mes Stages — AutoDefender</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--bg:#0a0e1a;--card:#111827;--border:#1f2937;--cyan:#06b6d4;--green:#10b981;--orange:#f59e0b;--red:#ef4444;--text:#f1f5f9;--muted:#64748b}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text)}
.nav{background:#0f172a;border-bottom:1px solid var(--border);padding:0 24px;height:60px;display:flex;align-items:center;justify-content:space-between}
.nav-brand{font-weight:900;color:var(--green)}
.back{color:var(--muted);text-decoration:none;font-size:13px}.back:hover{color:var(--cyan)}
.wrap{max-width:900px;margin:32px auto;padding:0 24px}
.header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
h1{font-size:22px;font-weight:900}
.btn{padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:all .2s}
.btn-green{background:linear-gradient(135deg,#059669,#10b981);color:#000}
.btn-green:hover{box-shadow:0 4px 15px rgba(16,185,129,0.4)}
.card{background:var(--card);border:1px solid var(--border);border-radius:16px;overflow:hidden}
table{width:100%;border-collapse:collapse}
th{padding:12px 16px;text-align:left;font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:2px;border-bottom:1px solid var(--border);font-family:'JetBrains Mono',monospace}
td{padding:14px 16px;font-size:13px;border-bottom:1px solid rgba(31,41,55,0.5)}
tr:last-child td{border:none}
tr:hover td{background:rgba(255,255,255,0.02)}
.badge{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;font-family:'JetBrains Mono',monospace}
.badge-pending{background:rgba(245,158,11,0.15);color:var(--orange);border:1px solid rgba(245,158,11,0.3)}
.badge-ok{background:rgba(16,185,129,0.15);color:var(--green);border:1px solid rgba(16,185,129,0.3)}
.badge-info{background:rgba(6,182,212,0.15);color:var(--cyan);border:1px solid rgba(6,182,212,0.3)}
.badge-danger{background:rgba(239,68,68,0.15);color:var(--red);border:1px solid rgba(239,68,68,0.3)}
.btn-sm{padding:5px 12px;font-size:11px;border-radius:7px;background:rgba(255,255,255,0.05);border:1px solid var(--border);color:var(--text);text-decoration:none;display:inline-flex;align-items:center;gap:4px;transition:all .2s}
.btn-sm:hover{border-color:var(--cyan);color:var(--cyan)}
.empty{text-align:center;padding:60px;color:var(--muted)}
.empty-icon{font-size:48px;margin-bottom:12px}
</style>
</head>
<body>
<nav class="nav">
  <div class="nav-brand">🎓 AutoDefender — Mes Stages</div>
  <a href="<?php echo e(route('etudiant.dashboard')); ?>" class="back">← Tableau de bord</a>
</nav>
<div class="wrap">
  <div class="header">
    <h1>📋 Mes demandes de stage</h1>
    <a href="<?php echo e(route('etudiant.stage.create')); ?>" class="btn btn-green">+ Nouvelle demande</a>
  </div>
  <div class="card">
    <?php if($stages->count() > 0): ?>
    <table>
      <thead><tr><th>Référence</th><th>Titre</th><th>Entreprise</th><th>Période</th><th>Type</th><th>Statut</th><th>Action</th></tr></thead>
      <tbody>
        <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td style="font-family:'JetBrains Mono',monospace;color:var(--cyan);font-size:11px"><?php echo e($stage->reference); ?></td>
          <td style="font-weight:600"><?php echo e($stage->titre); ?></td>
          <td style="color:var(--muted)"><?php echo e($stage->entreprise->nom ?? '—'); ?></td>
          <td style="font-size:12px;color:var(--muted)"><?php echo e($stage->date_debut ? \Carbon\Carbon::parse($stage->date_debut)->format('d/m/Y') : '—'); ?><br>→ <?php echo e($stage->date_fin ? \Carbon\Carbon::parse($stage->date_fin)->format('d/m/Y') : '—'); ?></td>
          <td><span class="badge badge-info"><?php echo e(ucfirst(str_replace('_',' ',$stage->type))); ?></span></td>
          <td><span class="badge <?php echo e($stage->statut==='valide'?'badge-ok':($stage->statut==='en_cours'?'badge-info':($stage->statut==='annule'?'badge-danger':'badge-pending'))); ?>"><?php echo e(ucfirst($stage->statut)); ?></span></td>
          <td><a href="<?php echo e(route('etudiant.stage.show', $stage->id)); ?>" class="btn-sm">👁 Voir</a></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty"><div class="empty-icon">📭</div><p style="margin-bottom:16px">Aucune demande de stage pour l'instant</p><a href="<?php echo e(route('etudiant.stage.create')); ?>" class="btn btn-green">Faire ma première demande</a></div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/etudiant/stages.blade.php ENDPATH**/ ?>