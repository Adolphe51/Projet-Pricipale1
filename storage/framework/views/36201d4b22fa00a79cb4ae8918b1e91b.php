<?php $__env->startSection('title','Scanner'); ?>
<?php $__env->startSection('page-title','🔍 SCANNER DE <span>VULNÉRABILITÉS</span>'); ?>
<?php $__env->startSection('content'); ?>
<div class="g2" style="margin-bottom:20px">
  <div class="card">
    <div class="card-head"><div class="card-head-title">🎯 Lancer un scan</div></div>
    <div class="card-body">
      <form method="POST" action="<?php echo e(route('scanner.scan')); ?>" id="scanForm">
        <?php echo csrf_field(); ?>
        <div class="fg"><label>Cible (URL ou IP)</label><input type="text" name="target" placeholder="exemple.com ou 192.168.1.1" required></div>
        <div class="fg"><label>Type de scan</label>
          <select name="scan_type">
            <option value="full">🔍 Scan Complet</option>
            <option value="dns">📡 DNS</option>
            <option value="ssl">🔐 SSL/TLS</option>
            <option value="web">🌐 Headers HTTP</option>
            <option value="ports">🔌 Ports</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary" id="scanBtn" style="width:100%">⚡ Lancer le scan</button>
      </form>
      <div id="scanProg" style="display:none;margin-top:16px">
        <div style="font-family:var(--mono);font-size:12px;color:var(--cyan);margin-bottom:6px">🔍 Scan en cours... <span id="pct">0</span>%</div>
        <div style="height:6px;background:rgba(255,255,255,0.05);border-radius:3px;overflow:hidden"><div id="pBar" style="width:0%;height:100%;background:var(--cyan);transition:width .5s;border-radius:3px"></div></div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><div class="card-head-title">📊 Scans récents</div><a href="<?php echo e(route('scanner.history')); ?>" class="btn btn-ghost btn-sm">Historique</a></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Cible</th><th>Type</th><th>Risque</th><th>Vulnés</th><th>Action</th></tr></thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $recentScans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><code><?php echo e($scan->target); ?></code></td>
            <td><span class="badge badge-info"><?php echo e(strtoupper($scan->scan_type)); ?></span></td>
            <td><?php if($scan->risk_score): ?><span class="badge badge-<?php echo e($scan->risk_score==='CRITIQUE'?'critical':($scan->risk_score==='ÉLEVÉ'?'high':($scan->risk_score==='MOYEN'?'medium':'success'))); ?>"><?php echo e($scan->risk_score); ?></span><?php else: ?> —<?php endif; ?></td>
            <td style="font-family:var(--mono);color:<?php echo e($scan->vulnerabilities_found>0?'var(--red)':'var(--green)'); ?>"><?php echo e($scan->vulnerabilities_found); ?></td>
            <td><a href="<?php echo e(route('scanner.results',$scan->id)); ?>" class="btn btn-ghost btn-sm">Voir</a></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="empty-state">Aucun scan</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('scanForm').addEventListener('submit',function(){
  document.getElementById('scanBtn').disabled=true;document.getElementById('scanBtn').textContent='⏳ Scan...';
  document.getElementById('scanProg').style.display='block';
  let p=0;const iv=setInterval(()=>{p+=Math.random()*15;if(p>95)p=95;document.getElementById('pct').textContent=Math.round(p);document.getElementById('pBar').style.width=p+'%';if(p>=95)clearInterval(iv);},600);
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/admin/scanner/index.blade.php ENDPATH**/ ?>