<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title','AutoDefender'); ?> — Système de Défense</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --bg:#060b14;--bg2:#0a0f1e;--card:#0d1526;--card2:#111d35;
  --border:#162035;--border2:#1e2d4a;
  --cyan:#00d4ff;--green:#00ff88;--red:#ff2d55;--orange:#ff9500;
  --yellow:#ffd60a;--purple:#bf5af2;--blue:#0a84ff;
  --text:#e8f4f8;--muted:#4a6a8a;--muted2:#2a4a6a;
  --font:'Inter',sans-serif;--mono:'JetBrains Mono',monospace;
}
body{font-family:var(--font);background:var(--bg);color:var(--text);min-height:100vh;overflow-x:hidden}

/* ALARM FLASH */
body.alarm-active{animation:alarmFlash 1s ease-in-out infinite}
@keyframes alarmFlash{0%,100%{background:var(--bg)}50%{background:rgba(255,45,85,0.08)}}

/* SIDEBAR */
.sidebar{position:fixed;left:0;top:0;bottom:0;width:256px;background:var(--bg2);border-right:1px solid var(--border);display:flex;flex-direction:column;z-index:100;box-shadow:4px 0 24px rgba(0,0,0,.4)}
.sb-logo{padding:20px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px}
.sb-logo-box{width:40px;height:40px;background:linear-gradient(135deg,#0055aa,var(--cyan));border-radius:10px;display:flex;align-items:center;justify-content:center;font-family:var(--mono);font-size:14px;font-weight:700;color:#000;box-shadow:0 0 20px rgba(0,212,255,.35);animation:logoPulse 3s ease-in-out infinite}
@keyframes logoPulse{0%,100%{box-shadow:0 0 20px rgba(0,212,255,.35)}50%{box-shadow:0 0 40px rgba(0,212,255,.7)}}
.sb-name{font-size:16px;font-weight:900;color:var(--cyan);letter-spacing:2px}
.sb-ver{font-size:9px;color:var(--muted);letter-spacing:3px;font-family:var(--mono);margin-top:2px}
.sb-nav{flex:1;padding:12px 0;overflow-y:auto}
.sb-section{padding:14px 18px 6px;font-size:9px;color:var(--muted);letter-spacing:3px;font-family:var(--mono);text-transform:uppercase}
.sb-link{display:flex;align-items:center;gap:10px;padding:9px 18px;margin:1px 8px;border-radius:8px;color:var(--muted);text-decoration:none;font-size:13px;font-weight:500;transition:all .2s;position:relative}
.sb-link:hover{background:rgba(0,212,255,.06);color:var(--text)}
.sb-link.active{background:rgba(0,212,255,.1);color:var(--cyan);border:1px solid rgba(0,212,255,.15)}
.sb-link.active::before{content:'';position:absolute;left:-8px;top:50%;transform:translateY(-50%);width:3px;height:20px;background:var(--cyan);border-radius:2px;box-shadow:0 0 8px var(--cyan)}
.sb-link.cyber{border:1px solid rgba(255,45,85,.2);background:rgba(255,45,85,.05)}
.sb-link.cyber:hover{background:rgba(255,45,85,.12);color:var(--red)}
.sb-link.cyber.active{background:rgba(255,45,85,.15);color:var(--red);border-color:rgba(255,45,85,.4)}
.sb-link.cyber.active::before{background:var(--red);box-shadow:0 0 8px var(--red)}
.sb-icon{width:18px;text-align:center;font-size:15px}
.sb-badge{margin-left:auto;background:var(--red);color:#fff;font-size:9px;padding:2px 7px;border-radius:10px;font-family:var(--mono);animation:badgePulse 2s infinite}
.sb-badge-alarm{background:var(--red);animation:alarmBadge 0.5s ease-in-out infinite}
@keyframes badgePulse{0%,100%{opacity:1}50%{opacity:.5}}
@keyframes alarmBadge{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(1.2)}}
.sb-footer{padding:14px 18px;border-top:1px solid var(--border)}
.sb-user{display:flex;align-items:center;gap:10px;margin-bottom:12px}
.sb-avatar{width:34px;height:34px;background:linear-gradient(135deg,#0055aa,var(--cyan));border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:13px;color:#000}
.sb-uname{font-size:13px;font-weight:700}
.sb-urole{font-size:9px;color:var(--muted);font-family:var(--mono)}
.sb-logout{display:block;text-align:center;padding:8px;background:rgba(255,45,85,.08);border:1px solid rgba(255,45,85,.2);border-radius:7px;color:var(--red);font-size:12px;font-weight:600;text-decoration:none;transition:all .2s}
.sb-logout:hover{background:rgba(255,45,85,.18)}

/* MAIN */
.main{margin-left:256px;min-height:100vh;display:flex;flex-direction:column}

/* TOPBAR */
.topbar{position:sticky;top:0;z-index:50;background:rgba(10,15,30,.95);backdrop-filter:blur(12px);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between}
.topbar-title{font-size:18px;font-weight:900}
.topbar-title span{color:var(--cyan)}
.topbar-right{display:flex;align-items:center;gap:14px}
.status-live{display:flex;align-items:center;gap:7px;font-size:11px;font-family:var(--mono);color:var(--green)}
.live-dot{width:7px;height:7px;background:var(--green);border-radius:50%;box-shadow:0 0 8px var(--green);animation:livePulse 2s ease-in-out infinite}
@keyframes livePulse{0%,100%{opacity:1}50%{opacity:.3}}
.topbar-clock{font-family:var(--mono);font-size:12px;color:var(--muted)}

/* ALARM BUTTON IN TOPBAR */
.alarm-btn{display:flex;align-items:center;gap:7px;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;border:none;cursor:pointer;font-family:var(--mono);transition:all .2s}
.alarm-btn.off{background:rgba(255,45,85,.1);border:1px solid rgba(255,45,85,.2);color:var(--red)}
.alarm-btn.on{background:var(--red);color:#fff;animation:alarmBtnPulse .7s ease-in-out infinite;box-shadow:0 0 20px rgba(255,45,85,.6)}
@keyframes alarmBtnPulse{0%,100%{box-shadow:0 0 20px rgba(255,45,85,.6)}50%{box-shadow:0 0 40px rgba(255,45,85,1)}}

/* ALERT BANNER */
.alert-banner{background:linear-gradient(135deg,rgba(255,45,85,.9),rgba(200,0,40,.9));padding:10px 28px;display:flex;align-items:center;justify-content:space-between;font-size:13px;font-weight:700;font-family:var(--mono);animation:alertBanner .5s ease-in-out infinite}
@keyframes alertBanner{0%,100%{opacity:1}50%{opacity:.8}}

/* CONTENT */
.content{flex:1;padding:28px}

/* CARDS */
.card{background:var(--card);border:1px solid var(--border);border-radius:14px;overflow:hidden}
.card-head{padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-head-title{font-size:14px;font-weight:700;display:flex;align-items:center;gap:8px}
.card-body{padding:20px}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:24px}
.stat{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px;position:relative;overflow:hidden;transition:all .3s;cursor:default}
.stat:hover{transform:translateY(-2px);border-color:var(--border2)}
.stat::before{content:'';position:absolute;top:0;left:0;right:0;height:2px}
.stat.cyan::before{background:var(--cyan);box-shadow:0 0 12px var(--cyan)}
.stat.green::before{background:var(--green);box-shadow:0 0 12px var(--green)}
.stat.red::before{background:var(--red);box-shadow:0 0 12px var(--red)}
.stat.orange::before{background:var(--orange);box-shadow:0 0 12px var(--orange)}
.stat.yellow::before{background:var(--yellow)}
.stat.purple::before{background:var(--purple)}
.stat-icon{font-size:26px;margin-bottom:10px}
.stat-val{font-size:30px;font-weight:900;font-family:var(--mono);margin-bottom:4px}
.stat.cyan .stat-val{color:var(--cyan)}
.stat.green .stat-val{color:var(--green)}
.stat.red .stat-val{color:var(--red)}
.stat.orange .stat-val{color:var(--orange)}
.stat.yellow .stat-val{color:var(--yellow)}
.stat.purple .stat-val{color:var(--purple)}
.stat-label{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1px}

/* GRIDS */
.g2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.g3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px}

/* TABLE */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th{padding:10px 14px;text-align:left;font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:2px;border-bottom:1px solid var(--border);font-family:var(--mono)}
td{padding:12px 14px;font-size:13px;border-bottom:1px solid rgba(22,32,53,.6)}
tr:hover td{background:rgba(0,212,255,.02)}
tr:last-child td{border:none}

/* BADGES */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:10px;font-weight:700;font-family:var(--mono)}
.badge-critical{background:rgba(255,45,85,.15);color:var(--red);border:1px solid rgba(255,45,85,.3)}
.badge-high{background:rgba(255,149,0,.15);color:var(--orange);border:1px solid rgba(255,149,0,.3)}
.badge-medium{background:rgba(255,214,10,.15);color:var(--yellow);border:1px solid rgba(255,214,10,.3)}
.badge-low{background:rgba(0,212,255,.1);color:var(--cyan);border:1px solid rgba(0,212,255,.2)}
.badge-success{background:rgba(0,255,136,.1);color:var(--green);border:1px solid rgba(0,255,136,.2)}
.badge-info{background:rgba(0,212,255,.1);color:var(--cyan);border:1px solid rgba(0,212,255,.2)}
.badge-warning{background:rgba(255,214,10,.1);color:var(--yellow);border:1px solid rgba(255,214,10,.2)}
.badge-danger{background:rgba(255,45,85,.1);color:var(--red);border:1px solid rgba(255,45,85,.2)}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:700;border:none;cursor:pointer;text-decoration:none;transition:all .2s;font-family:var(--font)}
.btn-primary{background:linear-gradient(135deg,#0055aa,var(--cyan));color:#000}
.btn-primary:hover{box-shadow:0 0 20px rgba(0,212,255,.4);transform:translateY(-1px)}
.btn-danger{background:rgba(255,45,85,.12);color:var(--red);border:1px solid rgba(255,45,85,.25)}
.btn-danger:hover{background:rgba(255,45,85,.22)}
.btn-success{background:rgba(0,255,136,.1);color:var(--green);border:1px solid rgba(0,255,136,.2)}
.btn-success:hover{background:rgba(0,255,136,.2)}
.btn-ghost{background:var(--card2);color:var(--text);border:1px solid var(--border)}
.btn-ghost:hover{border-color:var(--cyan);color:var(--cyan)}
.btn-red{background:var(--red);color:#fff}
.btn-red:hover{box-shadow:0 0 20px rgba(255,45,85,.5)}
.btn-sm{padding:5px 11px;font-size:11px}
.btn-orange{background:rgba(255,149,0,.15);color:var(--orange);border:1px solid rgba(255,149,0,.3)}

/* FORMS */
.fg{margin-bottom:16px}
label{display:block;font-size:10px;color:var(--muted);margin-bottom:6px;font-family:var(--mono);text-transform:uppercase;letter-spacing:1px}
input,select,textarea{width:100%;padding:10px 13px;background:rgba(0,0,0,.3);border:1px solid var(--border);border-radius:8px;color:var(--text);font-size:13px;font-family:var(--font);transition:all .2s}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--cyan);box-shadow:0 0 0 3px rgba(0,212,255,.12)}
select option{background:var(--card)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}

/* ALERTS */
.alert{padding:11px 16px;border-radius:9px;margin-bottom:14px;font-size:13px;display:flex;align-items:center;gap:9px}
.alert-success{background:rgba(0,255,136,.08);border:1px solid rgba(0,255,136,.2);color:var(--green)}
.alert-danger{background:rgba(255,45,85,.08);border:1px solid rgba(255,45,85,.2);color:var(--red)}
.alert-info{background:rgba(0,212,255,.08);border:1px solid rgba(0,212,255,.2);color:var(--cyan)}
.alert-warning{background:rgba(255,214,10,.08);border:1px solid rgba(255,214,10,.2);color:var(--yellow)}

/* TERMINAL */
.terminal{background:#000;border:1px solid rgba(0,212,255,.15);border-radius:10px;overflow:hidden;font-family:var(--mono)}
.terminal-head{background:rgba(0,212,255,.04);padding:10px 16px;border-bottom:1px solid rgba(0,212,255,.1);display:flex;align-items:center;gap:7px}
.t-dot{width:10px;height:10px;border-radius:50%}
.t-title{font-size:11px;color:var(--muted);margin-left:6px}
.terminal-body{padding:14px;height:320px;overflow-y:auto;font-size:11px;line-height:1.9}
.t-line{display:flex;gap:8px;margin-bottom:1px}
.t-time{color:var(--muted);flex-shrink:0;font-size:10px}
.t-type{flex-shrink:0;font-weight:700;font-size:10px}
.t-defense{color:var(--green)}
.t-block{color:var(--red)}
.t-redirect{color:var(--cyan)}
.t-scan{color:var(--yellow)}
.t-alert{color:var(--orange)}
.t-auth{color:var(--purple)}
.t-alarm{color:var(--red);animation:alarmText .5s ease-in-out infinite}
@keyframes alarmText{0%,100%{opacity:1}50%{opacity:.4}}
.t-msg{color:var(--text);font-size:11px}
.t-cursor{display:inline-block;width:7px;height:13px;background:var(--cyan);animation:blink 1s step-end infinite;vertical-align:text-bottom}
@keyframes blink{0%,100%{opacity:1}50%{opacity:0}}

/* SCROLLBAR */
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:var(--bg2)}
::-webkit-scrollbar-thumb{background:var(--border2);border-radius:3px}

/* MISC */
.empty-state{text-align:center;color:var(--muted);padding:40px}
code{font-family:var(--mono);color:var(--cyan);font-size:12px}

@media(max-width:768px){.sidebar{transform:translateX(-256px)}.main{margin-left:0}.g2,.g3{grid-template-columns:1fr}}
</style>
<?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body id="appBody">

<!-- BANNER ALARME (affiché quand alarme active) -->
<div id="alarmBanner" style="display:none" class="alert-banner">
  <span>🚨 ALERTE CRITIQUE — ATTAQUE DÉTECTÉE EN COURS — ACTION REQUISE</span>
  <button onclick="acknowledgeAlarm()" style="background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.3);color:#fff;padding:5px 14px;border-radius:6px;cursor:pointer;font-weight:700;font-size:12px">✅ Acquitter</button>
</div>

<aside class="sidebar">
  <div class="sb-logo">
    <div class="sb-logo-box">AD</div>
    <div><div class="sb-name">AUTODEFENDER</div><div class="sb-ver">SECURITY PLATFORM v3</div></div>
  </div>
  <nav class="sb-nav">
    <div class="sb-section">⚡ Défense Active</div>
    <a href="<?php echo e(route('dashboard')); ?>" class="sb-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
      <span class="sb-icon">🛡️</span> Tableau de Bord
    </a>

    <!-- LIEN CYBER DEFENSE — PRIORITAIRE -->
    <a href="<?php echo e(route('cyber.defense')); ?>" class="sb-link cyber <?php echo e(request()->routeIs('cyber.*') ? 'active' : ''); ?>">
      <span class="sb-icon">🎯</span> Centre Cyber Défense
      <span class="sb-badge sb-badge-alarm" id="sidebarAlarmBadge" style="display:none">🔔</span>
    </a>

    <a href="<?php echo e(route('attacks.index')); ?>" class="sb-link <?php echo e(request()->routeIs('attacks.*') ? 'active' : ''); ?>">
      <span class="sb-icon">⚔️</span> Attaques
      <?php try { $ac = \App\Models\Attack::whereDate('created_at',today())->count(); } catch(\Exception $e){ $ac=0; } ?>
      <?php if($ac > 0): ?><span class="sb-badge"><?php echo e($ac); ?></span><?php endif; ?>
    </a>
    <a href="<?php echo e(route('security.live')); ?>" class="sb-link <?php echo e(request()->routeIs('security.*') ? 'active' : ''); ?>"><span class="sb-icon">📡</span> Sécurité Live</a>
    <a href="<?php echo e(route('honeypot.index')); ?>" class="sb-link <?php echo e(request()->routeIs('honeypot.*') ? 'active' : ''); ?>"><span class="sb-icon">🍯</span> Honeypot</a>
    <a href="<?php echo e(route('scanner.index')); ?>" class="sb-link <?php echo e(request()->routeIs('scanner.*') ? 'active' : ''); ?>"><span class="sb-icon">🔍</span> Scanner</a>
    <a href="<?php echo e(route('security.blocked')); ?>" class="sb-link <?php echo e(request()->routeIs('security.blocked') ? 'active' : ''); ?>"><span class="sb-icon">🚫</span> IPs Bloquées</a>

    <div class="sb-section">🎓 Stages Académiques</div>
    <a href="<?php echo e(route('stages.index')); ?>" class="sb-link <?php echo e(request()->routeIs('stages.*') ? 'active' : ''); ?>">
      <span class="sb-icon">📋</span> Stages
      <?php try { $sc = \App\Models\Stage::where('statut','en_attente')->count(); } catch(\Exception $e){ $sc=0; } ?>
      <?php if($sc > 0): ?><span class="sb-badge" style="background:var(--orange)"><?php echo e($sc); ?></span><?php endif; ?>
    </a>
    <a href="<?php echo e(route('etudiants.index')); ?>" class="sb-link <?php echo e(request()->routeIs('etudiants.*') ? 'active' : ''); ?>"><span class="sb-icon">👨‍🎓</span> Étudiants</a>
    <a href="<?php echo e(route('entreprises.index')); ?>" class="sb-link <?php echo e(request()->routeIs('entreprises.*') ? 'active' : ''); ?>"><span class="sb-icon">🏢</span> Entreprises</a>
  </nav>
  <div class="sb-footer">
    <div class="sb-user">
      <div class="sb-avatar"><?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?></div>
      <div><div class="sb-uname"><?php echo e(auth()->user()->name ?? 'Admin'); ?></div><div class="sb-urole"><?php echo e(strtoupper(auth()->user()->role ?? 'ADMIN')); ?></div></div>
    </div>
    <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button type="submit" class="sb-logout">⏻ Déconnexion</button></form>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="topbar-title"><?php echo $__env->yieldContent('page-title','<span>AUTO</span>DEFENDER'); ?></div>
    <div class="topbar-right">
      <!-- CONTRÔLE VOLUME ALARME -->
      <div style="display:flex;align-items:center;gap:8px">
        <span style="font-size:11px;color:var(--muted);font-family:var(--mono)">🔊</span>
        <input type="range" id="volumeSlider" min="0" max="100" value="80"
               style="width:80px;height:4px;accent-color:var(--cyan);cursor:pointer"
               oninput="setAlarmVolume(this.value)">
        <span id="volumeVal" style="font-size:10px;color:var(--muted);font-family:var(--mono);width:28px">80%</span>
      </div>
      <!-- BOUTON ALARME -->
      <button class="alarm-btn off" id="alarmToggleBtn" onclick="toggleAlarm()">
        🔕 Alarme OFF
      </button>
      <div class="status-live"><div class="live-dot"></div>LIVE</div>
      <div class="topbar-clock" id="clock">--:--:--</div>
    </div>
  </div>

  <div class="content">
    <?php if(session('success')): ?><div class="alert alert-success">✅ <?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if(session('error')): ?><div class="alert alert-danger">❌ <?php echo e(session('error')); ?></div><?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
  </div>
</div>

<!-- SYSTÈME ALARME SONORE -->
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
let alarmActive  = false;
let alarmVolume  = 80;
let alarmCtx     = null;
let alarmNodes   = [];
let checkInterval = null;

// Horloge
function updateClock(){document.getElementById('clock').textContent=new Date().toLocaleTimeString('fr-FR',{hour12:false})+' UTC+1';}
setInterval(updateClock,1000);updateClock();

// =====================================================
// ALARME SONORE — Web Audio API
// =====================================================
function initAudio() {
  if (!alarmCtx) {
    alarmCtx = new (window.AudioContext || window.webkitAudioContext)();
  }
}

function playAlarmSound() {
  if (!alarmActive) return;
  initAudio();

  // Arrêter les sons précédents
  stopAlarmSound();

  // Créer une alarme type sirène montante/descendante
  const frequencies = [880, 1100, 880, 660];
  let time = alarmCtx.currentTime;

  const loop = () => {
    if (!alarmActive) return;

    frequencies.forEach((freq, i) => {
      const osc  = alarmCtx.createOscillator();
      const gain = alarmCtx.createGain();

      osc.connect(gain);
      gain.connect(alarmCtx.destination);

      osc.type      = 'sawtooth';
      osc.frequency.setValueAtTime(freq, time + i * 0.15);
      osc.frequency.linearRampToValueAtTime(freq * 1.2, time + i * 0.15 + 0.1);

      const vol = (alarmVolume / 100) * 0.4;
      gain.gain.setValueAtTime(0, time + i * 0.15);
      gain.gain.linearRampToValueAtTime(vol, time + i * 0.15 + 0.02);
      gain.gain.linearRampToValueAtTime(0, time + i * 0.15 + 0.13);

      osc.start(time + i * 0.15);
      osc.stop(time + i * 0.15 + 0.15);
      alarmNodes.push(osc);
    });

    time += frequencies.length * 0.15 + 0.3;

    // Répéter si toujours actif
    setTimeout(() => { if (alarmActive) playAlarmSound(); }, (frequencies.length * 0.15 + 0.3) * 1000);
  };

  loop();
}

function stopAlarmSound() {
  alarmNodes.forEach(n => { try { n.stop(); } catch(e) {} });
  alarmNodes = [];
}

// =====================================================
// TOGGLE ALARME
// =====================================================
async function toggleAlarm() {
  initAudio();
  try {
    const res = await fetch('<?php echo e(route("cyber.alarm.toggle")); ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF }
    });
    const data = await res.json();
    alarmActive = data.alarm_active;
    updateAlarmUI();
    if (alarmActive) {
      playAlarmSound();
      showNotification('🚨 ALARME ACTIVÉE', 'La surveillance audio est active', 'danger');
    } else {
      stopAlarmSound();
      document.body.classList.remove('alarm-active');
      document.getElementById('alarmBanner').style.display = 'none';
      showNotification('🔕 Alarme désactivée', '', 'info');
    }
  } catch(e) {
    alarmActive = !alarmActive;
    updateAlarmUI();
    if (alarmActive) playAlarmSound();
    else stopAlarmSound();
  }
}

// =====================================================
// VOLUME
// =====================================================
async function setAlarmVolume(val) {
  alarmVolume = parseInt(val);
  document.getElementById('volumeVal').textContent = val + '%';
  try {
    await fetch('<?php echo e(route("cyber.alarm.volume")); ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ volume: alarmVolume })
    });
  } catch(e) {}
}

// =====================================================
// ACQUITTER L'ALARME
// =====================================================
async function acknowledgeAlarm() {
  try {
    await fetch('<?php echo e(route("cyber.alerts.ack")); ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF }
    });
  } catch(e) {}
  alarmActive = false;
  stopAlarmSound();
  updateAlarmUI();
  document.body.classList.remove('alarm-active');
  document.getElementById('alarmBanner').style.display = 'none';
  showNotification('✅ Alerte acquittée', 'Système en surveillance normale', 'success');
}

// =====================================================
// MISE À JOUR UI ALARME
// =====================================================
function updateAlarmUI() {
  const btn    = document.getElementById('alarmToggleBtn');
  const banner = document.getElementById('alarmBanner');
  const badge  = document.getElementById('sidebarAlarmBadge');

  if (alarmActive) {
    btn.className    = 'alarm-btn on';
    btn.textContent  = '🔔 ALARME ON';
    banner.style.display = 'flex';
    badge.style.display  = 'inline';
    document.body.classList.add('alarm-active');
  } else {
    btn.className    = 'alarm-btn off';
    btn.textContent  = '🔕 Alarme OFF';
    banner.style.display = 'none';
    badge.style.display  = 'none';
    document.body.classList.remove('alarm-active');
  }
}

// =====================================================
// VÉRIFICATION ALERTES AUTOMATIQUE
// =====================================================
async function checkAlerts() {
  try {
    const res  = await fetch('<?php echo e(route("cyber.alerts.unread")); ?>');
    const data = await res.json();

    // Synchroniser volume
    if (data.volume !== undefined) {
      alarmVolume = data.volume;
      document.getElementById('volumeSlider').value = data.volume;
      document.getElementById('volumeVal').textContent = data.volume + '%';
    }

    // Nouvelle attaque critique détectée
    if (data.has_new && !alarmActive && data.alarm) {
      alarmActive = true;
      updateAlarmUI();
      playAlarmSound();
      showCriticalAlert(data.count);
    }

    // Synchroniser état alarme
    if (data.alarm !== alarmActive) {
      alarmActive = data.alarm;
      updateAlarmUI();
      if (!alarmActive) stopAlarmSound();
    }

  } catch(e) {}
}

// =====================================================
// NOTIFICATION CRITIQUE VISUELLE
// =====================================================
function showCriticalAlert(count) {
  const el = document.createElement('div');
  el.style.cssText = `
    position:fixed;top:80px;right:20px;z-index:9999;
    background:linear-gradient(135deg,#ff2d55,#cc0020);
    color:#fff;padding:16px 20px;border-radius:14px;
    font-weight:900;font-size:14px;max-width:320px;
    box-shadow:0 8px 30px rgba(255,45,85,.6);
    animation:slideInRight .4s cubic-bezier(.34,1.56,.64,1);
    border:2px solid rgba(255,255,255,.3);
  `;
  el.innerHTML = `
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
      <span style="font-size:24px;animation:pulse 0.5s infinite">🚨</span>
      <span>ATTAQUE CRITIQUE DÉTECTÉE</span>
    </div>
    <div style="font-size:12px;font-weight:400;opacity:.9">${count} alerte(s) non acquittée(s)</div>
    <button onclick="acknowledgeAlarm();this.parentElement.remove()" style="margin-top:10px;width:100%;padding:8px;background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.3);border-radius:8px;color:#fff;font-weight:700;cursor:pointer;font-size:12px">
      ✅ Acquitter l'alerte
    </button>
  `;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 12000);
}

// =====================================================
// NOTIFICATION GÉNÉRIQUE
// =====================================================
function showNotification(title, msg, type) {
  const colors = { danger:'#ff2d55', success:'#00ff88', info:'#00d4ff', warning:'#ff9500' };
  const el = document.createElement('div');
  el.style.cssText = `
    position:fixed;bottom:24px;right:24px;z-index:9999;
    background:rgba(13,21,38,.95);border:1px solid ${colors[type]||'#00d4ff'};
    color:${colors[type]||'#00d4ff'};padding:14px 18px;border-radius:12px;
    font-size:13px;font-weight:700;max-width:300px;
    box-shadow:0 8px 25px rgba(0,0,0,.4);
    animation:slideInRight .3s ease;
  `;
  el.innerHTML = `<div>${title}</div>${msg?`<div style="font-size:11px;opacity:.7;margin-top:3px;font-weight:400">${msg}</div>`:''}`;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 4000);
}

// Vérifier alertes toutes les 5 secondes
setInterval(checkAlerts, 5000);
checkAlerts();
</script>
<style>
@keyframes slideInRight{from{transform:translateX(120px);opacity:0}to{transform:translateX(0);opacity:1}}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.3)}}
</style>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/layouts/app.blade.php ENDPATH**/ ?>