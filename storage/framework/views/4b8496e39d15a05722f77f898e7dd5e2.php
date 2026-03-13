<?php $__env->startSection('title','Honeypot'); ?>
<?php $__env->startSection('page-title','🍯 HONEYPOT — <span>LEURRES</span>'); ?>
<?php $__env->startSection('content'); ?>
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat yellow"><div class="stat-icon">🍯</div><div class="stat-val"><?php echo e($stats['total']); ?></div><div class="stat-label">Sessions total</div></div>
  <div class="stat red"><div class="stat-icon">🔴</div><div class="stat-val"><?php echo e($stats['active']); ?></div><div class="stat-label">Actives</div></div>
  <div class="stat orange"><div class="stat-icon">⚔️</div><div class="stat-val"><?php echo e($stats['trapped_attacks']); ?></div><div class="stat-label">Attaques piégées</div></div>
</div>
<div class="card">
  <div class="card-head"><div class="card-head-title">Sessions honeypot récentes</div></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Heure</th><th>IP</th><th>Pays</th><th>Durée</th><th>Statut</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td style="font-family:var(--mono);font-size:10px;color:var(--muted)"><?php echo e($s->created_at->format('d/m H:i')); ?></td>
          <td><code><?php echo e($s->ip_address); ?></code></td>
          <td style="color:var(--muted)"><?php echo e($s->country ?? '—'); ?></td>
          <td style="font-family:var(--mono)"><?php echo e($s->duration_seconds); ?>s</td>
          <td><span class="badge badge-<?php echo e($s->is_active?'danger':'success'); ?>"><?php echo e($s->is_active?'ACTIF':'TERMINÉ'); ?></span></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="empty-state">Aucune session honeypot</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/admin/honeypot/index.blade.php ENDPATH**/ ?>