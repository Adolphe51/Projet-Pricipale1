@extends('layouts.app')
@section('title','Sécurité')
@section('page-title','🔐 JOURNAL DE <span>SÉCURITÉ</span>')
@section('content')
<div style="margin-bottom:16px"><a href="{{ route('security.live') }}" class="btn btn-primary">📡 Vue temps réel</a></div>
<div class="card">
  <div class="card-head"><div class="card-head-title">Événements de sécurité</div></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Heure</th><th>Type</th><th>Action</th><th>IP</th><th>Sévérité</th></tr></thead>
      <tbody>
        @forelse($events as $e)
        <tr>
          <td style="font-family:var(--mono);font-size:10px;color:var(--muted)">{{ $e->created_at->format('d/m H:i:s') }}</td>
          <td><span class="badge badge-info">{{ strtoupper($e->type) }}</span></td>
          <td style="font-size:12px">{{ $e->action }}</td>
          <td><code>{{ $e->source_ip ?? '—' }}</code></td>
          <td><span class="badge badge-{{ $e->severity==='critical'?'critical':($e->severity==='high'?'high':($e->severity==='medium'?'medium':'low')) }}">{{ strtoupper($e->severity) }}</span></td>
        </tr>
        @empty<tr><td colspan="5" class="empty-state">Aucun événement</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($events->hasPages())<div style="padding:14px">{{ $events->links() }}</div>@endif
</div>
@endsection
