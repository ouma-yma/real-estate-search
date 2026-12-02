@extends('layouts.admin')

@section('title', 'Biens')

@section('content')
  <div class="admin-topbar">
    <h1>Biens ({{ $listings->total() }})</h1>
    <a href="{{ route('admin.listings.create') }}" class="btn-admin-primary">+ Nouveau bien</a>
  </div>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
      <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Rechercher…">
    </div>
    <div class="col-md-2">
      <select name="purpose" class="form-select">
        <option value="">Toutes offres</option>
        <option value="sale" @selected(request('purpose')==='sale')>Vente</option>
        <option value="rent" @selected(request('purpose')==='rent')>Location</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="type" class="form-select">
        <option value="">Tous types</option>
        @foreach(['apartment'=>'Appartement','villa'=>'Villa','house'=>'Maison','duplex'=>'Duplex','land'=>'Terrain','commercial'=>'Local','building'=>'Immeuble'] as $v=>$l)
          <option value="{{ $v }}" @selected(request('type')===$v)>{{ $l }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filtrer</button></div>
  </form>

  <div class="admin-table">
    <table class="table">
      <thead>
        <tr>
          <th style="width:64px"></th>
          <th>Bien</th>
          <th>Type</th>
          <th>Offre</th>
          <th>Statut</th>
          <th>Prix</th>
          <th style="width:180px"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($listings as $l)
          <tr>
            <td><img src="{{ $l->image_url }}" alt="" class="thumb"></td>
            <td>
              <strong>{{ $l->title }}</strong><br>
              <small class="text-muted">{{ $l->neighborhood }}</small>
            </td>
            <td>{{ $l->type_label }}</td>
            <td>{{ $l->purpose === 'rent' ? 'Location' : 'Vente' }}</td>
            <td><span class="pill {{ $l->status_pill_class }}">{{ $l->status_label }}</span></td>
            <td><strong>{{ $l->display_price }}</strong></td>
            <td class="text-end">
              <a href="{{ route('properties.show', $l) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Voir</a>
              <a href="{{ route('admin.listings.edit', $l) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
              <form action="{{ route('admin.listings.destroy', $l) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer « {{ $l->title }} » ?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Suppr.</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-4 text-muted">Aucun bien trouvé.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">{{ $listings->links() }}</div>
@endsection