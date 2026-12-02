@props(['listing'])

<article class="rental-card"
         data-listing
         data-id="{{ $listing->id }}"
         data-beds="{{ $listing->beds ?? 0 }}"
         data-price="{{ $listing->purpose === 'rent' ? ($listing->rent_monthly ?? 0) : ($listing->price ?? 0) }}"
         data-area="{{ $listing->area_m2 ?? $listing->lot_m2 ?? 0 }}"
         data-type="{{ $listing->type }}"
         data-purpose="{{ $listing->purpose }}"
         data-hood="{{ $listing->neighborhood }}"
         data-listed="{{ $listing->listed_at->toDateString() }}">
  <div class="rental-media">
    <img src="{{ $listing->image_url }}" alt="{{ $listing->image_alt }}"
         width="720" height="540" loading="lazy">
    <span class="pill {{ $listing->status_pill_class }}">{{ $listing->status_label }}</span>
    <span class="rental-price">{{ $listing->display_price }}</span>
  </div>
  <div class="rental-body">
    <p class="rental-hood">
      {{ $listing->neighborhood }} &middot; {{ $listing->type_label }}
      @if ($listing->purpose === 'rent') &middot; Location @else &middot; Vente @endif
    </p>
    <h3><a href="{{ route('properties.show', $listing) }}">{{ $listing->title }}</a></h3>

    <ul class="rental-facts">
      @if ($listing->type === 'land')
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="M4 9h3M4 14h3M9 4v3M14 4v3"/></svg> {{ number_format($listing->lot_m2 ?? 0, 0, ',', ' ') }} m²</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/></svg> {{ $listing->zoning ?? '—' }}</li>
        <li>{{ $listing->buildable ? 'Constructible' : 'Non constructible' }}</li>
      @else
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18V7M3 13h18v5M21 13a3 3 0 0 0-3-3h-7v3"/><circle cx="7" cy="10" r="1.6"/></svg> {{ $listing->beds }} ch.</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M6 12V6a2 2 0 0 1 4 0M6 19l-1 2M18 19l1 2"/></svg> {{ $listing->baths }} SDB</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="M4 9h3M4 14h3M9 4v3M14 4v3"/></svg> {{ number_format($listing->area_m2 ?? 0, 0, ',', ' ') }} m²</li>
      @endif
    </ul>

    <div class="rental-foot">
      <span>{{ $listing->charges_label }}</span>
      <span>{{ $listing->feature }}</span>
    </div>
  </div>
</article>