<?php $__env->startSection('title','IPs Bloquées'); ?>
<?php $__env->startSection('page-title','🚫 IPs <span>BLOQUÉES</span>'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-head"><div class="card-head-title">IPs Bloquées (<?php echo e($blocked->total()); ?>)</div></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>IP</th><th>Raison</th><th>Attaques</th><th>Expire</th><th>Type</th><th>Action</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $blocked; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><code style="color:var(--red)"><?php echo e($b->ip_address); ?></code></td>
          <td style="font-size:12px"><?php echo e($b->reason); ?></td>
          <td style="font-family:var(--mono)"><?php echo e($b->attack_count); ?></td>
          <td style="font-size:12px;color:var(--muted)"><?php echo e($b->is_permanent ? '♾️ Permanent' : ($b->blocked_until?->format('d/m/Y H:i') ?? '—')); ?></td>
          <td><span class="badge badge-<?php echo e($b->is_permanent?'danger':'warning'); ?>"><?php echo e($b->is_permanent?'PERMANENT':'TEMPORAIRE'); ?></span></td>
          <td><form method="POST" action="<?php echo e(route('security.unblock')); ?>"><?php echo csrf_field(); ?><input type="hidden" name="ip" value="<?php echo e($b->ip_address); ?>"><button class="btn btn-success btn-sm">✅ Débloquer</button></form></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6" class="empty-state">✅ Aucune IP bloquée</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($blocked->hasPages()): ?><div style="padding:14px"><?php echo e($blocked->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/admin/security/blocked.blade.php ENDPATH**/ ?>