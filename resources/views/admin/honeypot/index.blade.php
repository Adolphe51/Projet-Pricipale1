@extends('layouts.app')
@section('title','Honeypot')
@section('page-title','🍯 HONEYPOT — <span>LEURRES</span>')
@section('content')
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat yellow"><div class="stat-icon">🍯</div><div class="stat-val">{{ $stats['total'] }}</div><div class="stat-label">Sessions total</div></div>
  <div class="stat red"><div class="stat-icon">🔴</div><div class="stat-val">{{ $stats['active'] }}</div><div class="stat-label">Actives</div></div>
  <div class="stat orange"><div class="stat-icon">⚔️</div><div class="stat-val">{{ $stats['trapped_attacks'] }}</div><div class="stat-label">Attaques piégées</div></div>
</div>
<div class="card">
  <div class="card-head"><div class="card-head-title">Sessions honeypot récentes</div></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Heure</th><th>IP</th><th>Pays</th><th>Durée</th><th>Statut</th></tr></thead>
      <tbody>
        @forelse($sessions as $s)
        <tr>
          <td style="font-family:var(--mono);font-size:10px;color:var(--muted)">{{ $s->created_at->format('d/m H:i') }}</td>
          <td><code>{{ $s->ip_address }}</code></td>
          <td style="color:var(--muted)">{{ $s->country ?? '—' }}</td>
          <td style="font-family:var(--mono)">{{ $s->duration_seconds }}s</td>
          <td><span class="badge badge-{{ $s->is_active?'danger':'success' }}">{{ $s->is_active?'ACTIF':'TERMINÉ' }}</span></td>
        </tr>
        @empty<tr><td colspan="5" class="empty-state">Aucune session honeypot</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
