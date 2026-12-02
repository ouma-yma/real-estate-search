@csrf

@if($errors->any())
  <div class="alert alert-danger">
    <strong>Corrigez les erreurs :</strong>
    <ul class="mb-0 mt-2">
      @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
  </div>
@endif

{{-- ====================== GENERAL ====================== --}}
<div class="form-section">
  <h2>Informations générales</h2>
  <div class="row g-3">
    <div class="col-md-8">
      <label class="form-label" for="title">Titre *</label>
      <input name="title" id="title" class="form-control" value="{{ old('title', $listing->title ?? '') }}" required>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="status">Statut *</label>
      <select name="status" id="status" class="form-select" required>
        @foreach(['active'=>'Disponible','new'=>'Nouveau','open_house'=>'Portes ouvertes','reduced'=>'Prix réduit','pending'=>'Sous compromis','sold'=>'Vendu','rented'=>'Loué'] as $v=>$l)
          <option value="{{ $v }}" {{ old('status', $listing->status ?? 'active') === $v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label" for="purpose">Offre *</label>
      <select name="purpose" id="purpose" class="form-select" required>
        <option value="sale" {{ old('purpose', $listing->purpose ?? 'sale') === 'sale' ? 'selected' : '' }}>Vente</option>
        <option value="rent" {{ old('purpose', $listing->purpose ?? '') === 'rent' ? 'selected' : '' }}>Location</option>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="type">Type *</label>
      <select name="type" id="type" class="form-select" required>
        @foreach(['apartment'=>'Appartement','villa'=>'Villa','house'=>'Maison','duplex'=>'Duplex','land'=>'Terrain','commercial'=>'Local commercial','building'=>'Immeuble'] as $v=>$l)
          <option value="{{ $v }}" {{ old('type', $listing->type ?? 'apartment') === $v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label" for="listed_at">Date de publication *</label>
      <input name="listed_at" id="listed_at" type="date" class="form-control" value="{{ old('listed_at', isset($listing->listed_at) ? $listing->listed_at->toDateString() : now()->toDateString()) }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="feature">Caractéristique principale</label>
      <input name="feature" id="feature" class="form-control" value="{{ old('feature', $listing->feature ?? '') }}" placeholder="Vue mer, piscine…">
    </div>
  </div>
</div>

{{-- ====================== LOCATION ====================== --}}
<div class="form-section">
  <h2>Localisation</h2>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label" for="address">Adresse</label>
      <input name="address" id="address" class="form-control" value="{{ old('address', $listing->address ?? '') }}">
    </div>
    <div class="col-md-6">
      <label class="form-label" for="neighborhood">Quartier *</label>
      <input name="neighborhood" id="neighborhood" class="form-control" value="{{ old('neighborhood', $listing->neighborhood ?? '') }}" required placeholder="Hammamet, La Marsa…">
    </div>
    <div class="col-md-6">
      <label class="form-label" for="delegation">Délégation</label>
      <input name="delegation" id="delegation" class="form-control" value="{{ old('delegation', $listing->delegation ?? '') }}">
    </div>
    <div class="col-md-6">
      <label class="form-label" for="gouvernorat">Gouvernorat</label>
      <input name="gouvernorat" id="gouvernorat" class="form-control" value="{{ old('gouvernorat', $listing->gouvernorat ?? '') }}" placeholder="Nabeul, Tunis, Ariana…">
    </div>
  </div>
</div>

{{-- ====================== PRICE & RENTAL ====================== --}}
<div class="form-section">
  <h2>Prix et charges</h2>

  {{-- SALE --}}
  <div id="group-sale-price" class="row g-3 mb-3" style="display: none;">
    <div class="col-md-4">
      <label class="form-label" for="price">Prix (DT) — vente</label>
      <input name="price" id="price" type="number" min="0" class="form-control" value="{{ old('price', $listing->price ?? '') }}">
    </div>
  </div>

  {{-- RENTAL --}}
  <div id="group-rental-fields" style="display: none;">
    <div class="row g-3 mb-3">
      
      <div class="col-md-4">
        <label class="form-label" for="rental_type">Type de location *</label>
        <select name="rental_type" id="rental_type" class="form-select">
          <option value="">— Choisir —</option>
          <option value="annual"   {{ old('rental_type', $listing->rental_type ?? '') === 'annual'   ? 'selected' : '' }}>Annuelle</option>
          <option value="seasonal" {{ old('rental_type', $listing->rental_type ?? '') === 'seasonal' ? 'selected' : '' }}>Saisonnière</option>
        </select>
      </div>

      {{-- Annual specific --}}
      <div class="col-md-4 group-annual" style="display: none;">
        <label class="form-label" for="rent_monthly">Loyer (DT/mois) — annuelle *</label>
        <input name="rent_monthly" id="rent_monthly" type="number" min="0" class="form-control" value="{{ old('rent_monthly', $listing->rent_monthly ?? '') }}">
      </div>
      <div class="col-md-4 group-annual" style="display: none;">
        <label class="form-label" for="lease_term">Durée du bail</label>
        <input name="lease_term" id="lease_term" class="form-control" value="{{ old('lease_term', $listing->lease_term ?? '') }}" placeholder="12 mois…">
      </div>

      {{-- Seasonal specific --}}
      <div class="col-md-4 group-seasonal" style="display: none;">
        <label class="form-label" for="price_per_night">Prix par nuit (DT) — saisonnière *</label>
        <input name="price_per_night" id="price_per_night" type="number" min="0" class="form-control" value="{{ old('price_per_night', $listing->price_per_night ?? '') }}" placeholder="ex: 180">
      </div>
      <div class="col-md-4 group-seasonal" style="display: none;">
        <label class="form-label" for="seasonal_period">Période saisonnière</label>
        <input name="seasonal_period" id="seasonal_period" class="form-control" value="{{ old('seasonal_period', $listing->seasonal_period ?? '') }}" placeholder="ex: Juin – Septembre">
      </div>

      {{-- Shared rental --}}
      <div class="col-md-4">
        <label class="form-label" for="charges_monthly">Charges (DT/mois)</label>
        <input name="charges_monthly" id="charges_monthly" type="number" min="0" class="form-control" value="{{ old('charges_monthly', $listing->charges_monthly ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="form-label" for="deposit">Caution (DT)</label>
        <input name="deposit" id="deposit" type="number" min="0" class="form-control" value="{{ old('deposit', $listing->deposit ?? '') }}">
      </div>
    </div>
  </div>
</div>

{{-- ====================== DETAILS ====================== --}}
<div class="form-section">
  <h2>Détails du bien</h2>
  <div class="row g-3">
    <div class="col-md-3">
      <label class="form-label" for="beds">Chambres</label>
      <input name="beds" id="beds" type="number" min="1" class="form-control" value="{{ old('beds', $listing->beds ?? '') }}">
    </div>
    <div class="col-md-3">
      <label class="form-label" for="baths">Salles de bain</label>
      <input name="baths" id="baths" type="number" min="1" class="form-control" value="{{ old('baths', $listing->baths ?? '') }}">
    </div>
    <div class="col-md-3">
      <label class="form-label" for="area_m2">Surface habitable (m²)</label>
      <input name="area_m2" id="area_m2" type="number" min="1" class="form-control" value="{{ old('area_m2', $listing->area_m2 ?? '') }}">
    </div>
    <div class="col-md-3">
      <label class="form-label" for="etage">Étage</label>
      <input name="etage" id="etage" class="form-control" value="{{ old('etage', $listing->etage ?? '') }}" placeholder="RDC, 2ème…">
    </div>
    <div class="col-md-4">
      <label class="form-label" for="lot_m2">Terrain (m²)</label>
      <input name="lot_m2" id="lot_m2" type="number" min="0" class="form-control" value="{{ old('lot_m2', $listing->lot_m2 ?? '') }}">
    </div>
    <div class="col-md-4">
      <label class="form-label" for="zoning">Zoning</label>
      <input name="zoning" id="zoning" class="form-control" value="{{ old('zoning', $listing->zoning ?? '') }}" placeholder="Constructible…">
    </div>
    <div class="col-md-4">
      <label class="form-label" for="titre_foncier">Titre foncier</label>
      <input name="titre_foncier" id="titre_foncier" class="form-control" value="{{ old('titre_foncier', $listing->titre_foncier ?? '') }}" placeholder="TF 12345/2018">
    </div>
    <div class="col-md-3 form-check ms-2">
      <input type="checkbox" name="buildable" id="buildable" value="1" class="form-check-input" {{ old('buildable', $listing->buildable ?? false) ? 'checked' : '' }}>
      <label for="buildable" class="form-check-label">Constructible</label>
    </div>
    <div class="col-md-3 form-check ms-2">
      <input type="checkbox" name="pets_allowed" id="pets_allowed" value="1" class="form-check-input" {{ old('pets_allowed', $listing->pets_allowed ?? false) ? 'checked' : '' }}>
      <label for="pets_allowed" class="form-check-label">Animaux acceptés</label>
    </div>
    <div class="col-md-3 form-check ms-2">
      <input type="checkbox" name="furnished" id="furnished" value="1" class="form-check-input" {{ old('furnished', $listing->furnished ?? false) ? 'checked' : '' }}>
      <label for="furnished" class="form-check-label">Meublé</label>
    </div>
    <div class="col-12">
      <label class="form-label" for="description">Description</label>
      <textarea name="description" id="description" class="form-control" rows="4" maxlength="1000">{{ old('description', $listing->description ?? '') }}</textarea>
    </div>
  </div>
</div>

{{-- ====================== AMENITIES (THE X-FACTOR) ====================== --}}
<div class="form-section">
  <h2>Équipements & Points forts</h2>
  <p class="text-muted mb-4" style="font-size:.9rem">Cochez tout ce que le bien comprend. Cela augmentera considérablement la visibilité de votre annonce.</p>
  
  @php
    $currentAmenities = old('amenities', $listing->amenities ?? []);
    
    $amenityGroups = [
      'Confort & Climatisation' => ['Climatisation', 'Chauffage', 'Ascenseur', 'Cheminée', 'Balcon', 'Terrasse'],
      'Électroménager & Cuisine' => ['Cuisine équipée', 'Réfrigérateur', 'Micro-ondes', 'Four', 'Lave-linge', 'Lave-vaisselle', 'Télévision'],
      'Sécurité' => ['Caméras de surveillance', 'Système d\'alarme', 'Interphone', 'Gardien', 'Portail électrique'],
      'Extérieur & Loisirs' => ['Piscine', 'Jardin', 'Barbecue', 'Garage', 'Parking', 'Vue mer']
    ];
  @endphp

  <div class="row g-4">
    @foreach($amenityGroups as $groupName => $items)
      <div class="col-md-6 col-lg-3">
        <div class="p-3 rounded h-100" style="background:#f9f9f5; border:1px solid #e8e8e2;">
          <strong class="d-block mb-2 text-uppercase" style="font-size:.75rem; letter-spacing:.05em; color:#17423a;">{{ $groupName }}</strong>
          @foreach($items as $item)
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" name="amenities[]" id="am-{{ Str::slug($item) }}" value="{{ $item }}"
                     {{ in_array($item, $currentAmenities) ? 'checked' : '' }}>
              <label class="form-check-label" for="am-{{ Str::slug($item) }}" style="font-size:.85rem; cursor:pointer;">
                {{ $item }}
              </label>
            </div>
          @endforeach
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- ====================== IMAGES ====================== --}}
<div class="form-section">
  <h2>Images</h2>
  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <label class="form-label" for="image_file">Image principale (hero)</label>
      <input name="image_file" id="image_file" type="file" accept="image/*" class="form-control">
      <small class="text-muted d-block mt-1">Ou chemin : <code>img/r-1.jpg</code></small>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="image">Chemin d'image existant</label>
      <input name="image" id="image" class="form-control" value="{{ old('image', $listing->image ?? '') }}" placeholder="img/r-1.jpg">
    </div>

    @if($listing->image ?? null)
      <div class="col-12">
        <label class="form-label">Aperçu actuel</label><br>
        <img src="{{ $listing->image_url }}" alt="" style="max-width:220px;border-radius:8px;border:1px solid #ddd">
      </div>
    @endif

    <div class="col-md-6">
      <label class="form-label" for="image_alt">Texte alternatif *</label>
      <input name="image_alt" id="image_alt" class="form-control" value="{{ old('image_alt', $listing->image_alt ?? '') }}" required placeholder="Villa avec piscine à Hammamet">
    </div>
  </div>

  @if(isset($listing) && $listing->exists && $listing->images->isNotEmpty())
    <hr>
    <h3 class="h6 mb-3">Galerie actuelle ({{ $listing->images->count() }})</h3>
    <div class="existing-gallery mb-3">
      @foreach($listing->images as $img)
        <div class="item">
          <img src="{{ asset(\Illuminate\Support\Str::startsWith($img->path, 'listings/') ? 'storage/'.$img->path : $img->path) }}" alt="{{ $img->alt }}">
          <form class="delete-form" method="POST" action="{{ route('admin.listings.images.destroy', [$listing, $img]) }}" onsubmit="return confirm('Supprimer cette image ?')">
            @csrf @method('DELETE')
            <button type="submit" title="Supprimer">×</button>
          </form>
        </div>
      @endforeach
    </div>
    <hr>
  @endif

  <h3 class="h6 mb-3">{{ isset($listing) && $listing->exists ? 'Ajouter des images' : 'Galerie (jusqu\'à 15 images)' }}</h3>
  <input name="gallery_images[]" id="gallery-input" type="file" accept="image/*" multiple class="form-control">
  <small class="text-muted d-block mt-1">Formats : JPG, PNG, WEBP. Max 5 Mo par image.</small>
  <div class="gallery-preview" id="gallery-preview"></div>
</div>

<div class="d-flex gap-2 mb-4">
  <button class="btn-admin-primary">{{ $submitLabel ?? 'Enregistrer' }}</button>
  <a href="{{ route('admin.listings.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>

@push('scripts')
<script>
  // ===== GALLERY PREVIEW =====
  const inp = document.getElementById('gallery-input');
  const preview = document.getElementById('gallery-preview');
  inp?.addEventListener('change', () => {
    preview.innerHTML = '';
    [...inp.files].forEach(file => {
      if (!file.type.startsWith('image/')) return;
      const div = document.createElement('div');
      div.className = 'gallery-preview-item';
      const img = document.createElement('img');
      img.src = URL.createObjectURL(file);
      div.appendChild(img);
      preview.appendChild(div);
    });
  });

  // ===== DYNAMIC PRICING & RENTAL FIELDS =====
  document.addEventListener('DOMContentLoaded', function () {
    const purposeSelect = document.getElementById('purpose');
    const rentalTypeSelect = document.getElementById('rental_type');
    
    const saleGroup = document.getElementById('group-sale-price');
    const rentalGroup = document.getElementById('group-rental-fields');
    const annualGroups = document.querySelectorAll('.group-annual');
    const seasonalGroups = document.querySelectorAll('.group-seasonal');

    function updateFields() {
      const purpose = purposeSelect.value;
      const rentalType = rentalTypeSelect.value;

      // Handle Purpose
      if (purpose === 'sale') {
        saleGroup.style.display = 'flex';
        rentalGroup.style.display = 'none';
      } else {
        saleGroup.style.display = 'none';
        rentalGroup.style.display = 'block';
      }

      // Handle Rental Type
      if (purpose === 'rent') {
        if (rentalType === 'annual') {
          annualGroups.forEach(el => el.style.display = 'block');
          seasonalGroups.forEach(el => el.style.display = 'none');
        } else if (rentalType === 'seasonal') {
          annualGroups.forEach(el => el.style.display = 'none');
          seasonalGroups.forEach(el => el.style.display = 'block');
        } else {
          annualGroups.forEach(el => el.style.display = 'none');
          seasonalGroups.forEach(el => el.style.display = 'none');
        }
      }
    }

    if (purposeSelect) purposeSelect.addEventListener('change', updateFields);
    if (rentalTypeSelect) rentalTypeSelect.addEventListener('change', updateFields);

    // Run on initial load
    updateFields();
  });
</script>
@endpush