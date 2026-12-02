@extends('layouts.app')

@section('title', 'Biens immobiliers en Tunisie — La Perle Immobilière')
@section('meta_description', 'Parcourez les appartements, villas et terrains à vendre ou à louer en Tunisie avec La Perle Immobilière. Filtrez par chambres, prix, type, quartier et type de location.')

@section('content')

  @php
    $purpose     = request('purpose', '');
    $rentalType  = request('rental_type', '');
    $bedsVal     = request('beds');
    $typeVal     = request('type', '');
    $sortVal     = request('sort', 'newest');
    $hoodVal     = (array) request('hood', []);

    $isRent     = $purpose === 'rent';
    $isSale     = $purpose === 'sale';
    $isSeasonal = $isRent && $rentalType === 'seasonal';

    // Slider bounds — sale / annual rent / seasonal per-night
    if ($isSale) {
        $minBound = 50000; $maxBound = 2000000; $step = 25000; $currency = 'DT';
    } elseif ($isSeasonal) {
        $minBound = 50; $maxBound = 1000; $step = 25; $currency = 'DT/nuit';
    } elseif ($isRent) {
        $minBound = 200; $maxBound = 10000; $step = 100; $currency = 'DT/mois';
    } else {
        $minBound = 0; $maxBound = 2000000; $step = 10000; $currency = 'DT';
    }

    $minVal = request('min', $minBound);
    $maxVal = request('max', $maxBound);
  @endphp

  <section class="page-hero plan-grid" aria-labelledby="page-title">
    <div class="container">
      <div class="page-hero-grid">
        <div>
          <ol class="crumbs" aria-label="Breadcrumb">
            <li><a href="{{ route('home') }}">Accueil</a></li>
            <li aria-current="page">Biens</li>
          </ol>
          <h1 id="page-title">Biens immobiliers en Tunisie</h1>
          <p>Appartements, villas et terrains proposés par La Perle Immobilière. Vente, location annuelle et location saisonnière à Hammamet et sur la côte du Cap Bon.</p>
        </div>
        <div class="hero-facts">
          <div><strong>{{ $stats['active'] }}</strong><span>Biens disponibles</span></div>
          <div><strong>{{ $stats['median_dom'] }} jours</strong><span>Délai moyen de vente</span></div>
          <div><strong>{{ $stats['sale_to_list'] }}%</strong><span>Ratio vente/prix affiché</span></div>
          <div><strong>{{ $stats['open_houses'] }}</strong><span>Portes ouvertes ce week-end</span></div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-sm" aria-label="Recherche de biens">
    <div class="container">
      <div class="rentals-layout">

        {{-- ================= FILTERS ================= --}}
        <aside class="filters" id="filters" aria-labelledby="filters-title">
          <h2 id="filters-title">
            <span class="d-inline-flex align-items-center gap-2">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg>
              Filtres
            </span>
            <button type="button" class="btn btn-line btn-sm filters-toggle" aria-expanded="false" aria-controls="filters-body">Afficher les filtres</button>
          </h2>

          <form class="filters-body" id="filters-body" method="GET" action="{{ route('properties.index') }}">

            {{-- PURPOSE --}}
            <fieldset class="filter-group">
              <legend>Offre</legend>
              <div class="chip-set">
                <div class="chip">
                  <input type="radio" name="purpose" id="p-all" value="" {{ $purpose === '' ? 'checked' : '' }}>
                  <label for="p-all">Tous</label>
                </div>
                <div class="chip">
                  <input type="radio" name="purpose" id="p-sale" value="sale" {{ $purpose === 'sale' ? 'checked' : '' }}>
                  <label for="p-sale">Vente</label>
                </div>
                <div class="chip">
                  <input type="radio" name="purpose" id="p-rent" value="rent" {{ $purpose === 'rent' ? 'checked' : '' }}>
                  <label for="p-rent">Location</label>
                </div>
              </div>
            </fieldset>

            {{-- RENTAL TYPE — shown only when purpose = rent --}}
            @if ($isRent)
              <fieldset class="filter-group">
                <legend>Type de location</legend>
                <div class="chip-set">
                  <div class="chip">
                    <input type="radio" name="rental_type" id="rt-all" value="" {{ $rentalType === '' ? 'checked' : '' }}>
                    <label for="rt-all">Toutes</label>
                  </div>
                  <div class="chip">
                    <input type="radio" name="rental_type" id="rt-annual" value="annual" {{ $rentalType === 'annual' ? 'checked' : '' }}>
                    <label for="rt-annual">Annuelle</label>
                  </div>
                  <div class="chip">
                    <input type="radio" name="rental_type" id="rt-seasonal" value="seasonal" {{ $rentalType === 'seasonal' ? 'checked' : '' }}>
                    <label for="rt-seasonal">Saisonnière</label>
                  </div>
                </div>
              </fieldset>
            @endif

            {{-- BEDROOMS --}}
            <fieldset class="filter-group">
              <legend>Chambres</legend>
              <div class="chip-set">
                <div class="chip">
                  <input type="radio" name="beds" id="beds-any" value="" {{ !$bedsVal ? 'checked' : '' }}>
                  <label for="beds-any">Peu importe</label>
                </div>
                <div class="chip">
                  <input type="radio" name="beds" id="beds-studio" value="studio" {{ $bedsVal === 'studio' ? 'checked' : '' }}>
                  <label for="beds-studio">Studio</label>
                </div>
                @foreach ([1, 2, 3, 4] as $n)
                  <div class="chip">
                    <input type="radio" name="beds" id="beds-{{ $n }}" value="{{ $n }}" {{ (string) $bedsVal === (string) $n ? 'checked' : '' }}>
                    <label for="beds-{{ $n }}">{{ $n }}+</label>
                  </div>
                @endforeach
              </div>
            </fieldset>

            {{-- PRICE SLIDER --}}
            @if ($isSale || $isRent)
              <fieldset class="filter-group" id="price-group">
                <legend>Prix ({{ $currency }})</legend>
                <div class="range-row">
                  <div style="flex:1">
                    <label for="price-min">
                      Minimum
                      <output id="price-min-out" for="price-min">{{ number_format($minVal, 0, ',', ' ') }} {{ $currency }}</output>
                    </label>
                    <input type="range" class="form-range" id="price-min" name="min"
                           min="{{ $minBound }}" max="{{ $maxBound }}" step="{{ $step }}"
                           value="{{ $minVal }}">
                  </div>
                  <div style="flex:1">
                    <label for="price-max">
                      Maximum
                      <output id="price-max-out" for="price-max">{{ number_format($maxVal, 0, ',', ' ') }} {{ $currency }}</output>
                    </label>
                    <input type="range" class="form-range" id="price-max" name="max"
                           min="{{ $minBound }}" max="{{ $maxBound }}" step="{{ $step }}"
                           value="{{ $maxVal }}">
                  </div>
                </div>
              </fieldset>
            @else
              <div class="filter-group" style="padding:.75rem;background:#f5f5ec;border-radius:8px;font-size:.85rem;color:#5a5a4a">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1em;height:1em;vertical-align:-.15em;margin-right:.25em"><circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5h.01"/></svg>
                Choisissez <strong>Vente</strong> ou <strong>Location</strong> pour filtrer par prix.
              </div>
            @endif

            {{-- TYPE --}}
            <fieldset class="filter-group">
              <legend>Type de bien</legend>
              <label class="visually-hidden" for="ptype">Type de bien</label>
              <select class="form-select" id="ptype" name="type">
                <option value="">Tous les types</option>
                @foreach ([
                  'apartment'  => 'Appartement',
                  'villa'      => 'Villa',
                  'house'      => 'Maison',
                  'duplex'     => 'Duplex',
                  'land'       => 'Terrain',
                  'commercial' => 'Local commercial',
                  'building'   => 'Immeuble',
                ] as $v => $l)
                  <option value="{{ $v }}" {{ $typeVal === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
              </select>
            </fieldset>

            {{-- NEIGHBORHOOD --}}
            @if ($neighborhoods->isNotEmpty())
              <fieldset class="filter-group">
                <legend>Quartier</legend>
                <div class="chip-set">
                  @foreach ($neighborhoods as $hood)
                    @php $id = 'h-' . \Illuminate\Support\Str::slug($hood); @endphp
                    <div class="chip">
                      <input type="checkbox" name="hood[]" id="{{ $id }}" value="{{ $hood }}"
                             {{ in_array($hood, $hoodVal, true) ? 'checked' : '' }}>
                      <label for="{{ $id }}">{{ $hood }}</label>
                    </div>
                  @endforeach
                </div>
              </fieldset>
            @endif

            <input type="hidden" name="sort" value="{{ $sortVal }}">

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-key btn-sm flex-grow-1">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1em;height:1em;vertical-align:-.15em;margin-right:.35em"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                Filtrer
              </button>
              <a href="{{ route('properties.index') }}" class="btn btn-line btn-sm">Réinitialiser</a>
            </div>
          </form>
        </aside>

        {{-- ================= RESULTS ================= --}}
        <div>
          <div class="results-bar">
            <p class="results-count" aria-live="polite" id="results-count">
              <span>{{ $listings->total() }}</span>
              {{ $listings->total() > 1 ? 'biens correspondent' : 'bien correspond' }}
              @if ($listings->total() > $listings->count())
                <small class="d-block text-muted" style="font-size:.8rem">
                  Affichage {{ $listings->firstItem() }}–{{ $listings->lastItem() }} sur {{ $listings->total() }}
                </small>
              @endif
            </p>
            <div class="sort-wrap">
              <label for="sort">Trier par</label>
              <select class="form-select" id="sort">
                <option value="newest" {{ $sortVal === 'newest' ? 'selected' : '' }}>Plus récents</option>
                <option value="price-asc" {{ $sortVal === 'price-asc' ? 'selected' : '' }}>Prix croissant</option>
                <option value="price-desc" {{ $sortVal === 'price-desc' ? 'selected' : '' }}>Prix décroissant</option>
                <option value="size" {{ $sortVal === 'size' ? 'selected' : '' }}>Plus grands d'abord</option>
              </select>
            </div>
          </div>

          <div class="rental-grid" id="rental-grid">
            @forelse ($listings as $listing)
              <x-property-card :listing="$listing" />
            @empty
            @endforelse
          </div>

          @if ($listings->isEmpty())
            <div class="empty-state" id="empty-state" role="status">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/></svg>
              <h2 class="h4">Aucun bien ne correspond à ces filtres</h2>
              <p class="text-muted-k">Essayez une fourchette de prix plus large ou un autre quartier. De nouveaux biens sont ajoutés chaque semaine.</p>
              <a href="{{ route('properties.index') }}" class="btn btn-key btn-sm">Réinitialiser les filtres</a>
            </div>
          @endif

          {{-- CUSTOM PAGINATION --}}
          @if ($listings->hasPages())
            {{ $listings->links('vendor.pagination.clean') }}
          @endif

          <div class="waitlist">
            <div>
              <h2>Vous ne trouvez pas le bien idéal ?</h2>
              <p>Dites-nous ce que vous cherchez et nous vous préviendrons dès qu'une annonce correspondante est publiée.</p>
            </div>
            <a href="{{ route('contact') }}?topic=acheteur" class="btn btn-key">Créer une alerte</a>
          </div>
        </div>

      </div>
    </div>
  </section>

@endsection

@push('scripts')
<script>
  (function () {
    const form = document.getElementById('filters-body');
    if (!form) return;

    // Purpose change — drop rental_type + min + max so the form reloads clean
    document.querySelectorAll('input[name="purpose"]').forEach(el => {
      el.addEventListener('change', () => {
        const fd = new FormData(form);
        fd.delete('min');
        fd.delete('max');
        // Reset rental_type when leaving "Location"
        if (fd.get('purpose') !== 'rent') fd.delete('rental_type');
        const params = new URLSearchParams(fd).toString();
        window.location.href = form.action + '?' + params;
      });
    });

    // Rental type change — drop min/max (different scales for annual vs seasonal)
    document.querySelectorAll('input[name="rental_type"]').forEach(el => {
      el.addEventListener('change', () => {
        const fd = new FormData(form);
        fd.delete('min');
        fd.delete('max');
        const params = new URLSearchParams(fd).toString();
        window.location.href = form.action + '?' + params;
      });
    });

    // Beds / type change: submit immediately
    document.querySelectorAll('input[name="beds"], #ptype').forEach(el => {
      el.addEventListener('change', () => form.submit());
    });

    // Sort
    document.getElementById('sort')?.addEventListener('change', function () {
      form.querySelector('input[name="sort"]').value = this.value;
      form.submit();
    });

    // Price sliders: live label + debounced submit
    const minEl  = document.getElementById('price-min');
    const maxEl  = document.getElementById('price-max');
    const minOut = document.getElementById('price-min-out');
    const maxOut = document.getElementById('price-max-out');
    const currency = @json($currency);

    let debounce;
    const scheduleSubmit = () => {
      clearTimeout(debounce);
      debounce = setTimeout(() => form.submit(), 700);
    };

    const fmt = n => Number(n).toLocaleString('fr-FR').replace(/\u202f|\u00a0/g, ' ');

    const updateLabels = () => {
      if (minEl && maxEl && minOut && maxOut) {
        if (Number(minEl.value) > Number(maxEl.value)) maxEl.value = minEl.value;
        minOut.textContent = fmt(minEl.value) + ' ' + currency;
        maxOut.textContent = fmt(maxEl.value) + ' ' + currency;
      }
    };

    [minEl, maxEl].forEach(el => {
      if (!el) return;
      el.addEventListener('input', updateLabels);
      el.addEventListener('change', scheduleSubmit);
    });

    // Hoods
    document.querySelectorAll('input[name="hood[]"]').forEach(el => {
      el.addEventListener('change', () => form.submit());
    });
  })();
</script>
@endpush