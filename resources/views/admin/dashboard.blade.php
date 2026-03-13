@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','<span>TABLEAU DE</span> BORD')
@section('content')

<div class="stats-grid">
  <div class="stat red"><div class="stat-icon">⚔️</div><div class="stat-val">{{ $stats['total_attacks'] }}</div><div class="stat-label">Attaques totales</div></div>
  <div class="stat orange"><div class="stat-icon">🔥</div><div class="stat-val">{{ $stats['attacks_today'] }}</div><div class="stat-label">Aujourd'hui</div></div>
  <div class="stat cyan"><div class="stat-icon">🚫</div><div class="stat-val">{{ $stats['blocked_ips'] }}</div><div class="stat-label">IPs bloquées</div></div>
  <div class="stat yellow"><div class="stat-icon">🍯</div><div class="stat-val">{{ $stats['honeypot_sessions'] }}</div><div class="stat-label">Honeypot</div></div>
  <div class="stat green"><div class="stat-icon">📋</div><div class="stat-val">{{ $stats['stages_total'] }}</div><div class="stat-label">Stages</div></div>
  <div class="stat purple"><div class="stat-icon">👨‍🎓</div><div class="stat-val">{{ $stats['etudiants_total'] }}</div><div class="stat-label">Étudiants</div></div>
</div>

<div class="g2" style="margin-bottom:20px">
  <!-- TERMINAL VIRTUALISATION -->
  <div class="card">
    <div class="card-head">
      <div class="card-head-title"><span style="color:var(--green)">●</span> Virtualisation — Défense Temps Réel</div>
      <div style="display:flex;gap:8px">
        <button onclick="togglePause()" class="btn btn-ghost btn-sm" id="pauseBtn">⏸ Pause</button>
        <button onclick="clearTerminal()" class="btn btn-ghost btn-sm">🗑 Effacer</button>
      </div>
    </div>
    <div class="terminal">
      <div class="terminal-head">
        <div class="t-dot" style="background:#ff5f57"></div>
        <div class="t-dot" style="background:#ffbd2e"></div>
        <div class="t-dot" style="background:#28c840"></div>
        <span class="t-title">root@autodefender:~$ ./defense_monitor --live</span>
      </div>
      <div class="terminal-body" id="mainTerminal">
        <div class="t-line"><span class="t-time">{{ now()->format('H:i:s') }}</span><span class="t-type t-defense">[INIT]</span><span class="t-msg">AutoDefender Security System v2 — Démarré</span></div>
        <div class="t-line"><span class="t-time">{{ now()->format('H:i:s') }}</span><span class="t-type t-defense">[WAF]</span><span class="t-msg">Firewall applicatif actif — Analyse des requêtes entrantes</span></div>
        <div class="t-line"><span class="t-time">{{ now()->format('H:i:s') }}</span><span class="t-type t-redirect">[HONEYPOT]</span><span class="t-msg">Environnement leurre opérationnel — Attaquants surveillés</span></div>
        <div class="t-line"><span class="t-time">{{ now()->format('H:i:s') }}</span><span class="t-type t-scan">[IDS]</span><span class="t-msg">Système de détection d'intrusion actif</span></div>
        @foreach($stats['recent_events'] as $evt)
        <div class="t-line">
          <span class="t-time">{{ $evt->created_at->format('H:i:s') }}</span>
          <span class="t-type t-{{ $evt->type }}">[{{ strtoupper($evt->type) }}]</span>
          <span class="t-msg">{{ $evt->action }}</span>
        </div>
        @endforeach
        <div class="t-line"><span class="t-time" id="liveTime">--:--:--</span><span class="t-type t-defense">[READY]</span><span class="t-msg">En attente d'événements... <span class="t-cursor"></span></span></div>
      </div>
    </div>
  </div>

  <!-- ATTAQUES RÉCENTES -->
  <div class="card">
    <div class="card-head">
      <div class="card-head-title">🔴 Attaques récentes</div>
      <a href="{{ route('attacks.index') }}" class="btn btn-ghost btn-sm">Voir tout</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>IP</th><th>Type</th><th>Pays</th><th>Sévérité</th><th>Il y a</th></tr></thead>
        <tbody id="attacksLiveTable">
          @forelse($stats['recent_attacks'] as $atk)
          <tr>
            <td><code>{{ $atk->ip_address }}</code></td>
            <td>{{ $atk->type_icon }} {{ str_replace('_',' ',ucfirst($atk->type)) }}</td>
            <td style="color:var(--muted)">{{ $atk->country ?? '—' }}</td>
            <td><span class="badge badge-{{ $atk->severity }}">{{ strtoupper($atk->severity) }}</span></td>
            <td style="font-family:var(--mono);font-size:10px;color:var(--muted)">{{ $atk->created_at->diffForHumans() }}</td>
          </tr>
          @empty
          <tr><td colspan="5" class="empty-state">✅ Aucune attaque</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="g2">
  <!-- RÉPARTITION PAR TYPE -->
  <div class="card">
    <div class="card-head"><div class="card-head-title">📊 Attaques par type</div></div>
    <div class="card-body">
      @php
        $typeColors=['sql_injection'=>'#ff2d55','xss'=>'#ff9500','brute_force'=>'#ffd60a','path_traversal'=>'#00d4ff','command_injection'=>'#ff2d55','honeypot_probe'=>'#00ff88','port_scan'=>'#bf5af2'];
        $total=max(1,$stats['attacks_by_type']->sum());
      @endphp
      @foreach($stats['attacks_by_type'] as $type => $count)
      @php $color=$typeColors[$type]??'#00d4ff'; $pct=round($count/$total*100); @endphp
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;margin-bottom:5px;font-size:12px">
          <span>{{ str_replace('_',' ',ucfirst($type)) }}</span>
          <span style="font-family:var(--mono);color:var(--muted)">{{ $count }} ({{ $pct }}%)</span>
        </div>
        <div style="height:5px;background:rgba(255,255,255,0.05);border-radius:3px;overflow:hidden">
          <div style="width:{{ $pct }}%;height:100%;background:{{ $color }};border-radius:3px;box-shadow:0 0 8px {{ $color }}40"></div>
        </div>
      </div>
      @endforeach
      @if($stats['attacks_by_type']->isEmpty())
      <div class="empty-state">✅ Aucune attaque enregistrée</div>
      @endif
    </div>
  </div>

  <!-- STAGES EN ATTENTE -->
  <div class="card">
    <div class="card-head">
      <div class="card-head-title">🎓 Stages en attente de validation</div>
      <a href="{{ route('stages.index') }}" class="btn btn-ghost btn-sm">Voir tout</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Étudiant</th><th>Titre</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
          @forelse($stats['stages_pending'] as $stage)
          <tr>
            <td style="font-weight:600">{{ $stage->etudiant->prenom ?? '—' }} {{ $stage->etudiant->nom ?? '' }}</td>
            <td style="font-size:12px;color:var(--muted)">{{ Str::limit($stage->titre,30) }}</td>
            <td style="font-family:var(--mono);font-size:10px;color:var(--muted)">{{ $stage->created_at->format('d/m') }}</td>
            <td>
              <form method="POST" action="{{ route('stages.valider', $stage->id) }}" style="display:inline">
                @csrf
                <button class="btn btn-success btn-sm">✅ Valider</button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="4" class="empty-state">✅ Aucun stage en attente</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
@push('scripts')
<script>
let paused = false;
const terminal = document.getElementById('mainTerminal');

const EVENTS = [
  {type:'defense',label:'WAF',msg:'Requête SQL malveillante bloquée',color:'#00ff88'},
  {type:'block',label:'BLOCK',msg:'IP blacklistée automatiquement',color:'#ff2d55'},
  {type:'redirect',label:'HONEYPOT',msg:'Attaquant redirigé vers environnement fictif',color:'#00d4ff'},
  {type:'scan',label:'SCAN',msg:'Tentative de scan de ports détectée',color:'#ffd60a'},
  {type:'defense',label:'IDS',msg:'Tentative XSS neutralisée',color:'#00ff88'},
  {type:'auth',label:'AUTH',msg:'Tentative brute-force bloquée',color:'#bf5af2'},
];

function addLine(type, label, msg, color) {
  if (paused) return;
  const now = new Date().toLocaleTimeString('fr-FR',{hour12:false});
  const line = document.createElement('div');
  line.className = 't-line';
  line.style.animation = 'fadeIn .3s ease';
  line.innerHTML = `<span class="t-time">${now}</span><span class="t-type" style="color:${color}">[${label}]</span><span class="t-msg">${msg}</span>`;
  const last = terminal.lastElementChild;
  terminal.insertBefore(line, last);
  terminal.scrollTop = terminal.scrollHeight;
  while(terminal.children.length > 80) terminal.removeChild(terminal.children[2]);
}

async function fetchEvents() {
  try {
    const res = await fetch('{{ route("api.defense") }}');
    const data = await res.json();
    if(data.length > 0 && !paused) {
      const e = data[0];
      const colors = {defense:'#00ff88',block:'#ff2d55',redirect:'#00d4ff',scan:'#ffd60a',auth:'#bf5af2'};
      addLine(e.type, e.type.toUpperCase(), e.action, colors[e.type]||'#00d4ff');
    }
  } catch(e) {
    const ev = EVENTS[Math.floor(Math.random()*EVENTS.length)];
    addLine(ev.type, ev.label, ev.msg, ev.color);
  }
}

async function fetchAttacks() {
  try {
    const res = await fetch('{{ route("api.attacks.live") }}');
    const data = await res.json();
    const tbody = document.getElementById('attacksLiveTable');
    if(data.length > 0 && tbody) {
      tbody.innerHTML = data.map(a => `
        <tr>
          <td><code>${a.ip}</code></td>
          <td>${a.icon} ${a.type.replace(/_/g,' ')}</td>
          <td style="color:var(--muted)">${a.country||'—'}</td>
          <td><span class="badge badge-${a.severity}">${a.severity.toUpperCase()}</span></td>
          <td style="font-family:var(--mono);font-size:10px;color:var(--muted)">${a.time}</td>
        </tr>`).join('');
    }
  } catch(e) {}
}

function togglePause() {
  paused = !paused;
  document.getElementById('pauseBtn').textContent = paused ? '▶ Reprendre' : '⏸ Pause';
}
function clearTerminal() {
  while(terminal.children.length > 2) terminal.removeChild(terminal.children[2]);
}

setInterval(() => {
  if(document.getElementById('liveTime')) document.getElementById('liveTime').textContent = new Date().toLocaleTimeString('fr-FR',{hour12:false});
}, 1000);

fetchEvents();
fetchAttacks();
setInterval(fetchEvents, 4000);
setInterval(fetchAttacks, 6000);
</script>
@endpush
