@extends('layouts.admin')

@section('title', 'Réservation — ' . $message->name)

@section('content')
  <div class="admin-topbar">
    <h1>Réservation de {{ $message->name }}</h1>
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary">← Retour</a>
  </div>

  <div class="row g-3">
    <div class="col-md-8">
      <div class="form-section">
        <h2>Message</h2>
        <p style="white-space:pre-line;font-size:1rem;line-height:1.6;margin-bottom:0;">{{ $message->message }}</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="form-section">
        <h2>Contact</h2>
        <p><strong style="font-size:1.05rem;">{{ $message->name }}</strong></p>
        <p>📞 <a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}">{{ $message->phone }}</a></p>
        @if($message->email)
          <p>📧 <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
        @endif

        <hr>
        <p class="mb-1"><strong>Sujet :</strong> {{ $message->topic_label }}</p>
        <p class="mb-1"><strong>Reçu :</strong> {{ $message->created_at->format('d/m/Y à H:i') }}</p>

        @if($listing)
          <hr>
          <p class="mb-2"><strong>Bien concerné :</strong></p>
          <a href="{{ route('properties.show', $listing) }}" target="_blank" class="d-block text-decoration-none mb-2">
            <img src="{{ $listing->image_url }}" alt="" style="width:100%;border-radius:8px;margin-bottom:.5rem;">
            <strong class="text-dark">{{ $listing->title }}</strong><br>
            <small class="text-muted">{{ $listing->display_price }}</small>
          </a>
        @endif

        <hr>
        <div class="d-flex flex-column gap-2">
          {{-- WhatsApp reply --}}
          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->phone) }}?text={{ urlencode('Bonjour ' . $message->name . ', merci pour votre demande concernant ' . ($listing?->title ?? 'notre bien') . '. Quand seriez-vous disponible pour une visite ?') }}"
             target="_blank"
             rel="noopener"
             class="btn btn-success">
            <svg viewBox="0 0 24 24" fill="currentColor" style="width:1em;height:1em;vertical-align:-.15em;margin-right:.4em;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/></svg>
            Répondre sur WhatsApp
          </a>

          <a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}" class="btn btn-outline-secondary">
            Appeler
          </a>

          <form method="POST" action="{{ route('admin.reservations.destroy', $message) }}" onsubmit="return confirm('Supprimer ce message ?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger w-100">Supprimer</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection