@extends('layouts.app')
@section('title','Scanner')
@section('page-title','🔍 SCANNER DE <span>VULNÉRABILITÉS</span>')
@section('content')
<div class="g2" style="margin-bottom:20px">
  <div class="card">
    <div class="card-head"><div class="card-head-title">🎯 Lancer un scan</div></div>
    <div class="card-body">
      <form method="POST" action="{{ route('scanner.scan') }}" id="scanForm">
        @csrf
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
    <div class="card-head"><div class="card-head-title">📊 Scans récents</div><a href="{{ route('scanner.history') }}" class="btn btn-ghost btn-sm">Historique</a></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Cible</th><th>Type</th><th>Risque</th><th>Vulnés</th><th>Action</th></tr></thead>
        <tbody>
          @forelse($recentScans as $scan)
          <tr>
            <td><code>{{ $scan->target }}</code></td>
            <td><span class="badge badge-info">{{ strtoupper($scan->scan_type) }}</span></td>
            <td>@if($scan->risk_score)<span class="badge badge-{{ $scan->risk_score==='CRITIQUE'?'critical':($scan->risk_score==='ÉLEVÉ'?'high':($scan->risk_score==='MOYEN'?'medium':'success')) }}">{{ $scan->risk_score }}</span>@else —@endif</td>
            <td style="font-family:var(--mono);color:{{ $scan->vulnerabilities_found>0?'var(--red)':'var(--green)' }}">{{ $scan->vulnerabilities_found }}</td>
            <td><a href="{{ route('scanner.results',$scan->id) }}" class="btn btn-ghost btn-sm">Voir</a></td>
          </tr>
          @empty<tr><td colspan="5" class="empty-state">Aucun scan</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
document.getElementById('scanForm').addEventListener('submit',function(){
  document.getElementById('scanBtn').disabled=true;document.getElementById('scanBtn').textContent='⏳ Scan...';
  document.getElementById('scanProg').style.display='block';
  let p=0;const iv=setInterval(()=>{p+=Math.random()*15;if(p>95)p=95;document.getElementById('pct').textContent=Math.round(p);document.getElementById('pBar').style.width=p+'%';if(p>=95)clearInterval(iv);},600);
});
</script>
@endpush
