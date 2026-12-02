@extends('layouts.app')

@section('title', $listing->title . ' — ' . $listing->neighborhood . ' | La Perle Immobilière')
@section('meta_description', \Illuminate\Support\Str::limit($listing->description ?? 'Bien immobilier à vendre ou à louer en Tunisie avec La Perle Immobilière.', 155))

@section('content')
  <x-success-toast /> 

  <div class="container pt-4 pt-lg-5">
    <ol class="crumbs" aria-label="Breadcrumb">
      <li><a href="{{ route('home') }}">Accueil</a></li>
      <li><a href="{{ route('properties.index') }}">Biens</a></li>
      <li aria-current="page">{{ $listing->title }}</li>
    </ol>

    {{-- ============== GALLERY ============== --}}
    <div class="gallery" data-gallery>
      @php $galleryImages = $listing->gallery_images; @endphp
      @foreach ($galleryImages as $i => $img)
        <button type="button" data-index="{{ $i }}" aria-label="Photo {{ $i + 1 }} sur {{ count($galleryImages) }}">
          <img src="{{ $img['src'] }}" alt="{{ $img['alt'] }}" width="1200" height="800" @if($i > 0) loading="lazy" @endif>
          @if($i === min(4, count($galleryImages) - 1))
            <span class="gallery-count">{{ count($galleryImages) }} photos</span>
          @endif
        </button>
      @endforeach
    </div>
  </div>

  <dialog class="lightbox" id="lightbox" aria-label="Photo viewer">
    <figure>
      <img src="{{ $listing->image_url }}" alt="" width="1200" height="800">
      <figcaption aria-live="polite"></figcaption>
    </figure>
    <button type="button" class="lb-btn lb-close" aria-label="Close photo viewer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
    <button type="button" class="lb-btn lb-prev" aria-label="Previous photo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
    <button type="button" class="lb-btn lb-next" aria-label="Next photo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
  </dialog>

  <div class="container py-5">
    <div class="listing-layout">
      
      {{-- ============== LEFT COLUMN ============== --}}
      <div>
        <div class="listing-title">
          <span class="eyebrow">
            {{ $listing->neighborhood }} &middot; {{ $listing->type_label }}
            @if($listing->purpose === 'rent')
              &middot; Location
              @if($listing->rental_type_label)
                <span class="pill {{ $listing->rental_type_pill_class }}" style="font-size:.7rem;padding:.15rem .45rem;margin-left:.25rem">
                  {{ $listing->rental_type_label }}
                </span>
              @endif
            @else
              &middot; Vente
            @endif
          </span>
          <h1>{{ $listing->title }}</h1>
          <p class="listing-addr">{{ $listing->address }}, {{ $listing->neighborhood }}{{ $listing->gouvernorat ? ', ' . $listing->gouvernorat : '' }}</p>
        </div>

        <dl class="facts">
          @if($listing->type === 'land')
            <div><dt>Surface</dt><dd>{{ number_format($listing->lot_m2 ?? 0, 0, ',', ' ') }} m²</dd></div>
            <div><dt>Zoning</dt><dd>{{ $listing->zoning ?? '—' }}</dd></div>
            <div><dt>Constructible</dt><dd>{{ $listing->buildable ? 'Oui' : 'Non' }}</dd></div>
          @else
            <div><dt>Chambres</dt><dd>{{ $listing->beds }}</dd></div>
            <div><dt>Salles de bain</dt><dd>{{ $listing->baths }}</dd></div>
            <div><dt>Surface</dt><dd>{{ number_format($listing->area_m2 ?? 0, 0, ',', ' ') }} m²</dd></div>
          @endif
          <div><dt>{{ $listing->purpose === 'rent' ? 'Loyer' : 'Prix demandé' }}</dt><dd>{{ $listing->display_price }}</dd></div>
        </dl>

        <section class="listing-section">
          <h2>À propos de ce bien</h2>
          <p>{{ $listing->description }}</p>

          {{-- ============== AMENITIES ============== --}}
          @if($listing->amenities && count($listing->amenities) > 0)
            <section class="listing-section mt-5">
              <h2 class="mb-4">Les atouts du bien</h2>
              <div class="row g-3">
                @foreach($listing->amenities as $amenity)
                  <div class="col-12 col-sm-6 col-lg-4">
                    <div class="d-flex align-items-center gap-2 py-2">
                      <div style="background:#fdf8ef; border-radius:50%; width:24px; height:24px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#d6a04a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:12px;height:12px;"><path d="M20 6 9 17l-5-5"/></svg>
                      </div>
                      <span style="font-size:.95rem; font-weight:500; color:#333;">{{ $amenity }}</span>
                    </div>
                  </div>
                @endforeach
              </div>
            </section>
          @endif

          {{-- ============== DETAIL LIST ============== --}}
          <dl class="detail-list mt-4">
            <div><dt>Statut</dt><dd>{{ $listing->status_label }}</dd></div>
            <div><dt>Jours sur le marché</dt><dd>{{ $listing->listed_at->diffInDays(now()) }}</dd></div>
            <div><dt>Type</dt><dd>{{ $listing->type_label }}</dd></div>
            <div><dt>{{ $listing->purpose === 'rent' ? 'Charges' : 'Charges copropriété' }}</dt><dd>{{ $listing->charges_label }}</dd></div>
            
            @if($listing->purpose === 'rent')
              <div><dt>Type de location</dt><dd>{{ $listing->rental_type_label ?? '—' }}</dd></div>
              
              @if($listing->rental_type === 'seasonal')
                @if($listing->price_per_night)
                  <div><dt>Prix par nuit</dt><dd>{{ number_format($listing->price_per_night, 0, ',', ' ') }} DT</dd></div>
                @endif
                @if($listing->seasonal_period)
                  <div><dt>Période</dt><dd>{{ $listing->seasonal_period }}</dd></div>
                @endif
              @else
                <div><dt>Caution</dt><dd>{{ $listing->deposit ? number_format($listing->deposit, 0, ',', ' ') . ' DT' : '—' }}</dd></div>
                <div><dt>Durée du bail</dt><dd>{{ $listing->lease_term ?? '—' }}</dd></div>
              @endif
              
              <div><dt>Meublé</dt><dd>{{ $listing->furnished ? 'Oui' : 'Non' }}</dd></div>
              <div><dt>Animaux</dt><dd>{{ $listing->pets_allowed ? 'Acceptés' : 'Non acceptés' }}</dd></div>
            @endif

            @if($listing->etage)<div><dt>Étage</dt><dd>{{ $listing->etage }}</dd></div>@endif
            @if($listing->titre_foncier)<div><dt>Titre foncier</dt><dd>{{ $listing->titre_foncier }}</dd></div>@endif
            <div><dt>Publié le</dt><dd>{{ $listing->listed_at->format('d/m/Y') }}</dd></div>
          </dl>
        </section>
      </div>

      {{-- ============== RIGHT COLUMN (SIDEBAR) ============== --}}
      <aside>
        <div class="panel" style="position: sticky; top: 1.5rem;">
          <div class="panel-head">
            <h2 class="fs-5 mb-0">{{ $listing->display_price }}</h2>
            <span class="pill {{ $listing->status_pill_class }}">{{ $listing->status_label }}</span>
          </div>
          <p class="text-muted-k small mb-3">
            @if($listing->type === 'land')
              {{ number_format($listing->lot_m2 ?? 0, 0, ',', ' ') }} m² &middot; {{ $listing->zoning ?? '—' }}
            @else
              {{ $listing->beds }} ch. &middot; {{ $listing->baths }} SDB &middot; {{ number_format($listing->area_m2 ?? 0, 0, ',', ' ') }} m²
            @endif
            &middot; {{ $listing->charges_label }}
          </p>
          
          {{-- TRIGGER MODAL BUTTON --}}
          <button type="button" class="btn btn-key w-100 mb-2" data-bs-toggle="modal" data-bs-target="#visitModal">
            {{ $listing->purpose === 'rent' ? 'Demander une visite' : 'Planifier une visite' }}
          </button>

          <a href="{{ route('contact') }}?topic=dossier&listing={{ $listing->slug }}" class="btn btn-line w-100">
            Demander le dossier
          </a>
          
          <hr class="my-4">
          
          {{-- Agent Card --}}
          <div class="d-flex align-items-center gap-3">
            <span class="avatar brass" aria-hidden="true">LP</span>
            <div>
              <strong class="d-block">La Perle Immobilière</strong>
              <span class="text-muted-k small">Agent immobilier</span>
            </div>
          </div>
          <ul class="footer-contact mt-3 mb-0">
            <li><a href="tel:+21672282120">(+216) 72 282 120</a></li>
            <li><a href="mailto:contact@laperle-immobiliere.com">contact@laperle-immobiliere.com</a></li>
          </ul>
        </div>
      </aside>

    </div>
  </div>

  {{-- ============== VISIT MODAL ============== --}}
  <div class="modal fade" id="visitModal" tabindex="-1" aria-labelledby="visitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius:12px;border:none;overflow:hidden;">
        <div class="modal-header" style="background:#17423a;color:#fff;border:none;padding:1.25rem 1.5rem;">
          <h5 class="modal-title" id="visitModalLabel" style="font-family:'Bricolage Grotesque',sans-serif;font-weight:700;">
            {{ $listing->purpose === 'rent' ? 'Demander une visite' : 'Planifier une visite' }}
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4" style="background:#fdfdf9;">

          {{-- @if(session('status'))
            <div class="alert alert-success mb-4" role="status" style="font-size:.9rem;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1.1em;height:1.1em;vertical-align:-0.2em;margin-right:.4em"><path d="M20 6 9 17l-5-5"/></svg>
              {{ session('status') }}
            </div>
          @endif --}}

          <p class="text-muted mb-4" style="font-size:.9rem;">
            Remplissez ce formulaire pour organiser une visite de :<br>
            <strong style="color:#17423a;">{{ $listing->title }}</strong>
          </p>

          <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <input type="hidden" name="topic" value="visite">
            <input type="hidden" name="listing_slug" value="{{ $listing->slug }}">

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label" for="visit-name" style="font-size:.85rem;font-weight:600;">Nom et prénom *</label>
                <input type="text" name="name" id="visit-name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required>
                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
              </div>

              <div class="col-md-6">
                <label class="form-label" for="visit-phone" style="font-size:.85rem;font-weight:600;">Téléphone *</label>
                <input type="tel" name="phone" id="visit-phone"
                       class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone') }}" placeholder="+216 ..." required>
                @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
              </div>

              <div class="col-md-6">
                {{-- EMAIL IS NOW OPTIONAL --}}
                <label class="form-label" for="visit-email" style="font-size:.85rem;font-weight:600;">Email <span class="text-muted fw-normal">(optionnel)</span></label>
                <input type="email" name="email" id="visit-email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}">
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
              </div>

              <div class="col-12">
                <label class="form-label" for="visit-message" style="font-size:.85rem;font-weight:600;">Message / Disponibilités *</label>
                <textarea name="message" id="visit-message"
                          class="form-control @error('message') is-invalid @enderror"
                          rows="3" required placeholder="ex: Disponible samedi matin ou en fin d'après-midi.">{{ old('message') }}</textarea>
                @error('message')<span class="invalid-feedback">{{ $message }}</span>@enderror
              </div>
            </div>

            <button type="submit" class="btn btn-key w-100 mt-4">Envoyer la demande</button>
            <p class="text-center text-muted mt-3 mb-0" style="font-size:.75rem;">Réponse sous 24h ouvrées.</p>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- Auto-open modal on validation error --}}
  @if($errors->any())
    @push('scripts')
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('visitModal')).show();
      });
    </script>
    @endpush
  @endif

@endsection