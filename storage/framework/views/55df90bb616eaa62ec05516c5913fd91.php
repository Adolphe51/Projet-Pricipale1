<?php $__env->startSection('title','Étudiants'); ?>
<?php $__env->startSection('page-title','👨‍🎓 GESTION DES <span>ÉTUDIANTS</span>'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-head"><div class="card-head-title">Liste des étudiants (<?php echo e($etudiants->total()); ?>)</div><a href="<?php echo e(route('etudiants.create')); ?>" class="btn btn-primary btn-sm">+ Ajouter</a></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Matricule</th><th>Nom</th><th>Filière</th><th>Niveau</th><th>Université</th><th>Stages</th><th>Actions</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $etudiants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><code><?php echo e($e->matricule); ?></code></td>
          <td style="font-weight:600"><?php echo e($e->full_name); ?></td>
          <td style="color:var(--muted)"><?php echo e($e->filiere); ?></td>
          <td><span class="badge badge-info"><?php echo e($e->niveau); ?></span></td>
          <td style="color:var(--muted);font-size:12px"><?php echo e($e->universite); ?></td>
          <td style="font-family:var(--mono)"><?php echo e($e->stages_count); ?></td>
          <td style="display:flex;gap:5px"><a href="<?php echo e(route('etudiants.show',$e->id)); ?>" class="btn btn-ghost btn-sm">👁</a><a href="<?php echo e(route('etudiants.edit',$e->id)); ?>" class="btn btn-ghost btn-sm">✏️</a></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="empty-state">Aucun étudiant</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($etudiants->hasPages()): ?><div style="padding:14px"><?php echo e($etudiants->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/admin/etudiants/index.blade.php ENDPATH**/ ?>