@extends('layouts.app')
@section('title','Détail Attaque')
@section('page-title','🔍 DÉTAIL <span>ATTAQUE</span>')
@section('content')
<div style="margin-bottom:16px;display:flex;gap:10px">
  <span class="badge badge-{{ $attack->severity }}" style="font-size:13px;padding:6px 14px">{{ strtoupper($attack->severity) }}</span>
  <a href="{{ route('attacks.index') }}" class="btn btn-ghost btn-sm">← Retour</a>
  <form method="POST" action="{{ route('security.block') }}" style="margin-left:auto">@csrf<input type="hidden" name="ip" value="{{ $attack->ip_address }}"><input type="hidden" name="reason" value="Attaque {{ $attack->type }}"><button class="btn btn-danger btn-sm">🚫 Bloquer cette IP</button></form>
</div>
<div class="g2" style="margin-bottom:16px">
  <div class="card"><div class="card-head"><div class="card-head-title">📍 Attaquant</div></div><div class="card-body">
    <div style="display:flex;flex-direction:column;gap:10px">
      @foreach(['ip_address'=>'IP','country'=>'Pays','city'=>'Ville','isp'=>'ISP','user_agent'=>'User Agent','created_at'=>'Date'] as $k=>$l)
      <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0;border-bottom:1px solid var(--border)">
        <span style="color:var(--muted);font-size:11px">{{ $l }}</span>
        <span style="{{ $k==='ip_address'?'font-family:var(--mono);color:var(--cyan)':'' }}">{{ $attack->$k ?? '—' }}</span>
      </div>
      @endforeach
    </div>
  </div></div>
  <div class="card"><div class="card-head"><div class="card-head-title">⚔️ Attaque</div></div><div class="card-body">
    @if($attack->payload)<div style="background:#000;border:1px solid rgba(255,45,85,0.3);border-radius:8px;padding:14px;font-family:var(--mono);font-size:12px;color:var(--red);word-break:break-all;margin-bottom:14px">{{ $attack->payload }}</div>@endif
    @if($attack->defense_action)<div style="background:rgba(0,255,136,0.05);border:1px solid rgba(0,255,136,0.2);border-radius:8px;padding:14px;font-size:13px;color:var(--green)">🛡️ {{ $attack->defense_action }}</div>@endif
  </div></div>
</div>
@endsection
