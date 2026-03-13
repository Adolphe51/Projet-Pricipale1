<?php $__env->startSection('title','Cyber Défense'); ?>
<?php $__env->startSection('page-title','🎯 CENTRE DE <span>CYBER DÉFENSE</span>'); ?>
<?php $__env->startPush('styles'); ?>
<style>
.defense-badge{display:inline-flex;align-items:center;gap:10px;padding:9px 22px;border-radius:30px;font-family:var(--mono);font-size:12px;font-weight:900;letter-spacing:2px}
.dl-NORMAL{background:rgba(0,255,136,.1);color:var(--green);border:2px solid var(--green)}
.dl-MOYEN{background:rgba(255,214,10,.1);color:var(--yellow);border:2px solid var(--yellow)}
.dl-ÉLEVÉ{background:rgba(255,149,0,.1);color:var(--orange);border:2px solid var(--orange);animation:glowO 1.5s infinite}
.dl-CRITIQUE{background:rgba(255,45,85,.15);color:var(--red);border:2px solid var(--red);animation:glowR .7s infinite}
@keyframes glowO{0%,100%{box-shadow:none}50%{box-shadow:0 0 20px rgba(255,149,0,.5)}}
@keyframes glowR{0%,100%{box-shadow:none}50%{box-shadow:0 0 30px rgba(255,45,85,.7)}}
#worldMap{width:100%;height:420px;background:#000;border-radius:12px;overflow:hidden;position:relative;border:1px solid var(--border)}
.map-bg{position:absolute;inset:0;background:radial-gradient(ellipse at 54% 52%,rgba(0,255,136,.07) 0%,transparent 40%),radial-gradient(ellipse at center,#05101e 0%,#020810 100%)}
.map-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(0,212,255,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(0,212,255,.04) 1px,transparent 1px);background-size:40px 40px}
.map-svg{position:absolute;inset:0;width:100%;height:100%;opacity:.12}
.map-target{position:absolute;width:14px;height:14px;border:2px solid var(--green);border-radius:50%;transform:translate(-50%,-50%);box-shadow:0 0 20px var(--green);left:54.4%;top:51.8%;z-index:5}
.map-target::after{content:'🇧🇯 BÉNIN';position:absolute;top:18px;left:50%;transform:translateX(-50%);font-size:9px;color:var(--green);font-family:var(--mono);white-space:nowrap;letter-spacing:2px;font-weight:700}
.map-target::before{content:'';position:absolute;inset:-8px;border-radius:50%;border:1px solid rgba(0,255,136,.3);animation:tRing 2s ease-out infinite}
@keyframes tRing{0%{transform:scale(1);opacity:.5}100%{transform:scale(2.5);opacity:0}}
.atk-dot{position:absolute;width:10px;height:10px;border-radius:50%;transform:translate(-50%,-50%);cursor:pointer;z-index:10;transition:transform .2s}
.atk-dot:hover{transform:translate(-50%,-50%) scale(1.8)}
.atk-dot::before{content:'';position:absolute;inset:-4px;border-radius:50%;animation:dRipple 2s ease-out infinite}
.atk-dot.critical{background:var(--red)}.atk-dot.critical::before{background:rgba(255,45,85,.4)}
.atk-dot.high{background:var(--orange)}.atk-dot.high::before{background:rgba(255,149,0,.4)}
.atk-dot.medium{background:var(--yellow)}.atk-dot.medium::before{background:rgba(255,214,10,.4)}
.atk-dot.low{background:var(--cyan)}.atk-dot.low::before{background:rgba(0,212,255,.4)}
@keyframes dRipple{0%{transform:scale(1);opacity:.7}100%{transform:scale(3.5);opacity:0}}
.map-tt{position:absolute;z-index:100;pointer-events:none;background:rgba(5,10,20,.97);border:1px solid var(--cyan);border-radius:10px;padding:10px 14px;font-size:12px;white-space:nowrap;box-shadow:0 8px 25px rgba(0,0,0,.6);display:none}
.sim-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:7px}
.sim-btn{padding:10px 6px;border-radius:10px;border:1px solid;cursor:pointer;transition:all .2s;text-align:center;display:flex;flex-direction:column;align-items:center;gap:3px;background:rgba(0,0,0,.3)}
.sim-btn:hover{transform:translateY(-2px);filter:brightness(1.3)}
.sim-btn.c{border-color:rgba(255,45,85,.4);color:var(--red)}
.sim-btn.h{border-color:rgba(255,149,0,.4);color:var(--orange)}
.sim-btn.m{border-color:rgba(255,214,10,.4);color:var(--yellow)}
.sim-btn .si{font-size:20px}.sim-btn .sl{font-size:9px;font-family:var(--mono);font-weight:700;letter-spacing:.5px}
.cm-btn{width:100%;padding:11px 14px;background:rgba(0,0,0,.25);border:1px solid var(--border);border-radius:10px;color:var(--text);text-align:left;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:12px;font-size:12px;font-weight:600;margin-bottom:7px}
.cm-btn:hover{background:rgba(0,212,255,.05);border-color:var(--cyan)}
.cm-btn.rd:hover{background:rgba(255,45,85,.08);border-color:var(--red)}
.cm-btn.or:hover{background:rgba(255,149,0,.08);border-color:var(--orange)}
.cm-btn.gn:hover{background:rgba(0,255,136,.08);border-color:var(--green)}
.cm-ico{font-size:22px;flex-shrink:0}.cm-t{font-weight:900;font-size:12px}.cm-s{font-size:10px;color:var(--muted);font-weight:400;margin-top:1px}
.feed-item{padding:10px 12px;border-left:3px solid;background:rgba(0,0,0,.25);border-radius:0 8px 8px 0;margin-bottom:5px;animation:fSlide .3s ease}
@keyframes fSlide{from{transform:translateX(-15px);opacity:0}to{transform:translateX(0);opacity:1}}
.feed-item.critical{border-color:var(--red)}.feed-item.high{border-color:var(--orange)}.feed-item.medium{border-color:var(--yellow)}.feed-item.low{border-color:var(--cyan)}
.alarm-panel{background:rgba(255,45,85,.06);border:1px solid rgba(255,45,85,.2);border-radius:14px;padding:18px;margin-bottom:16px}
.vol-slider{-webkit-appearance:none;width:100%;height:6px;border-radius:3px;outline:none;cursor:pointer;background:linear-gradient(to right,var(--red) 0%,var(--red) var(--pct,80%),rgba(255,255,255,.1) var(--pct,80%))}
.vol-slider::-webkit-slider-thumb{-webkit-appearance:none;width:18px;height:18px;border-radius:50%;background:var(--red);box-shadow:0 0 10px rgba(255,45,85,.6);cursor:pointer}
.trap-item{display:flex;align-items:center;justify-content:space-between;padding:8px 12px;border-radius:8px;background:rgba(0,0,0,.2);border:1px solid var(--border);margin-bottom:6px;font-size:12px}
.trap-url{font-family:var(--mono);color:var(--cyan)}
.quick-panel{position:fixed;bottom:24px;left:280px;z-index:9990;background:var(--card);border:1px solid var(--cyan);border-radius:16px;padding:20px;width:380px;box-shadow:0 20px 60px rgba(0,0,0,.7);animation:qUp .3s cubic-bezier(.34,1.56,.64,1)}
@keyframes qUp{from{transform:translateY(30px);opacity:0}to{transform:translateY(0);opacity:1}}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:24px">
  <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
    <div class="defense-badge dl-<?php echo e($stats['defense_level']); ?>" id="defBadge">● NIVEAU: <span id="defText"><?php echo e($stats['defense_level']); ?></span></div>
    <div style="font-size:11px;color:var(--muted);font-family:var(--mono)" id="defTime">Mis à jour: --:--:--</div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <button onclick="simRandom('critical')" class="btn btn-danger">💥 Simuler Critique</button>
    <button onclick="simRandom('high')" class="btn btn-orange">⚡ Simuler Élevé</button>
    <button onclick="simRandom('medium')" class="btn btn-ghost">🔍 Simuler Moyen</button>
    <a href="<?php echo e(route('attacks.index')); ?>" class="btn btn-ghost">📋 Historique</a>
  </div>
</div>

<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat red"><div class="stat-icon">⚔️</div><div class="stat-val" id="stTotal"><?php echo e($stats['total_attacks']); ?></div><div class="stat-label">Total attaques</div></div>
  <div class="stat orange"><div class="stat-icon">🔥</div><div class="stat-val" id="stToday"><?php echo e($stats['attacks_today']); ?></div><div class="stat-label">Aujourd'hui</div></div>
  <div class="stat red"><div class="stat-icon">🚨</div><div class="stat-val" id="stCrit"><?php echo e($stats['critical_today']); ?></div><div class="stat-label">Critiques</div></div>
  <div class="stat cyan"><div class="stat-icon">🚫</div><div class="stat-val" id="stBlk"><?php echo e($stats['blocked_ips']); ?></div><div class="stat-label">IPs bloquées</div></div>
  <div class="stat yellow"><div class="stat-icon">🍯</div><div class="stat-val" id="stHp"><?php echo e($stats['honeypot_active']); ?></div><div class="stat-label">Honeypots actifs</div></div>
  <div class="stat green"><div class="stat-icon">⚡</div><div class="stat-val" id="st5m">0</div><div class="stat-label">5 dernières min</div></div>
</div>

<div class="g2" style="margin-bottom:20px">
  <div class="card">
    <div class="card-head">
      <div class="card-head-title">🌍 Géolocalisation Attaquants — Temps Réel</div>
      <div style="display:flex;gap:8px;align-items:center">
        <span style="font-size:10px;color:var(--muted);font-family:var(--mono)" id="mapCnt">0 pts</span>
        <button onclick="clearMap()" class="btn btn-ghost btn-sm">🗑</button>
      </div>
    </div>
    <div id="worldMap">
      <div class="map-bg"></div>
      <div class="map-grid"></div>
      <svg class="map-svg" viewBox="0 0 1000 500" preserveAspectRatio="none">
        <path d="M440,120 L510,110 L530,130 L520,160 L490,170 L460,160 Z" fill="rgba(0,212,255,.35)"/>
        <path d="M460,190 L520,185 L540,220 L535,300 L510,330 L480,320 L455,280 L450,240 Z" fill="rgba(0,212,255,.35)"/>
        <path d="M150,100 L270,95 L290,150 L260,200 L200,210 L140,180 Z" fill="rgba(0,212,255,.35)"/>
        <path d="M210,230 L280,225 L300,280 L285,360 L250,380 L215,360 L200,300 Z" fill="rgba(0,212,255,.35)"/>
        <path d="M540,100 L750,90 L780,150 L760,200 L680,210 L600,200 L550,170 Z" fill="rgba(0,212,255,.35)"/>
        <path d="M720,270 L800,265 L820,310 L790,340 L730,335 L710,305 Z" fill="rgba(0,212,255,.35)"/>
      </svg>
      <svg id="atkLines" style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none"></svg>
      <div id="atkDots"></div>
      <div class="map-target"></div>
      <div class="map-tt" id="mapTT"></div>
      <div style="position:absolute;bottom:12px;left:12px;display:flex;gap:10px;z-index:20">
        <?php $__currentLoopData = ['critical'=>['var(--red)','CRITIQUE'],'high'=>['var(--orange)','ÉLEVÉ'],'medium'=>['var(--yellow)','MOYEN'],'low'=>['var(--cyan)','FAIBLE']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sev=>[$col,$lbl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="display:flex;align-items:center;gap:4px;font-size:9px;font-family:var(--mono);color:<?php echo e($col); ?>">
          <div style="width:7px;height:7px;background:<?php echo e($col); ?>;border-radius:50%"></div><?php echo e($lbl); ?>

        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:16px">
    <div class="alarm-panel">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
        <div style="font-size:14px;font-weight:900;display:flex;align-items:center;gap:8px">
          🔔 Alarme Sonore <span id="almBadge" class="badge badge-danger" style="font-size:9px;opacity:.5">OFF</span>
        </div>
        <button onclick="toggleAlarm()" id="almBtn" style="padding:9px 18px;border-radius:10px;border:1px solid rgba(255,45,85,.3);cursor:pointer;font-weight:900;font-size:12px;font-family:var(--mono);background:rgba(255,45,85,.15);color:var(--red);transition:all .3s">🔕 ACTIVER</button>
      </div>
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:7px">
          <label style="font-size:10px;color:var(--muted);font-family:var(--mono);text-transform:uppercase;letter-spacing:1px;margin:0">🔊 Volume</label>
          <span id="volPct" style="font-family:var(--mono);font-size:13px;font-weight:900;color:var(--red)">80%</span>
        </div>
        <input type="range" class="vol-slider" id="volSlider" min="0" max="100" value="80" oninput="updateVol(this.value)" style="--pct:80%">
        <div style="display:flex;justify-content:space-between;font-size:9px;color:var(--muted);font-family:var(--mono);margin-top:3px"><span>🔇</span><span>📢 MAX</span></div>
      </div>
      <div style="display:flex;gap:8px">
        <button onclick="testAlarm()" class="btn btn-ghost btn-sm" style="flex:1">🔊 Tester</button>
        <button onclick="acknowledgeAlarm()" class="btn btn-success btn-sm" style="flex:1">✅ Acquitter</button>
      </div>
      <div style="font-size:10px;color:var(--muted);font-family:var(--mono);margin-top:8px;text-align:center">Auto-déclenche sur attaque CRITIQUE</div>
    </div>

    <div class="card" style="flex:1">
      <div class="card-head">
        <div class="card-head-title">🍯 Honeypot — Pièges Actifs</div>
        <span class="badge badge-success" id="hpBadge"><?php echo e($stats['honeypot_active']); ?> actifs</span>
      </div>
      <div class="card-body" style="padding:10px">
        <?php
          $trapUrls=['/admin','/wp-admin','/.env','/phpmyadmin','/shell.php','/config.php','/backup.zip','/xmlrpc.php'];
          $trapHits=\App\Models\Attack::where('honeypot_triggered',true)->selectRaw('url,COUNT(*) as cnt')->groupBy('url')->get()->pluck('cnt','url')->toArray();
        ?>
        <?php $__currentLoopData = $trapUrls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $cnt=$trapHits[$tu]??0; ?>
        <div class="trap-item">
          <span class="trap-url"><?php echo e($tu); ?></span>
          <?php if($cnt>0): ?><span class="badge badge-danger"><?php echo e($cnt); ?></span>
          <?php else: ?><span class="badge badge-success">✓ Actif</span><?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</div>

<div class="g2" style="margin-bottom:20px">
  <div class="card">
    <div class="card-head"><div class="card-head-title">🎮 Simulateur d'Attaques Interactif</div></div>
    <div class="card-body">
      <div class="sim-grid" style="margin-bottom:12px">
        <?php
          $sims=[['sql_injection','🗄️','SQL Inject','c','critical'],['xss','⚡','XSS','h','high'],['brute_force','🔨','Brute Force','h','high'],['ddos','💥','DDoS','c','critical'],['ransomware','🔒','Ransomware','c','critical'],['port_scan','🔍','Port Scan','m','medium'],['path_traversal','📁','Path Trav.','h','high'],['command_injection','💻','Cmd Inject','c','critical'],['phishing','🎣','Phishing','m','medium'],['mitm','🕵️','MITM','h','high'],['lfi_rfi','📂','LFI/RFI','h','high'],['honeypot_probe','🍯','Honeypot','m','medium'],['port_scan','🔌','Scan Nmap','m','medium'],['ddos','🌊','Flood','c','critical'],['sql_injection','🧬','SQLi Mass','c','critical']];
        ?>
        <?php $__currentLoopData = $sims; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button class="sim-btn <?php echo e($s[3]); ?>" onclick="simAttack('<?php echo e($s[0]); ?>','<?php echo e($s[4]); ?>')">
          <span class="si"><?php echo e($s[1]); ?></span><span class="sl"><?php echo e($s[2]); ?></span>
        </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <div style="display:flex;gap:8px;align-items:center">
        <button onclick="startAutoSim()" id="autoBtn" class="btn btn-ghost" style="flex:1;font-size:12px">▶ Auto-simulation</button>
        <button onclick="stopAutoSim()" class="btn btn-danger" style="flex:1;font-size:12px">⏹ Stop</button>
        <select id="simInt" style="width:auto;padding:8px;font-size:12px">
          <option value="2000">2s</option><option value="5000" selected>5s</option><option value="10000">10s</option>
        </select>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head">
      <div class="card-head-title">🛡️ Contre-Mesures de Défense</div>
      <span class="badge badge-success" id="cmBadge">Normal</span>
    </div>
    <div class="card-body" style="padding:12px">
      <button class="cm-btn rd" onclick="applyCountermeasure('lockdown')"><span class="cm-ico">🔒</span><div><div class="cm-t">MODE LOCKDOWN TOTAL</div><div class="cm-s">Bloquer toutes connexions suspectes</div></div></button>
      <button class="cm-btn" onclick="applyCountermeasure('honeypot_all')"><span class="cm-ico">🍯</span><div><div class="cm-t">HONEYPOT GLOBAL</div><div class="cm-s">Rediriger tous attaquants vers le leurre</div></div></button>
      <button class="cm-btn or" onclick="applyCountermeasure('geo_block')"><span class="cm-ico">🌍</span><div><div class="cm-t">GÉO-BLOCAGE PAYS</div><div class="cm-s">Bloquer CN, RU, KP, IR, NG...</div></div></button>
      <button class="cm-btn" onclick="applyCountermeasure('rate_limit')"><span class="cm-ico">⚡</span><div><div class="cm-t">RATE LIMITING RENFORCÉ</div><div class="cm-s">Max 5 requêtes/minute par IP</div></div></button>
      <button class="cm-btn" onclick="applyCountermeasure('tarpit')"><span class="cm-ico">🐌</span><div><div class="cm-t">TARPIT ANTI-SCAN</div><div class="cm-s">Ralentir les scanners automatiquement</div></div></button>
      <button class="cm-btn gn" onclick="applyCountermeasure('reset_normal')"><span class="cm-ico">✅</span><div><div class="cm-t">RETOUR MODE NORMAL</div><div class="cm-s">Désactiver les contre-mesures d'urgence</div></div></button>
    </div>
  </div>
</div>

<div class="g2">
  <div class="card">
    <div class="card-head">
      <div class="card-head-title"><span style="color:var(--green);animation:livePulse 2s infinite">●</span> Terminal Défense Interactif</div>
      <div style="display:flex;gap:6px">
        <button onclick="tPaused=!tPaused;this.textContent=tPaused?'▶ Reprendre':'⏸ Pause'" class="btn btn-ghost btn-sm">⏸ Pause</button>
        <button onclick="clearTerm()" class="btn btn-ghost btn-sm">🗑</button>
        <button onclick="exportTerm()" class="btn btn-ghost btn-sm">📥</button>
      </div>
    </div>
    <div class="terminal">
      <div class="terminal-head">
        <div class="t-dot" style="background:#ff5f57"></div>
        <div class="t-dot" style="background:#ffbd2e"></div>
        <div class="t-dot" style="background:#28c840"></div>
        <span class="t-title">root@autodefender:~$ ./defense --all --alarm --geo --honeypot</span>
      </div>
      <div class="terminal-body" id="mainTerm" style="height:420px">
        <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type" style="color:#00ff88">[SYSTEM]</span><span class="t-msg"> AUTODEFENDER CYBER DEFENSE CENTER v3 — TOUS SYSTÈMES ACTIFS</span></div>
        <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-defense">[WAF]</span><span class="t-msg"> Firewall Applicatif .......... ✓ ACTIF</span></div>
        <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-defense">[IDS]</span><span class="t-msg"> Détection Intrusion ......... ✓ ACTIF</span></div>
        <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-redirect">[HONEY]</span><span class="t-msg"> Honeypot 8 pièges ........... ✓ ACTIF</span></div>
        <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-scan">[GEO]</span><span class="t-msg"> Géolocalisation temps réel .. ✓ ACTIF</span></div>
        <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type t-alarm">[ALARM]</span><span class="t-msg"> Système alarme sonore ....... ✓ PRÊT</span></div>
        <div class="t-line"><span class="t-time"><?php echo e(now()->format('H:i:s')); ?></span><span class="t-type" style="color:var(--cyan)">[READY]</span><span class="t-msg"> Surveillance active <span class="t-cursor"></span></span></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head">
      <div class="card-head-title" style="color:var(--red)">🔴 Flux Attaques Temps Réel</div>
      <div style="display:flex;align-items:center;gap:8px">
        <span id="fdBadge" class="badge badge-danger" style="font-size:9px">0</span>
        <button onclick="clearFeed()" class="btn btn-ghost btn-sm">🗑</button>
      </div>
    </div>
    <div id="atkFeed" style="padding:10px;height:430px;overflow-y:auto">
      <div style="text-align:center;color:var(--muted);padding:60px 20px">
        <div style="font-size:40px;margin-bottom:12px">📡</div>
        <div>Surveillance active...</div>
        <div style="font-size:11px;margin-top:8px;font-family:var(--mono)">Simulez une attaque pour tester</div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
const CSRF={};CSRF.t=document.querySelector('meta[name="csrf-token"]')?.content;
const URL2={sim:'<?php echo e(route("cyber.simulate")); ?>',def:'<?php echo e(route("cyber.defend")); ?>',sts:'<?php echo e(route("cyber.status")); ?>',liv:'<?php echo e(route("cyber.attacks.live")); ?>',map:'<?php echo e(route("cyber.map")); ?>',alm:'<?php echo e(route("cyber.alarm.toggle")); ?>',vol:'<?php echo e(route("cyber.alarm.volume")); ?>',cm:'<?php echo e(route("cyber.countermeasure")); ?>',ack:'<?php echo e(route("cyber.alerts.ack")); ?>'};
let alarmOn=<?php echo e($stats['alarm_active']?'true':'false'); ?>;let alarmVol=<?php echo e($stats['alarm_volume']); ?>;
let audioCtx=null;let alarmNodes=[];let tPaused=false;let autoTimer=null;let mapDots=[];let lastId=0;let feedCnt=0;let autoRunning=false;
const term=document.getElementById('mainTerm');
const feed=document.getElementById('atkFeed');
const SC={defense:'#00ff88',block:'#ff2d55',redirect:'#00d4ff',scan:'#ffd60a',auth:'#bf5af2',alarm:'#ff2d55',sim:'#ff9500',honeypot:'#ffd60a'};
const SC2={critical:'#ff2d55',high:'#ff9500',medium:'#ffd60a',low:'#00d4ff'};

function tLog(type,lbl,msg){
  if(tPaused)return;
  const t=new Date().toLocaleTimeString('fr-FR',{hour12:false});
  const l=document.createElement('div');l.className='t-line';
  l.innerHTML=`<span class="t-time">${t}</span><span class="t-type" style="color:${SC[type]||'#00d4ff'};font-weight:700">[${lbl}]</span><span class="t-msg"> ${msg}</span>`;
  const last=term.lastElementChild;term.insertBefore(l,last);
  term.scrollTop=term.scrollHeight;
  while(term.children.length>150)term.removeChild(term.children[3]);
}
function clearTerm(){while(term.children.length>4)term.removeChild(term.children[4]);}
function exportTerm(){const t=[...term.querySelectorAll('.t-line')].map(l=>l.textContent).join('\n');const a=document.createElement('a');a.href='data:text/plain;charset=utf-8,'+encodeURIComponent(t);a.download='ad_log_'+Date.now()+'.txt';a.click();}

function initAudio(){if(!audioCtx){audioCtx=new(window.AudioContext||window.webkitAudioContext)();}if(audioCtx.state==='suspended')audioCtx.resume();}
function stopAlarm(){alarmNodes.forEach(n=>{try{n.stop();}catch(e){}});alarmNodes=[];}
function playAlarm(){
  if(!alarmOn)return;initAudio();stopAlarm();
  const vol=(alarmVol/100);let t=audioCtx.currentTime;
  const loop=()=>{
    if(!alarmOn)return;
    [[440,1100,0],[1100,440,.45]].forEach(([f1,f2,off])=>{
      const o=audioCtx.createOscillator();const g=audioCtx.createGain();
      o.connect(g);g.connect(audioCtx.destination);
      o.type='sawtooth';o.frequency.setValueAtTime(f1,t+off);o.frequency.linearRampToValueAtTime(f2,t+off+0.4);
      g.gain.setValueAtTime(0,t+off);g.gain.linearRampToValueAtTime(vol*.6,t+off+.05);g.gain.linearRampToValueAtTime(vol*.6,t+off+.35);g.gain.linearRampToValueAtTime(0,t+off+.4);
      o.start(t+off);o.stop(t+off+.4);alarmNodes.push(o);
    });
    t+=1.1;if(alarmOn)setTimeout(loop,900);
  };
  loop();
}
function testAlarm(){
  initAudio();
  const o=audioCtx.createOscillator();const g=audioCtx.createGain();
  o.connect(g);g.connect(audioCtx.destination);
  o.type='sine';o.frequency.setValueAtTime(880,audioCtx.currentTime);
  g.gain.setValueAtTime(alarmVol/100*.5,audioCtx.currentTime);g.gain.linearRampToValueAtTime(0,audioCtx.currentTime+.6);
  o.start(audioCtx.currentTime);o.stop(audioCtx.currentTime+.6);
  tLog('alarm','TEST','🔊 Test alarme — Volume: '+alarmVol+'%');
}
async function toggleAlarm(){
  initAudio();
  try{const r=await fetch(URL2.alm,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF.t}});const d=await r.json();alarmOn=d.alarm_active;}
  catch(e){alarmOn=!alarmOn;}
  updateAlarmUI();
  if(alarmOn){playAlarm();tLog('alarm','ALARM','🚨 ALARME ACTIVÉE par l\'administrateur');}
  else{stopAlarm();tLog('alarm','ALARM','🔕 Alarme désactivée');}
}
async function acknowledgeAlarm(){
  try{await fetch(URL2.ack,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF.t}});}catch(e){}
  alarmOn=false;stopAlarm();updateAlarmUI();
  document.body.classList.remove('alarm-active');
  document.getElementById('alarmBanner').style.display='none';
  tLog('defense','ACK','✅ Alerte acquittée — Mode surveillance normal');
  window.showNotification('✅ Alerte acquittée','Système en mode normal','success');
}
function updateVol(v){
  alarmVol=parseInt(v);
  document.getElementById('volPct').textContent=v+'%';
  document.getElementById('volSlider').style.setProperty('--pct',v+'%');
  try{fetch(URL2.vol,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF.t},body:JSON.stringify({volume:alarmVol})});}catch(e){}
}
function updateAlarmUI(){
  const btn=document.getElementById('almBtn');const badge=document.getElementById('almBadge');
  const sb=document.getElementById('sidebarAlarmBadge');const tb=document.getElementById('alarmToggleBtn');
  if(alarmOn){
    btn.style.cssText='padding:9px 18px;border-radius:10px;border:none;cursor:pointer;font-weight:900;font-size:12px;font-family:var(--mono);background:var(--red);color:#fff;animation:alarmBtnPulse .7s ease-in-out infinite;box-shadow:0 0 20px rgba(255,45,85,.6)';
    btn.textContent='🔔 DÉSACTIVER';badge.textContent='ON';badge.style.opacity='1';
    if(sb)sb.style.display='inline';if(tb){tb.className='alarm-btn on';tb.textContent='🔔 ALARME ON';}
    document.body.classList.add('alarm-active');document.getElementById('alarmBanner').style.display='flex';
  }else{
    btn.style.cssText='padding:9px 18px;border-radius:10px;border:1px solid rgba(255,45,85,.3);cursor:pointer;font-weight:900;font-size:12px;font-family:var(--mono);background:rgba(255,45,85,.15);color:var(--red);transition:all .3s';
    btn.textContent='🔕 ACTIVER';badge.textContent='OFF';badge.style.opacity='.5';
    if(sb)sb.style.display='none';if(tb){tb.className='alarm-btn off';tb.textContent='🔕 Alarme OFF';}
    document.body.classList.remove('alarm-active');document.getElementById('alarmBanner').style.display='none';
  }
}

function latlngPct(lat,lng){return{x:Math.max(2,Math.min(97,(lng+180)/360*100)),y:Math.max(2,Math.min(97,(90-lat)/180*100))};}
function addMapPt(a){
  const p=latlngPct(parseFloat(a.lat)||6.4,parseFloat(a.lng)||2.4);
  const d=document.createElement('div');d.className='atk-dot '+(a.severity||'medium');
  d.style.left=p.x+'%';d.style.top=p.y+'%';d.id='dot_'+a.id;
  d.onmouseenter=()=>{
    const tt=document.getElementById('mapTT');tt.style.display='block';
    tt.style.left=Math.min(p.x+2,74)+'%';tt.style.top=Math.min(p.y+2,78)+'%';
    tt.innerHTML=`<div style="color:var(--cyan);font-family:var(--mono);font-size:10px">${a.ip}</div><div style="font-weight:700;margin:3px 0">${a.country||'?'} — ${a.city||'?'}</div><div style="font-size:11px;color:var(--muted)">${(a.type||'').replace(/_/g,' ')}</div><span class="badge badge-${a.severity||'medium'}" style="margin-top:4px;display:inline-flex">${(a.severity||'').toUpperCase()}</span>`;
  };
  d.onmouseleave=()=>document.getElementById('mapTT').style.display='none';
  d.onclick=()=>openPanel(a);
  document.getElementById('atkDots').appendChild(d);mapDots.push(d);
  drawLine(p.x,p.y,a.severity||'medium');
  if(mapDots.length>60)mapDots.shift().remove();
  document.getElementById('mapCnt').textContent=mapDots.length+' pts';
}
function drawLine(x,y,sev){
  const svg=document.getElementById('atkLines');const color=SC2[sev]||'#00d4ff';
  const l=document.createElementNS('http://www.w3.org/2000/svg','line');
  l.setAttribute('x1',x+'%');l.setAttribute('y1',y+'%');l.setAttribute('x2','54.4%');l.setAttribute('y2','51.8%');
  l.setAttribute('stroke',color);l.setAttribute('stroke-width',sev==='critical'?'1.8':'0.9');l.setAttribute('opacity','.4');l.setAttribute('stroke-dasharray','8 5');
  l.style.animation='dashMove 1.2s linear infinite';svg.appendChild(l);
  setTimeout(()=>l.remove(),10000);
}
function clearMap(){document.getElementById('atkDots').innerHTML='';document.getElementById('atkLines').innerHTML='';mapDots=[];document.getElementById('mapCnt').textContent='0 pts';}

const ICONS={sql_injection:'🗄️',xss:'⚡',brute_force:'🔨',ddos:'💥',ransomware:'🔒',port_scan:'🔍',path_traversal:'📁',command_injection:'💻',phishing:'🎣',mitm:'🕵️',lfi_rfi:'📂',honeypot_probe:'🍯'};

async function simAttack(type,severity){
  try{
    const r=await fetch(URL2.sim,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF.t},body:JSON.stringify({type,severity})});
    const d=await r.json();
    if(d.success){
      const a=d.attack;
      addMapPt({...a,type_label:type.replace(/_/g,' ')});
      tLog('sim','SIM',`⚡ ${type.replace(/_/g,' ').toUpperCase()} — ${a.country} (${a.ip}) [${severity.toUpperCase()}]`);
      if(a.defense)tLog('defense','WAF',a.defense);
      addFeed(a,type);
      if(d.alarm_triggered&&!alarmOn){alarmOn=true;updateAlarmUI();playAlarm();tLog('alarm','ALARM','🚨 ALERTE CRITIQUE — ALARME DÉCLENCHÉE');}
    }
  }catch(e){console.error(e);}
}
function simRandom(sev){
  const m={critical:['sql_injection','ddos','ransomware','command_injection'],high:['xss','brute_force','path_traversal','mitm'],medium:['port_scan','phishing','lfi_rfi','honeypot_probe']};
  const t=m[sev]||m.medium;simAttack(t[Math.floor(Math.random()*t.length)],sev);
}
function startAutoSim(){
  if(autoRunning)return;autoRunning=true;
  document.getElementById('autoBtn').textContent='⏳ En cours...';document.getElementById('autoBtn').disabled=true;
  const iv=parseInt(document.getElementById('simInt').value);
  autoTimer=setInterval(()=>{
    const s=['critical','high','medium','medium','low'];simRandom(s[Math.floor(Math.random()*s.length)]);
  },iv);
}
function stopAutoSim(){clearInterval(autoTimer);autoRunning=false;document.getElementById('autoBtn').textContent='▶ Auto-simulation';document.getElementById('autoBtn').disabled=false;}

function addFeed(atk,type){
  const sev=atk.severity||'medium';const icon=ICONS[type]||ICONS[atk.type]||'⚠️';
  const time=atk.time||new Date().toLocaleTimeString('fr-FR',{hour12:false});
  if(feed.querySelector('[style*="text-align:center"]'))feed.innerHTML='';
  const el=document.createElement('div');el.className='feed-item '+sev;
  const safe=JSON.stringify(atk).replace(/"/g,'&quot;');
  el.innerHTML=`<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px"><div style="flex:1;min-width:0"><div style="display:flex;align-items:center;gap:6px;margin-bottom:3px"><span style="font-size:16px">${icon}</span><span style="font-weight:900;font-size:11px;color:${SC2[sev]}">${(type||atk.type||'').replace(/_/g,' ').toUpperCase()}</span><span class="badge badge-${sev}" style="font-size:9px">${sev.toUpperCase()}</span>${atk.honeypot?'<span class="badge badge-warning" style="font-size:9px">🍯</span>':''}</div><div style="font-family:var(--mono);font-size:10px;color:${SC2[sev]}">${atk.ip}</div><div style="font-size:11px;color:var(--muted);margin-top:2px">📍 ${atk.country||'?'} — ${atk.city||'?'}</div>${atk.payload?`<div style="font-size:9px;color:var(--muted);font-family:var(--mono);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:220px">${atk.payload}</div>`:''}</div><div style="text-align:right;flex-shrink:0"><div style="font-size:9px;color:var(--muted);font-family:var(--mono)">${time}</div><button onclick='openPanel(${safe})' class="btn btn-danger btn-sm" style="margin-top:5px;font-size:9px;padding:3px 8px">🛡️ Défendre</button></div></div>`;
  feed.insertBefore(el,feed.firstChild);feedCnt++;document.getElementById('fdBadge').textContent=feedCnt;
  while(feed.children.length>40)feed.removeChild(feed.lastChild);
}
function clearFeed(){feed.innerHTML='<div style="text-align:center;color:var(--muted);padding:60px 20px"><div style="font-size:40px;margin-bottom:12px">📡</div><div>Flux effacé</div></div>';feedCnt=0;document.getElementById('fdBadge').textContent='0';}

function openPanel(a){
  document.getElementById('qp')?.remove();
  const p=document.createElement('div');p.id='qp';p.className='quick-panel';
  const sev=a.severity||'medium';
  p.innerHTML=`<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px"><div style="font-weight:900;font-size:14px">⚔️ Défense Rapide</div><button onclick="document.getElementById('qp').remove()" style="background:none;border:none;color:var(--muted);cursor:pointer;font-size:18px">✕</button></div><div style="background:rgba(0,0,0,.4);border-radius:8px;padding:10px;margin-bottom:12px;border:1px solid ${SC2[sev]}30"><div style="font-family:var(--mono);color:${SC2[sev]};font-size:11px">${a.ip}</div><div style="font-size:12px;margin-top:3px">📍 ${a.country||'?'} — ${a.city||'?'}</div><div style="margin-top:4px"><span class="badge badge-${sev}">${sev.toUpperCase()}</span> ${(a.type||'').replace(/_/g,' ')}</div></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px"><button onclick="defend(${a.id},'block_ip',this)" class="btn btn-danger btn-sm">🚫 Bloquer IP</button><button onclick="defend(${a.id},'honeypot',this)" class="btn btn-ghost btn-sm">🍯 Honeypot</button><button onclick="defend(${a.id},'firewall',this)" class="btn btn-ghost btn-sm">🔥 Firewall</button><button onclick="defend(${a.id},'tarpit',this)" class="btn btn-ghost btn-sm">🐌 Tarpit</button><button onclick="defend(${a.id},'countermeasure',this)" class="btn btn-orange btn-sm" style="grid-column:1/-1">⚡ Contre-mesure complète</button></div><div style="text-align:center;margin-top:10px"><button onclick="document.getElementById('qp').remove()" class="btn btn-ghost btn-sm" style="font-size:11px">Fermer</button></div>`;
  document.body.appendChild(p);
}
async function defend(id,action,btn){
  if(btn){btn.disabled=true;btn.textContent='⏳';}
  try{
    const r=await fetch(URL2.def,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF.t},body:JSON.stringify({attack_id:id,action})});
    const d=await r.json();
    if(d.success){tLog('defense','DEFEND',d.message);const dot=document.getElementById('dot_'+id);if(dot){dot.style.opacity='.25';dot.style.filter='grayscale(1)';}window.showNotification('🛡️ Défense appliquée',d.message,'success');setTimeout(()=>document.getElementById('qp')?.remove(),1500);}
  }catch(e){}
  if(btn)btn.disabled=false;
}
async function applyCountermeasure(type){
  const lbls={lockdown:'🔒 LOCKDOWN',honeypot_all:'🍯 HONEYPOT GLOBAL',geo_block:'🌍 GÉO-BLOCAGE',rate_limit:'⚡ RATE LIMIT',tarpit:'🐌 TARPIT',reset_normal:'✅ NORMAL'};
  try{
    const r=await fetch(URL2.cm,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF.t},body:JSON.stringify({type})});
    const d=await r.json();
    if(d.success){tLog('defense','CM',d.message);updateDefLevel(d.defense_level);document.getElementById('cmBadge').textContent=lbls[type]||type;window.showNotification(lbls[type]||'✅',d.message,type==='reset_normal'?'success':'warning');}
  }catch(e){}
}
function updateDefLevel(lv){const el=document.getElementById('defBadge');el.className='defense-badge dl-'+lv;document.getElementById('defText').textContent=lv;}

async function pollData(){
  try{
    const[sR,aR]=await Promise.all([fetch(URL2.sts),fetch(URL2.liv)]);
    const s=await sR.json();const a=await aR.json();
    document.getElementById('stTotal').textContent=a.total||0;
    document.getElementById('stToday').textContent=a.today||0;
    document.getElementById('stCrit').textContent=s.critical_alerts||0;
    document.getElementById('stBlk').textContent=s.blocked_ips||0;
    document.getElementById('stHp').textContent=s.honeypot_active||0;
    document.getElementById('st5m').textContent=s.attacks_last_5min||0;
    document.getElementById('defTime').textContent='Mis à jour: '+s.timestamp;
    updateDefLevel(s.defense_level);
    if(s.alarm_active!==alarmOn){alarmOn=s.alarm_active;updateAlarmUI();if(alarmOn)playAlarm();else stopAlarm();}
    if(s.volume!==undefined){alarmVol=s.volume;document.getElementById('volSlider').value=s.volume;document.getElementById('volPct').textContent=s.volume+'%';document.getElementById('volSlider').style.setProperty('--pct',s.volume+'%');}
    if(a.attacks?.length>0){
      const n=a.attacks[0];
      if(n.id>lastId){
        lastId=n.id;
        if(n.lat&&n.lng)addMapPt(n);
        tLog('defense','DETECT',`${n.icon||'⚠️'} ${n.type.replace(/_/g,' ').toUpperCase()} — ${n.country} (${n.ip}) [${n.severity.toUpperCase()}]`);
        if(n.defense)tLog('defense','WAF',n.defense);
        addFeed(n,n.type);
        if(n.is_critical&&!alarmOn&&n.id>(window._lid||0)){window._lid=n.id;alarmOn=true;updateAlarmUI();playAlarm();tLog('alarm','ALARM','🚨 ALERTE CRITIQUE AUTO — '+n.type.toUpperCase());}
      }
    }
  }catch(e){}
}

async function loadMapHistory(){
  try{const r=await fetch(URL2.map);const d=await r.json();if(d.points?.length>0){d.points.forEach(p=>addMapPt(p));tLog('geo','GEO',d.points.length+' attaques historiques chargées sur la carte');}}catch(e){}
}

document.addEventListener('DOMContentLoaded',()=>{
  document.getElementById('volSlider').value=alarmVol;
  document.getElementById('volPct').textContent=alarmVol+'%';
  document.getElementById('volSlider').style.setProperty('--pct',alarmVol+'%');
  updateAlarmUI();if(alarmOn)playAlarm();
  loadMapHistory();pollData();setInterval(pollData,4000);
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/admin/cyber-defense.blade.php ENDPATH**/ ?>