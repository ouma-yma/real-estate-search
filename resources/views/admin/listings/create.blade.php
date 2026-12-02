@extends('layouts.admin')

@section('title', 'Nouveau bien')

@section('content')
  <div class="admin-topbar">
    <h1>Nouveau bien</h1>
    <a href="{{ route('admin.listings.index') }}" class="btn btn-outline-secondary">← Retour</a>
  </div>

  <form action="{{ route('admin.listings.store') }}" method="POST" enctype="multipart/form-data">
    @include('admin.listings._form', ['listing' => new \App\Models\Listing(), 'submitLabel' => 'Créer le bien'])
  </form>
@endsection