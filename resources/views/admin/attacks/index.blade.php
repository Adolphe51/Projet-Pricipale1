@extends('layouts.app')
@section('title','Attaques')
@section('page-title','⚔️ ATTAQUES <span>DÉTECTÉES</span>')
@section('content')
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat red"><div class="stat-icon">⚔️</div><div class="stat-val">{{ $stats['total'] }}</div><div class="stat-label">Total</div></div>
  <div class="stat orange"><div class="stat-icon">🔥</div><div class="stat-val">{{ $stats['today'] }}</div><div class="stat-label">Aujourd'hui</div></div>
  <div class="stat red"><div class="stat-icon">🚨</div><div class="stat-val">{{ $stats['critical'] }}</div><div class="stat-label">Critiques</div></div>
  <div class="stat cyan"><div class="stat-icon">🛡️</div><div class="stat-val">{{ $stats['blocked'] }}</div><div class="stat-label">Bloquées</div></div>
</div>
<div class="card">
  <div class="card-head">
    <div class="card-head-title">Liste des attaques détectées</div>
    <div style="display:flex;gap:8px">
      <input type="text" id="search" placeholder="🔍 Rechercher IP, type..." style="width:220px" oninput="filterTable(this.value)">
      <form method="POST" action="{{ route('attacks.clear') }}">@csrf<button class="btn btn-danger btn-sm" onclick="return confirm('Effacer tout ?')">🗑 Tout effacer</button></form>
    </div>
  </div>
  <div class="table-wrap">
    <table id="attacksTable">
      <thead><tr><th>Heure</th><th>IP</th><th>Type</th><th>Pays</th><th>Sévérité</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($attacks as $a)
        <tr>
          <td style="font-family:var(--mono);font-size:10px;color:var(--muted)">{{ $a->created_at->format('d/m H:i:s') }}</td>
          <td><code>{{ $a->ip_address }}</code></td>
          <td>{{ $a->type_icon }} {{ str_replace('_',' ',ucfirst($a->type)) }}</td>
          <td style="color:var(--muted)">{{ $a->country ?? '—' }}</td>
          <td><span class="badge badge-{{ $a->severity }}">{{ strtoupper($a->severity) }}</span></td>
          <td><span class="badge badge-{{ $a->status==='blocked'?'danger':($a->status==='redirected'?'info':'warning') }}">{{ $a->status }}</span></td>
          <td style="display:flex;gap:6px">
            <a href="{{ route('attacks.show',$a->id) }}" class="btn btn-ghost btn-sm">👁 Voir</a>
            <form method="POST" action="{{ route('attacks.destroy',$a->id) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">🗑</button></form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="empty-state">✅ Aucune attaque enregistrée</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($attacks->hasPages())<div style="padding:14px">{{ $attacks->links() }}</div>@endif
</div>
@endsection
@push('scripts')
<script>
function filterTable(q) {
  document.querySelectorAll('#attacksTable tbody tr').forEach(r => {
    r.style.display = r.textContent.toLowerCase().includes(q.toLowerCase()) ? '' : 'none';
  });
}
</script>
@endpush
