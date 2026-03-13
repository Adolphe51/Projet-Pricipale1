@extends('layouts.app')
@section('title','Étudiants')
@section('page-title','👨‍🎓 GESTION DES <span>ÉTUDIANTS</span>')
@section('content')
<div class="card">
  <div class="card-head"><div class="card-head-title">Liste des étudiants ({{ $etudiants->total() }})</div><a href="{{ route('etudiants.create') }}" class="btn btn-primary btn-sm">+ Ajouter</a></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Matricule</th><th>Nom</th><th>Filière</th><th>Niveau</th><th>Université</th><th>Stages</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($etudiants as $e)
        <tr>
          <td><code>{{ $e->matricule }}</code></td>
          <td style="font-weight:600">{{ $e->full_name }}</td>
          <td style="color:var(--muted)">{{ $e->filiere }}</td>
          <td><span class="badge badge-info">{{ $e->niveau }}</span></td>
          <td style="color:var(--muted);font-size:12px">{{ $e->universite }}</td>
          <td style="font-family:var(--mono)">{{ $e->stages_count }}</td>
          <td style="display:flex;gap:5px"><a href="{{ route('etudiants.show',$e->id) }}" class="btn btn-ghost btn-sm">👁</a><a href="{{ route('etudiants.edit',$e->id) }}" class="btn btn-ghost btn-sm">✏️</a></td>
        </tr>
        @empty<tr><td colspan="7" class="empty-state">Aucun étudiant</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($etudiants->hasPages())<div style="padding:14px">{{ $etudiants->links() }}</div>@endif
</div>
@endsection
