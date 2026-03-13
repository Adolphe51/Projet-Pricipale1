@extends('layouts.app')
@section('title','IPs Bloquées')
@section('page-title','🚫 IPs <span>BLOQUÉES</span>')
@section('content')
<div class="card">
  <div class="card-head"><div class="card-head-title">IPs Bloquées ({{ $blocked->total() }})</div></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>IP</th><th>Raison</th><th>Attaques</th><th>Expire</th><th>Type</th><th>Action</th></tr></thead>
      <tbody>
        @forelse($blocked as $b)
        <tr>
          <td><code style="color:var(--red)">{{ $b->ip_address }}</code></td>
          <td style="font-size:12px">{{ $b->reason }}</td>
          <td style="font-family:var(--mono)">{{ $b->attack_count }}</td>
          <td style="font-size:12px;color:var(--muted)">{{ $b->is_permanent ? '♾️ Permanent' : ($b->blocked_until?->format('d/m/Y H:i') ?? '—') }}</td>
          <td><span class="badge badge-{{ $b->is_permanent?'danger':'warning' }}">{{ $b->is_permanent?'PERMANENT':'TEMPORAIRE' }}</span></td>
          <td><form method="POST" action="{{ route('security.unblock') }}">@csrf<input type="hidden" name="ip" value="{{ $b->ip_address }}"><button class="btn btn-success btn-sm">✅ Débloquer</button></form></td>
        </tr>
        @empty<tr><td colspan="6" class="empty-state">✅ Aucune IP bloquée</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($blocked->hasPages())<div style="padding:14px">{{ $blocked->links() }}</div>@endif
</div>
@endsection
