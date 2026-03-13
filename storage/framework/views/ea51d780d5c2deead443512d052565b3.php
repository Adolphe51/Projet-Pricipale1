<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Détail Stage — AutoDefender</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--bg:#0a0e1a;--card:#111827;--border:#1f2937;--cyan:#06b6d4;--green:#10b981;--orange:#f59e0b;--red:#ef4444;--text:#f1f5f9;--muted:#64748b}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text)}
.nav{background:#0f172a;border-bottom:1px solid var(--border);padding:0 24px;height:60px;display:flex;align-items:center;justify-content:space-between}
.nav-brand{font-weight:900;color:var(--green)}
.back{color:var(--muted);text-decoration:none;font-size:13px}.back:hover{color:var(--cyan)}
.wrap{max-width:780px;margin:32px auto;padding:0 24px}
.card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;margin-bottom:20px}
h1{font-size:22px;font-weight:900;margin-bottom:6px}
.section{font-size:11px;font-weight:700;color:var(--cyan);text-transform:uppercase;letter-spacing:2px;margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--border);font-family:'JetBrains Mono',monospace}
.row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid rgba(31,41,55,0.5);font-size:13px}
.row:last-child{border:none}
.label{color:var(--muted);font-size:12px}
.badge{display:inline-flex;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;font-family:'JetBrains Mono',monospace}
.badge-pending{background:rgba(245,158,11,0.15);color:var(--orange);border:1px solid rgba(245,158,11,0.3)}
.badge-ok{background:rgba(16,185,129,0.15);color:var(--green);border:1px solid rgba(16,185,129,0.3)}
.badge-info{background:rgba(6,182,212,0.15);color:var(--cyan);border:1px solid rgba(6,182,212,0.3)}
.badge-danger{background:rgba(239,68,68,0.15);color:var(--red);border:1px solid rgba(239,68,68,0.3)}
.info-box{background:rgba(6,182,212,0.05);border:1px solid rgba(6,182,212,0.2);border-radius:10px;padding:16px;font-size:13px;color:var(--muted)}
</style>
</head>
<body>
<nav class="nav">
  <div class="nav-brand">🎓 AutoDefender — Détail Stage</div>
  <a href="<?php echo e(route('etudiant.stages')); ?>" class="back">← Mes stages</a>
</nav>
<div class="wrap">
  <div class="card">
    <h1><?php echo e($stage->titre); ?></h1>
    <p style="color:var(--muted);font-size:13px;margin-bottom:16px;font-family:'JetBrains Mono',monospace"><?php echo e($stage->reference); ?></p>
    <span class="badge <?php echo e($stage->statut==='valide'?'badge-ok':($stage->statut==='en_cours'?'badge-info':($stage->statut==='annule'?'badge-danger':'badge-pending'))); ?>">
      <?php echo e(ucfirst($stage->statut)); ?>

    </span>

    <div class="section">Informations</div>
    <div class="row"><span class="label">Entreprise</span><span><?php echo e($stage->entreprise->nom ?? '—'); ?></span></div>
    <div class="row"><span class="label">Type</span><span><?php echo e(ucfirst(str_replace('_',' ',$stage->type))); ?></span></div>
    <div class="row"><span class="label">Date début</span><span><?php echo e($stage->date_debut ? \Carbon\Carbon::parse($stage->date_debut)->format('d/m/Y') : '—'); ?></span></div>
    <div class="row"><span class="label">Date fin</span><span><?php echo e($stage->date_fin ? \Carbon\Carbon::parse($stage->date_fin)->format('d/m/Y') : '—'); ?></span></div>
    <?php if($stage->note): ?><div class="row"><span class="label">Note</span><span style="font-family:'JetBrains Mono',monospace;color:var(--cyan);font-size:18px;font-weight:900"><?php echo e($stage->note); ?>/20</span></div><?php endif; ?>

    <?php if($stage->objectifs): ?>
    <div class="section">Objectifs</div>
    <p style="color:var(--muted);font-size:13px;line-height:1.7"><?php echo e($stage->objectifs); ?></p>
    <?php endif; ?>

    <?php if($stage->commentaires): ?>
    <div class="section">Commentaires de l'administration</div>
    <div class="info-box"><?php echo e($stage->commentaires); ?></div>
    <?php endif; ?>

    <?php if($stage->statut === 'en_attente'): ?>
    <div style="margin-top:20px;padding:14px;background:rgba(245,158,11,0.05);border:1px solid rgba(245,158,11,0.2);border-radius:10px;font-size:13px;color:var(--orange)">
      ⏳ Votre demande est en cours d'examen par l'administration. Vous serez notifié dès qu'une décision sera prise.
    </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/etudiant/stage-show.blade.php ENDPATH**/ ?>