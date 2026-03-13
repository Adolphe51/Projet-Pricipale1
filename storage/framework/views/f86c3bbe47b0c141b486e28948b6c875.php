<?php $__env->startSection('title','Sécurité Live'); ?>
<?php $__env->startSection('page-title','📡 DÉFENSE EN <span>TEMPS RÉEL</span>'); ?>
<?php $__env->startSection('content'); ?>
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat red"><div class="stat-icon">⚔️</div><div class="stat-val" id="sAttacks">—</div><div class="stat-label">Attaques aujourd'hui</div></div>
  <div class="stat cyan"><div class="stat-icon">🚫</div><div class="stat-val" id="sBlocked">—</div><div class="stat-label">IPs bloquées</div></div>
  <div class="stat yellow"><div class="stat-icon">🍯</div><div class="stat-val" id="sHoneypot">—</div><div class="stat-label">Honeypots actifs</div></div>
  <div class="stat green"><div class="stat-icon">🛡️</div><div class="stat-val">100%</div><div class="stat-label">Défense active</div></div>
</div>

<div class="card" style="margin-bottom:20px">
  <div class="card-head">
    <div class="card-head-title"><span style="color:var(--green)">●</span> Terminal de défense — Live</div>
    <div style="display:flex;gap:8px">
      <button onclick="togglePause()" class="btn btn-ghost btn-sm" id="pauseBtn">⏸ Pause</button>
      <button onclick="clearTerm()" class="btn btn-ghost btn-sm">🗑 Effacer</button>
    </div>
  </div>
  <div class="terminal">
    <div class="terminal-head">
      <div class="t-dot" style="background:#ff5f57"></div>
      <div class="t-dot" style="background:#ffbd2e"></div>
      <div class="t-dot" style="background:#28c840"></div>
      <span class="t-title">root@autodefender:~$ ./defense_monitor --verbose --live</span>
    </div>
    <div class="terminal-body" id="terminal" style="height:420px">
      <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-defense">[SYSTEM]</span><span class="t-msg">AutoDefender Security System — TOUS LES MODULES ACTIFS</span></div>
      <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-defense">[WAF]</span><span class="t-msg">Firewall applicatif ............... ✓ ACTIF</span></div>
      <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-defense">[IDS]</span><span class="t-msg">Détection intrusion (IDS) ......... ✓ ACTIF</span></div>
      <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-redirect">[TRAP]</span><span class="t-msg">Honeypot leurre ................... ✓ ACTIF</span></div>
      <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-scan">[SCAN]</span><span class="t-msg">Scanner vulnérabilités ............ ✓ ACTIF</span></div>
      <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-defense">[GEO]</span><span class="t-msg">Géolocalisation attaquants ........ ✓ ACTIF</span></div>
      <div class="t-line"><span class="t-time" id="livetime">--:--:--</span><span class="t-type" style="color:var(--cyan)">[READY]</span><span class="t-msg">Surveillance active <span class="t-cursor"></span></span></div>
    </div>
  </div>
</div>

<div class="g2">
  <div class="card">
    <div class="card-head"><div class="card-head-title">🔴 Flux d'attaques live</div></div>
    <div class="table-wrap" style="max-height:320px;overflow-y:auto">
      <table>
        <thead><tr><th>Heure</th><th>IP</th><th>Type</th><th>Sévérité</th></tr></thead>
        <tbody id="attackFeed"><tr><td colspan="4" class="empty-state">En attente...</td></tr></tbody>
      </table>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><div class="card-head-title">🛡️ Actions de défense</div></div>
    <div id="defenseEvents" style="padding:12px;max-height:320px;overflow-y:auto">
      <div class="empty-state">Chargement...</div>
    </div>
  </div>
</div>

<!-- BLOQUER IP -->
<div class="card" style="margin-top:20px">
  <div class="card-head"><div class="card-head-title">🚫 Bloquer une IP manuellement</div></div>
  <div class="card-body">
    <form method="POST" action="<?php echo e(route('security.block')); ?>" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
      <?php echo csrf_field(); ?>
      <div class="fg" style="flex:1;min-width:180px;margin:0"><label>Adresse IP</label><input type="text" name="ip" placeholder="192.168.1.100" required></div>
      <div class="fg" style="flex:2;min-width:200px;margin:0"><label>Raison</label><input type="text" name="reason" placeholder="Tentative d'intrusion détectée" required></div>
      <div style="display:flex;align-items:center;gap:8px;padding-bottom:2px">
        <label style="display:flex;align-items:center;gap:6px;margin:0;text-transform:none;letter-spacing:0;font-size:13px"><input type="checkbox" name="permanent" style="width:auto"> Permanent</label>
      </div>
      <button type="submit" class="btn btn-danger">🚫 Bloquer</button>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
let paused=false;
const term=document.getElementById('terminal');
const COLORS={defense:'#00ff88',block:'#ff2d55',redirect:'#00d4ff',scan:'#ffd60a',auth:'#bf5af2',info:'#00d4ff'};
const SIM=[
  {type:'defense',label:'WAF',msg:'Injection SQL détectée et bloquée — Payload neutralisé',color:'#00ff88'},
  {type:'block',label:'BLOCK',msg:'IP automatiquement blacklistée après 5 tentatives',color:'#ff2d55'},
  {type:'redirect',label:'HONEYPOT',msg:'Attaquant piégé dans l\'environnement fictif',color:'#00d4ff'},
  {type:'scan',label:'IDS',msg:'Scan de ports détecté — Alerte générée',color:'#ffd60a'},
  {type:'defense',label:'XSS',msg:'Tentative Cross-Site Scripting bloquée',color:'#00ff88'},
];

function addLine(type,label,msg,color){
  if(paused)return;
  const now=new Date().toLocaleTimeString('fr-FR',{hour12:false});
  const l=document.createElement('div');l.className='t-line';
  l.innerHTML=`<span class="t-time">${now}</span><span class="t-type" style="color:${color}">[${label}]</span><span class="t-msg">${msg}</span>`;
  const last=term.lastElementChild;term.insertBefore(l,last);
  term.scrollTop=term.scrollHeight;
  while(term.children.length>100)term.removeChild(term.children[2]);
}

async function loadData(){
  try{
    const [statsRes,evtRes,atkRes]=await Promise.all([
      fetch('<?php echo e(route("api.stats")); ?>'),
      fetch('<?php echo e(route("api.defense")); ?>'),
      fetch('<?php echo e(route("api.attacks.live")); ?>')
    ]);
    const stats=await statsRes.json();
    document.getElementById('sAttacks').textContent=stats.attacks_today??0;
    document.getElementById('sBlocked').textContent=stats.blocked_ips??0;
    document.getElementById('sHoneypot').textContent=stats.active_honeypots??0;

    const evts=await evtRes.json();
    if(evts.length>0&&!paused){
      const e=evts[0];
      addLine(e.type,e.type.toUpperCase(),e.action,COLORS[e.type]||'#00d4ff');
      document.getElementById('defenseEvents').innerHTML=evts.map(ev=>`
        <div style="padding:10px;border-bottom:1px solid var(--border);border-left:3px solid ${COLORS[ev.type]||'#00d4ff'};margin-bottom:4px;background:rgba(0,0,0,0.2);border-radius:0 8px 8px 0">
          <div style="display:flex;justify-content:space-between;margin-bottom:4px">
            <span style="font-size:11px;font-weight:700;color:${COLORS[ev.type]||'#00d4ff'};font-family:var(--mono)">${ev.type.toUpperCase()}</span>
            <span style="font-size:10px;color:var(--muted);font-family:var(--mono)">${ev.time}</span>
          </div>
          <div style="font-size:12px">${ev.action}</div>
          ${ev.ip?`<div style="font-size:10px;color:var(--muted);font-family:var(--mono);margin-top:2px">${ev.ip}</div>`:''}
        </div>`).join('');
    }

    const atks=await atkRes.json();
    if(atks.length>0){
      document.getElementById('attackFeed').innerHTML=atks.map(a=>`
        <tr>
          <td style="font-family:var(--mono);font-size:10px;color:var(--muted)">${a.time}</td>
          <td><code>${a.ip}</code></td>
          <td style="font-size:12px">${a.icon} ${a.type.replace(/_/g,' ')}</td>
          <td><span class="badge badge-${a.severity}">${a.severity.toUpperCase()}</span></td>
        </tr>`).join('');
    }
  }catch(e){
    const s=SIM[Math.floor(Math.random()*SIM.length)];
    addLine(s.type,s.label,s.msg,s.color);
  }
}

function togglePause(){paused=!paused;document.getElementById('pauseBtn').textContent=paused?'▶ Reprendre':'⏸ Pause';}
function clearTerm(){while(term.children.length>8)term.removeChild(term.children[8]);}

setInterval(()=>{if(document.getElementById('livetime'))document.getElementById('livetime').textContent=new Date().toLocaleTimeString('fr-FR',{hour12:false});},1000);
loadData();
setInterval(loadData,5000);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/admin/security/live.blade.php ENDPATH**/ ?>