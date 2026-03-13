<?php $__env->startSection('title','Attaques'); ?>
<?php $__env->startSection('page-title','⚔️ ATTAQUES <span>DÉTECTÉES</span>'); ?>
<?php $__env->startSection('content'); ?>
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat red"><div class="stat-icon">⚔️</div><div class="stat-val"><?php echo e($stats['total']); ?></div><div class="stat-label">Total</div></div>
  <div class="stat orange"><div class="stat-icon">🔥</div><div class="stat-val"><?php echo e($stats['today']); ?></div><div class="stat-label">Aujourd'hui</div></div>
  <div class="stat red"><div class="stat-icon">🚨</div><div class="stat-val"><?php echo e($stats['critical']); ?></div><div class="stat-label">Critiques</div></div>
  <div class="stat cyan"><div class="stat-icon">🛡️</div><div class="stat-val"><?php echo e($stats['blocked']); ?></div><div class="stat-label">Bloquées</div></div>
</div>
<div class="card">
  <div class="card-head">
    <div class="card-head-title">Liste des attaques détectées</div>
    <div style="display:flex;gap:8px">
      <input type="text" id="search" placeholder="🔍 Rechercher IP, type..." style="width:220px" oninput="filterTable(this.value)">
      <form method="POST" action="<?php echo e(route('attacks.clear')); ?>"><?php echo csrf_field(); ?><button class="btn btn-danger btn-sm" onclick="return confirm('Effacer tout ?')">🗑 Tout effacer</button></form>
    </div>
  </div>
  <div class="table-wrap">
    <table id="attacksTable">
      <thead><tr><th>Heure</th><th>IP</th><th>Type</th><th>Pays</th><th>Sévérité</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $attacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td style="font-family:var(--mono);font-size:10px;color:var(--muted)"><?php echo e($a->created_at->format('d/m H:i:s')); ?></td>
          <td><code><?php echo e($a->ip_address); ?></code></td>
          <td><?php echo e($a->type_icon); ?> <?php echo e(str_replace('_',' ',ucfirst($a->type))); ?></td>
          <td style="color:var(--muted)"><?php echo e($a->country ?? '—'); ?></td>
          <td><span class="badge badge-<?php echo e($a->severity); ?>"><?php echo e(strtoupper($a->severity)); ?></span></td>
          <td><span class="badge badge-<?php echo e($a->status==='blocked'?'danger':($a->status==='redirected'?'info':'warning')); ?>"><?php echo e($a->status); ?></span></td>
          <td style="display:flex;gap:6px">
            <a href="<?php echo e(route('attacks.show',$a->id)); ?>" class="btn btn-ghost btn-sm">👁 Voir</a>
            <form method="POST" action="<?php echo e(route('attacks.destroy',$a->id)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger btn-sm">🗑</button></form>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7" class="empty-state">✅ Aucune attaque enregistrée</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($attacks->hasPages()): ?><div style="padding:14px"><?php echo e($attacks->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
function filterTable(q) {
  document.querySelectorAll('#attacksTable tbody tr').forEach(r => {
    r.style.display = r.textContent.toLowerCase().includes(q.toLowerCase()) ? '' : 'none';
  });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/admin/attacks/index.blade.php ENDPATH**/ ?>