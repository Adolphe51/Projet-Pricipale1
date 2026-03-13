<?php $__env->startSection('title','Stages'); ?>
<?php $__env->startSection('page-title','🎓 GESTION DES <span>STAGES</span>'); ?>
<?php $__env->startSection('content'); ?>
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat cyan"><div class="stat-icon">📋</div><div class="stat-val"><?php echo e($stats['total']); ?></div><div class="stat-label">Total</div></div>
  <div class="stat yellow"><div class="stat-icon">⏳</div><div class="stat-val"><?php echo e($stats['en_attente']); ?></div><div class="stat-label">En attente</div></div>
  <div class="stat green"><div class="stat-icon">▶️</div><div class="stat-val"><?php echo e($stats['en_cours']); ?></div><div class="stat-label">En cours</div></div>
  <div class="stat orange"><div class="stat-icon">✅</div><div class="stat-val"><?php echo e($stats['termines']); ?></div><div class="stat-label">Terminés</div></div>
</div>
<div class="card">
  <div class="card-head">
    <div class="card-head-title">Liste des stages</div>
    <div style="display:flex;gap:8px">
      <input type="text" placeholder="🔍 Rechercher..." style="width:220px" oninput="filterTable(this.value)" id="search">
      <a href="<?php echo e(route('stages.create')); ?>" class="btn btn-primary btn-sm">+ Nouveau</a>
    </div>
  </div>
  <div class="table-wrap">
    <table id="stTable">
      <thead><tr><th>Réf.</th><th>Étudiant</th><th>Entreprise</th><th>Type</th><th>Période</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><code><?php echo e($s->reference); ?></code></td>
          <td style="font-weight:600"><?php echo e($s->etudiant->full_name ?? '—'); ?><div style="font-size:11px;color:var(--muted)"><?php echo e($s->etudiant->filiere ?? ''); ?></div></td>
          <td style="color:var(--muted)"><?php echo e($s->entreprise->nom ?? '—'); ?></td>
          <td><span class="badge badge-info"><?php echo e(ucfirst(str_replace('_',' ',$s->type))); ?></span></td>
          <td style="font-size:11px;color:var(--muted)"><?php echo e($s->date_debut?->format('d/m/Y') ?? '—'); ?><br>→ <?php echo e($s->date_fin?->format('d/m/Y') ?? '—'); ?></td>
          <td><span class="badge badge-<?php echo e($s->statut_color); ?>"><?php echo e(ucfirst($s->statut)); ?></span></td>
          <td style="display:flex;gap:5px">
            <a href="<?php echo e(route('stages.show',$s->id)); ?>" class="btn btn-ghost btn-sm">👁</a>
            <a href="<?php echo e(route('stages.edit',$s->id)); ?>" class="btn btn-ghost btn-sm">✏️</a>
            <?php if($s->statut==='en_attente'): ?>
            <form method="POST" action="<?php echo e(route('stages.valider',$s->id)); ?>"><?php echo csrf_field(); ?><button class="btn btn-success btn-sm" onclick="return confirm('Valider ?')">✅</button></form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="empty-state">Aucun stage</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($stages->hasPages()): ?><div style="padding:14px"><?php echo e($stages->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>function filterTable(q){document.querySelectorAll('#stTable tbody tr').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(q.toLowerCase())?'':'none';});}</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/admin/stages/index.blade.php ENDPATH**/ ?>