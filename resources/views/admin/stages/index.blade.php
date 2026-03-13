@extends('layouts.app')
@section('title','Stages')
@section('page-title','🎓 GESTION DES <span>STAGES</span>')
@section('content')
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat cyan"><div class="stat-icon">📋</div><div class="stat-val">{{ $stats['total'] }}</div><div class="stat-label">Total</div></div>
  <div class="stat yellow"><div class="stat-icon">⏳</div><div class="stat-val">{{ $stats['en_attente'] }}</div><div class="stat-label">En attente</div></div>
  <div class="stat green"><div class="stat-icon">▶️</div><div class="stat-val">{{ $stats['en_cours'] }}</div><div class="stat-label">En cours</div></div>
  <div class="stat orange"><div class="stat-icon">✅</div><div class="stat-val">{{ $stats['termines'] }}</div><div class="stat-label">Terminés</div></div>
</div>
<div class="card">
  <div class="card-head">
    <div class="card-head-title">Liste des stages</div>
    <div style="display:flex;gap:8px">
      <input type="text" placeholder="🔍 Rechercher..." style="width:220px" oninput="filterTable(this.value)" id="search">
      <a href="{{ route('stages.create') }}" class="btn btn-primary btn-sm">+ Nouveau</a>
    </div>
  </div>
  <div class="table-wrap">
    <table id="stTable">
      <thead><tr><th>Réf.</th><th>Étudiant</th><th>Entreprise</th><th>Type</th><th>Période</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($stages as $s)
        <tr>
          <td><code>{{ $s->reference }}</code></td>
          <td style="font-weight:600">{{ $s->etudiant->full_name ?? '—' }}<div style="font-size:11px;color:var(--muted)">{{ $s->etudiant->filiere ?? '' }}</div></td>
          <td style="color:var(--muted)">{{ $s->entreprise->nom ?? '—' }}</td>
          <td><span class="badge badge-info">{{ ucfirst(str_replace('_',' ',$s->type)) }}</span></td>
          <td style="font-size:11px;color:var(--muted)">{{ $s->date_debut?->format('d/m/Y') ?? '—' }}<br>→ {{ $s->date_fin?->format('d/m/Y') ?? '—' }}</td>
          <td><span class="badge badge-{{ $s->statut_color }}">{{ ucfirst($s->statut) }}</span></td>
          <td style="display:flex;gap:5px">
            <a href="{{ route('stages.show',$s->id) }}" class="btn btn-ghost btn-sm">👁</a>
            <a href="{{ route('stages.edit',$s->id) }}" class="btn btn-ghost btn-sm">✏️</a>
            @if($s->statut==='en_attente')
            <form method="POST" action="{{ route('stages.valider',$s->id) }}">@csrf<button class="btn btn-success btn-sm" onclick="return confirm('Valider ?')">✅</button></form>
            @endif
          </td>
        </tr>
        @empty<tr><td colspan="7" class="empty-state">Aucun stage</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($stages->hasPages())<div style="padding:14px">{{ $stages->links() }}</div>@endif
</div>
@endsection
@push('scripts')
<script>function filterTable(q){document.querySelectorAll('#stTable tbody tr').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(q.toLowerCase())?'':'none';});}</script>
@endpush
