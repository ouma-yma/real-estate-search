@extends('layouts.admin')

@section('title', 'Modifier — ' . $listing->title)

@section('content')
  <div class="admin-topbar">
    <h1>Modifier : {{ $listing->title }}</h1>
    <div class="d-flex gap-2">
      <a href="{{ route('properties.show', $listing) }}" target="_blank" class="btn btn-outline-secondary">Voir sur le site</a>
      <a href="{{ route('admin.listings.index') }}" class="btn btn-outline-secondary">← Retour</a>
    </div>
  </div>

  <form action="{{ route('admin.listings.update', $listing) }}" method="POST" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.listings._form', ['submitLabel' => 'Enregistrer les modifications'])
  </form>
@endsection