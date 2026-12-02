@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
  <div class="admin-topbar">
    <h1>Tableau de bord</h1>
    <a href="{{ route('admin.listings.create') }}" class="btn-admin-primary">+ Nouveau bien</a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
      <div class="stat-card">
        <div class="label">Total biens</div>
        <div class="value">{{ $stats['total'] }}</div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="stat-card">
        <div class="label">En vente</div>
        <div class="value">{{ $stats['sale'] }}</div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="stat-card">
        <div class="label">En location</div>
        <div class="value">{{ $stats['rent'] }}</div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="stat-card">
        <div class="label">Terrains</div>
        <div class="value">{{ $stats['land'] }}</div>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <div class="stat-card">
        <div class="label">Nouveaux cette semaine</div>
        <div class="value">{{ $stats['new_week'] }}</div>
        <div class="sub">Ajoutés au cours des 7 derniers jours</div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="stat-card">
        <div class="label">Vendus / Loués</div>
        <div class="value">{{ $stats['sold'] }}</div>
        <div class="sub">Total fermé</div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 mb-0">Biens récents</h2>
    <a href="{{ route('admin.listings.index') }}" class="text-decoration-none small">Voir tout →</a>
  </div>

  <div class="admin-table">
    <table class="table">
      <thead>
        <tr>
          <th style="width:64px"></th>
          <th>Bien</th>
          <th>Type</th>
          <th>Offre</th>
          <th>Prix</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($recent as $l)
          <tr>
            <td><img src="{{ $l->image_url }}" alt="" class="thumb"></td>
            <td>
              <strong>{{ $l->title }}</strong><br>
              <small class="text-muted">{{ $l->neighborhood }}</small>
            </td>
            <td>{{ $l->type_label }}</td>
            <td>{{ $l->purpose === 'rent' ? 'Location' : 'Vente' }}</td>
            <td><strong>{{ $l->display_price }}</strong></td>
            <td class="text-end">
              <a href="{{ route('properties.show', $l) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Voir</a>
              <a href="{{ route('admin.listings.edit', $l) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-4 text-muted">Aucun bien pour l'instant. <a href="{{ route('admin.listings.create') }}">Créer le premier</a>.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection