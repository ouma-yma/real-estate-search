@extends('layouts.app')

@section('title', 'La Perle Immobilière — Agence immobilière à Hammamet | Vente, Achat, Location')
@section('meta_description', 'Agence immobilière à Hammamet spécialisée dans la vente, l\'achat et la location de biens. Appartements, villas et terrains au Cap Bon. Estimation gratuite.')

@section('body_class', 'page-home')

@push('head')
<style>
  /* ===================== HERO WITH SEARCH ===================== */
  .hero-search {
    position: relative;
    background: #17423a;
    padding: 4rem 0 5rem;
    overflow: hidden;
  }
  .hero-search::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('{{ asset('img/hero.jpg') }}') center/cover no-repeat;
    opacity: .35;
    z-index: 0;
  }
  .hero-search::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(23,66,58,.55) 0%, rgba(23,66,58,.85) 100%);
    z-index: 1;
  }
  .hero-search > .container {
    position: relative;
    z-index: 2;
  }

  .hero-search h1 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: clamp(1.9rem, 4.5vw, 3.2rem);
    line-height: 1.1;
    color: #fff;
    letter-spacing: -0.02em;
  }

  .search-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, .3);
    overflow: hidden;
    max-width: 960px;
    margin: 0 auto;
  }

  .search-tabs {
    display: flex;
    border-bottom: 1px solid #e8e8e2;
  }
  .search-tab {
    flex: 1;
    padding: 1.1rem 1rem;
    background: none;
    border: 0;
    font-family: 'Figtree', sans-serif;
    font-weight: 600;
    font-size: .95rem;
    color: #8a8a7e;
    border-bottom: 3px solid transparent;
    cursor: pointer;
    transition: all .15s;
  }
  .search-tab:hover { color: #17423a; background: #fafaf7; }
  .search-tab.active {
    color: #17423a;
    border-bottom-color: #d6a04a;
    background: #fdfdf9;
  }

  /* ===================== TRUST STATS STRIP ===================== */
  .trust-strip {
    background: #fff;
    border-bottom: 1px solid #e8e8e2;
  }
  .trust-item {
    padding: 1.25rem 1rem;
    text-align: center;
    border-right: 1px solid #f0f0ea;
  }
  .trust-item:last-child { border-right: 0; }
  .trust-value {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: 1.6rem;
    color: #17423a;
    line-height: 1;
  }
  .trust-value small { font-size: .65em; color: #d6a04a; }
  .trust-label {
    font-size: .78rem;
    color: #6b6b60;
    margin-top: .35rem;
    line-height: 1.3;
  }
  @media (max-width: 767px) {
    .trust-item { border-right: 0; border-bottom: 1px solid #f0f0ea; padding: 1rem .5rem; }
    .trust-value { font-size: 1.3rem; }
    .trust-label { font-size: .72rem; }
  }

  /* ===================== SECTION HEADS ===================== */
  .section-header-clean {
    text-align: center;
    max-width: 640px;
    margin: 0 auto 3rem;
  }
  .section-header-clean h2 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 700;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    color: #17423a;
    margin-bottom: .75rem;
    letter-spacing: -0.015em;
  }
  .section-header-clean p {
    color: #6b6b60;
    font-size: 1rem;
    margin: 0;
  }

  /* ===================== SERVICE CARDS ===================== */
  .service-card-pro {
    display: block;
    text-decoration: none;
    background: #fff;
    border: 1px solid #e8e8e2;
    border-radius: 14px;
    padding: 2rem 1.75rem;
    height: 100%;
    transition: all .2s ease;
    color: inherit;
  }
  .service-card-pro:hover {
    border-color: #d6a04a;
    box-shadow: 0 12px 32px rgba(23, 66, 58, .08);
    transform: translateY(-2px);
    color: inherit;
  }
  .service-card-pro .svc-icon-big {
    width: 52px;
    height: 52px;
    background: #fdf8ef;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.25rem;
  }
  .service-card-pro h3 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 700;
    font-size: 1.15rem;
    color: #17423a;
    margin-bottom: .5rem;
  }
  .service-card-pro p {
    font-size: .92rem;
    color: #6b6b60;
    margin-bottom: 1rem;
    line-height: 1.5;
  }
  .service-card-pro .link-arrow-sm {
    font-size: .88rem;
    font-weight: 600;
    color: #17423a;
    display: inline-flex;
    align-items: center;
    gap: .35rem;
  }
  .service-card-pro:hover .link-arrow-sm { color: #d6a04a; }

  /* ===================== WHY US ===================== */
  .why-pillar { display: flex; gap: 1rem; }
  .why-pillar .pillar-icon {
    flex-shrink: 0;
    width: 48px; height: 48px;
    background: #fdf8ef;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
  }
  .why-pillar h3 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 700;
    font-size: 1.05rem;
    color: #17423a;
    margin-bottom: .25rem;
  }
  .why-pillar p {
    font-size: .92rem;
    color: #6b6b60;
    margin: 0;
    line-height: 1.55;
  }

  /* ===================== NEIGHBORHOODS ===================== */
  .hood-card {
    display: block;
    position: relative;
    height: 240px;
    border-radius: 14px;
    overflow: hidden;
    text-decoration: none;
    color: #fff;
  }
  .hood-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0) 40%, rgba(23,66,58,.95) 100%);
    z-index: 1;
    transition: all .2s;
  }
  .hood-card:hover::before {
    background: linear-gradient(180deg, rgba(23,66,58,.3) 40%, rgba(23,66,58,.98) 100%);
  }
  .hood-card img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .4s;
  }
  .hood-card:hover img { transform: scale(1.05); }
  .hood-card .hood-info {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 1.5rem 1.25rem 1.25rem;
    z-index: 2;
  }
  .hood-card h3 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 700;
    font-size: 1.2rem;
    margin: 0 0 .25rem;
    color: #fff;
  }
  .hood-card .hood-count {
    font-size: .82rem;
    color: rgba(255,255,255,.85);
  }
</style>
@endpush

@section('content')

  {{-- ============================ HERO WITH SEARCH ============================ --}}
  <section class="hero-search">
    <div class="container">
      <div class="text-center mb-4">
        <span class="d-inline-block mb-3" style="background:rgba(255,255,255,.15);backdrop-filter:blur(10px);padding:.5rem 1rem;border-radius:999px;color:#fff;font-size:.82rem;font-weight:600;letter-spacing:.04em;">
          <span style="color:#d6a04a;">●</span> Agence agréée · Hammamet depuis 2012
        </span>
        <h1 class="mb-3">Trouvez le bien qui<br>vous ressemble</h1>
        <p class="mb-4" style="color:rgba(255,255,255,.9);font-size:1.1rem;max-width:600px;margin:0 auto 2rem;">
          Appartements, villas et terrains en vente et location.<br>Un accompagnement sur mesure, de la visite à la signature.
        </p>
      </div>

      {{-- Search card --}}
      <div class="search-card">
        <div class="search-tabs">
          <button type="button" class="search-tab active" data-purpose="sale">
            🏠 Acheter <span style="opacity:.6;font-weight:400;margin-left:.35rem;">({{ $counts['sale'] }})</span>
          </button>
          <button type="button" class="search-tab" data-purpose="rent">
            🔑 Louer <span style="opacity:.6;font-weight:400;margin-left:.35rem;">({{ $counts['rent'] }})</span>
          </button>
        </div>

        <form action="{{ route('properties.index') }}" method="GET" class="p-4">
          <input type="hidden" name="purpose" id="search-purpose" value="sale">

          <div class="row g-3 align-items-end">
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-uppercase" style="color:#6b6b60;letter-spacing:.04em;font-size:.75rem;">Type de bien</label>
              <select name="type" class="form-select form-select-lg">
                <option value="">Tous les types</option>
                <option value="apartment">Appartement</option>
                <option value="villa">Villa</option>
                <option value="house">Maison</option>
                <option value="duplex">Duplex</option>
                <option value="land">Terrain</option>
                <option value="commercial">Local commercial</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-uppercase" style="color:#6b6b60;letter-spacing:.04em;font-size:.75rem;">Budget maximum</label>
              <select name="max" class="form-select form-select-lg" id="search-budget">
                <option value="">Peu importe</option>
              </select>
            </div>
            <div class="col-md-4">
              <button type="submit" class="btn btn-key btn-lg w-100">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1.1em;height:1.1em;vertical-align:-.2em;margin-right:.4em;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                Rechercher
              </button>
            </div>
          </div>

          <div class="mt-3 pt-3 d-flex flex-wrap gap-3 justify-content-center" style="border-top:1px solid #f0f0ea;font-size:.82rem;color:#8a8a7e;">
            <span><strong style="color:#17423a;">350+</strong> biens vendus</span>
            <span>·</span>
            <span><strong style="color:#17423a;">98%</strong> clients satisfaits</span>
            <span>·</span>
            <span><strong style="color:#17423a;">21 jours</strong> de vente en moyenne</span>
          </div>
        </form>
      </div>
    </div>
  </section>

  {{-- ============================ TRUST STRIP ============================ --}}
  <section class="trust-strip">
    <div class="container">
      <div class="row g-0">
        <div class="col-6 col-md-3">
          <div class="trust-item">
            <div class="trust-value">12<small> ans</small></div>
            <div class="trust-label">D'expérience à Hammamet</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="trust-item">
            <div class="trust-value">350<small>+</small></div>
            <div class="trust-label">Transactions réalisées</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="trust-item">
            <div class="trust-value">98<small>%</small></div>
            <div class="trust-label">Clients satisfaits</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="trust-item">
            <div class="trust-value">24<small>h</small></div>
            <div class="trust-label">Délai de réponse</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============================ FEATURED PROPERTIES ============================ --}}
  <section class="section">
    <div class="container">
      <div class="section-header-clean">
        <span class="eyebrow" style="justify-content:center;">Sélection du moment</span>
        <h2>Nos biens à la une</h2>
        <p>Une sélection de biens récemment ajoutés à notre portefeuille.</p>
      </div>

      <div class="rental-grid">
        @forelse ($featuredListings as $listing)
          <x-property-card :listing="$listing" />
        @empty
          <div class="col-12 text-center py-5 text-muted">
            Aucun bien disponible pour le moment. Revenez bientôt.
          </div>
        @endforelse
      </div>

      <div class="text-center mt-4">
        <a href="{{ route('properties.index') }}" class="btn btn-key btn-lg">
          Voir tous les biens
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1em;height:1em;vertical-align:-.15em;margin-left:.4em;"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </div>
  </section>

  {{-- ============================ SERVICES ============================ --}}
  <section class="section section-band">
    <div class="container">
      <div class="section-header-clean">
        <span class="eyebrow" style="justify-content:center;">Nos services</span>
        <h2>Un accompagnement complet</h2>
        <p>Que vous achetiez, vendiez ou louiez, notre équipe gère chaque étape pour vous.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <a href="{{ route('properties.index', ['purpose' => 'sale']) }}" class="service-card-pro">
            <div class="svc-icon-big">
              <svg viewBox="0 0 24 24" fill="none" stroke="#d6a04a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:24px;height:24px;"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/></svg>
            </div>
            <h3>Acheter</h3>
            <p>Appartements, villas et terrains sélectionnés avec soin. Visites organisées, dossier vérifié, prix négocié.</p>
            <span class="link-arrow-sm">Voir les biens en vente →</span>
          </a>
        </div>

        <div class="col-md-6 col-lg-3">
          <a href="{{ route('sell') }}" class="service-card-pro">
            <div class="svc-icon-big">
              <svg viewBox="0 0 24 24" fill="none" stroke="#d6a04a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:24px;height:24px;"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <h3>Vendre</h3>
            <p>Estimation gratuite et réaliste. Photos professionnelles, mise en ligne, visites et accompagnement jusqu'au notaire.</p>
            <span class="link-arrow-sm">Estimer mon bien →</span>
          </a>
        </div>

        <div class="col-md-6 col-lg-3">
          <a href="{{ route('properties.index', ['purpose' => 'rent']) }}" class="service-card-pro">
            <div class="svc-icon-big">
              <svg viewBox="0 0 24 24" fill="none" stroke="#d6a04a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:24px;height:24px;"><path d="M15 7h3a5 5 0 0 1 5 5 5 5 0 0 1-5 5h-3m-6 0H6a5 5 0 0 1-5-5 5 5 0 0 1 5-5h3"/><path d="M8 12h8"/></svg>
            </div>
            <h3>Louer</h3>
            <p>Location annuelle ou saisonnière à Hammamet. Biens vérifiés, baux conformes, état des lieux rigoureux.</p>
            <span class="link-arrow-sm">Voir les locations →</span>
          </a>
        </div>

        <div class="col-md-6 col-lg-3">
          <a href="{{ route('contact') }}?topic=gestion" class="service-card-pro">
            <div class="svc-icon-big">
              <svg viewBox="0 0 24 24" fill="none" stroke="#d6a04a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:24px;height:24px;"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
            </div>
            <h3>Gérer</h3>
            <p>Confiez-nous la gestion de votre bien. Encaissement des loyers, réparations, comptes rendus mensuels.</p>
            <span class="link-arrow-sm">En savoir plus →</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  {{-- ============================ WHY US ============================ --}}
  <section class="section">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-6">
          <div class="row g-3">
            <div class="col-7">
              <img src="{{ asset('img/hero.jpg') }}" alt="Villa moderne à Hammamet" class="img-fluid rounded-4 w-100 h-100" style="object-fit:cover;min-height:280px;" loading="lazy">
            </div>
            <div class="col-5 d-flex flex-column gap-3">
              <img src="{{ asset('img/r-3.jpg') }}" alt="Intérieur lumineux" class="img-fluid rounded-4 w-100" style="object-fit:cover;height:135px;" loading="lazy">
              <img src="{{ asset('img/r-5.jpg') }}" alt="Salon avec cheminée" class="img-fluid rounded-4 w-100" style="object-fit:cover;height:135px;" loading="lazy">
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <span class="eyebrow">Pourquoi La Perle Immobilière</span>
          <h2 class="mb-4" style="font-family:'Bricolage Grotesque',sans-serif;font-weight:700;font-size:clamp(1.6rem,3vw,2.2rem);color:#17423a;letter-spacing:-.015em;">
            Ce qui fait la différence,<br>c'est l'attention portée aux détails.
          </h2>

          <div class="d-flex flex-column gap-4">
            <div class="why-pillar">
              <div class="pillar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#17423a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
              </div>
              <div>
                <h3>Expertise locale depuis 2012</h3>
                <p>Nous connaissons chaque rue de Hammamet et du Cap Bon. Une estimation juste, sans mauvaise surprise à la signature.</p>
              </div>
            </div>

            <div class="why-pillar">
              <div class="pillar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#17423a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
              </div>
              <div>
                <h3>Sécurité juridique totale</h3>
                <p>Titre foncier vérifié, notaire partenaire, compromis conforme. Vous signez en toute confiance, jamais dans le flou.</p>
              </div>
            </div>

            <div class="why-pillar">
              <div class="pillar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#17423a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><path d="m16 11 2 2 4-4"/></svg>
              </div>
              <div>
                <h3>Un interlocuteur unique</h3>
                <p>De la première visite à la remise des clés, vous parlez toujours à la même personne. Pas de dossier qui se perd.</p>
              </div>
            </div>

            <div class="why-pillar">
              <div class="pillar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#17423a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
              </div>
              <div>
                <h3>Réactivité garantie</h3>
                <p>Réponse sous 24h ouvrées, visites organisées en 48h, dossier suivi de bout en bout. Vous n'attendez jamais sans nouvelles.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============================ NEIGHBORHOODS ============================ --}}
  <section class="section section-band">
    <div class="container">
      <div class="section-header-clean">
        <span class="eyebrow" style="justify-content:center;">Nos quartiers</span>
        <h2>Où nous intervenons</h2>
        <p>Hammamet et les communes du Cap Bon — de la médina aux plages du Nord.</p>
      </div>

      <div class="row g-3">
        @php
          $hoods = [
            ['name' => 'Hammamet Centre',     'img' => 'img/r-1.jpg', 'count' => 12],
            ['name' => 'Hammamet Nord',       'img' => 'img/r-2.jpg', 'count' => 8],
            ['name' => 'Yasmine Hammamet',    'img' => 'img/r-3.jpg', 'count' => 15],
            ['name' => 'Nabeul',              'img' => 'img/r-4.jpg', 'count' => 6],
            ['name' => 'Korba',               'img' => 'img/r-5.jpg', 'count' => 4],
            ['name' => 'Kélibia',             'img' => 'img/r-6.jpg', 'count' => 3],
          ];
        @endphp

        @foreach ($hoods as $hood)
          <div class="col-6 col-md-4">
            <a href="{{ route('properties.index', ['hood' => [$hood['name']]]) }}" class="hood-card">
              <img src="{{ asset($hood['img']) }}" alt="{{ $hood['name'] }}" loading="lazy">
              <div class="hood-info">
                <h3>{{ $hood['name'] }}</h3>
                <span class="hood-count">{{ $hood['count'] }} bien{{ $hood['count'] > 1 ? 's' : '' }} disponible{{ $hood['count'] > 1 ? 's' : '' }}</span>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============================ TESTIMONIALS ============================ --}}
  <section class="section">
    <div class="container">
      <div class="section-header-clean">
        <span class="eyebrow" style="justify-content:center;">Ils nous font confiance</span>
        <h2>Ce que disent nos clients</h2>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100" style="background:#fff;border:1px solid #e8e8e2;border-radius:14px;">
            <div class="mb-3" style="color:#d6a04a;font-size:1.1rem;">★★★★★</div>
            <p style="font-size:.95rem;line-height:1.6;color:#333;margin-bottom:1.25rem;">
              « J'avais mis ma villa en vente depuis 6 mois sans succès. L'équipe de La Perle a repris les photos, fait une vidéo par drone, et j'ai signé le compromis 15 jours plus tard au prix demandé. »
            </p>
            <div class="d-flex align-items-center gap-2">
              <span class="avatar brass" aria-hidden="true">KB</span>
              <div>
                <strong style="display:block;font-size:.88rem;color:#17423a;">Karim B.</strong>
                <span style="font-size:.78rem;color:#8a8a7e;">Villa vendue à Gammarth</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="p-4 h-100" style="background:#fff;border:1px solid #e8e8e2;border-radius:14px;">
            <div class="mb-3" style="color:#d6a04a;font-size:1.1rem;">★★★★★</div>
            <p style="font-size:.95rem;line-height:1.6;color:#333;margin-bottom:1.25rem;">
              « Nous vivons en France et cherchions un pied-à-terre à Hammamet. Tout s'est fait à distance, ils ont même géré la location saisonnière quand nous n'y étions pas. »
            </p>
            <div class="d-flex align-items-center gap-2">
              <span class="avatar" aria-hidden="true">CL</span>
              <div>
                <strong style="display:block;font-size:.88rem;color:#17423a;">Claire et Laurent</strong>
                <span style="font-size:.78rem;color:#8a8a7e;">Appartement acheté à Hammamet</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="p-4 h-100" style="background:#fff;border:1px solid #e8e8e2;border-radius:14px;">
            <div class="mb-3" style="color:#d6a04a;font-size:1.1rem;">★★★★★</div>
            <p style="font-size:.95rem;line-height:1.6;color:#333;margin-bottom:1.25rem;">
              « Le service de gestion locative est parfait. Je reçois mon virement chaque mois sans avoir à m'occuper des réparations ou des relances de loyers. »
            </p>
            <div class="d-flex align-items-center gap-2">
              <span class="avatar ink" aria-hidden="true">SM</span>
              <div>
                <strong style="display:block;font-size:.88rem;color:#17423a;">Samira M.</strong>
                <span style="font-size:.78rem;color:#8a8a7e;">Gestion locative · Hammamet</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============================ FAQ ============================ --}}
  <section class="section section-band">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
          <span class="eyebrow">Questions fréquentes</span>
          <h2 style="font-family:'Bricolage Grotesque',sans-serif;font-weight:700;font-size:clamp(1.5rem,3vw,2rem);color:#17423a;letter-spacing:-.015em;">
            Avant de vous lancer
          </h2>
          <p class="text-muted mb-3" style="font-size:.95rem;">
            Une question spécifique ? Appelez-nous au <a href="tel:+21672282120" style="color:#17423a;font-weight:600;">(+216) 72 282 120</a>.
          </p>
          <a href="{{ route('contact') }}" class="link-arrow">
            Nous contacter
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1em;height:1em;"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
        <div class="col-lg-8">
          <div class="faq">
            <details open>
              <summary>Quels documents pour vendre un bien en Tunisie ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>Il faut principalement le <strong>Titre Foncier</strong> (ou le contrat de vente pour les biens non titrés), une pièce d'identité et un certificat de non-hypothèque récent. Nous vous aidons à rassembler toutes ces pièces.</p></div>
            </details>
            <details>
              <summary>Quelle différence entre location annuelle et saisonnière ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>La <strong>location annuelle</strong> est un bail classique de 12 mois avec loyer mensuel fixe. La <strong>saisonnière</strong> est facturée à la nuitée — très populaire à Hammamet de juin à septembre.</p></div>
            </details>
            <details>
              <summary>Comment se passe l'estimation de mon bien ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>L'estimation est gratuite. Un agent visite le bien, prend des photos et analyse les prix du marché dans votre quartier. Vous recevez une estimation écrite sous 48h.</p></div>
            </details>
            <details>
              <summary>Est-ce que vous vous occupez des réparations ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>Oui, dans le cadre de la gestion locative. Plomberie, électricité, climatisation — notre réseau d'artisans de confiance intervient rapidement, avec factures et photos transmises.</p></div>
            </details>
            <details>
              <summary>Intervenez-vous en dehors de Hammamet ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>Oui. Nous couvrons Hammamet et les communes du Cap Bon : Nabeul, Korba, Kélibia, Menzel Temime. Contactez-nous pour vérifier votre zone.</p></div>
            </details>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============================ FINAL CTA ============================ --}}
  <section class="pb-5 mb-4">
    <div class="container">
      <div class="cta-band">
        <img src="{{ asset('img/facade.jpg') }}" alt="" width="1800" height="900" loading="lazy">
        <div class="cta-inner on-dark">
          <div>
            <span class="eyebrow light">Estimation gratuite</span>
            <h2 style="font-family:'Bricolage Grotesque',sans-serif;font-weight:800;font-size:clamp(1.6rem,3vw,2.2rem);">
              Quel est le vrai prix de votre bien ?
            </h2>
            <p style="color:rgba(255,255,255,.9);">
              Un agent visite votre propriété, la compare aux transactions récentes et vous remet une estimation écrite sous 48h. Gratuit, sans engagement.
            </p>
            <ul class="cta-points">
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Analyse du marché local</li>
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Conseils en aménagement</li>
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Rapport écrit sous 48h</li>
            </ul>
          </div>
          <div class="cta-card">
            <h3>Demander une estimation</h3>
            <form action="{{ route('contact.store') }}" method="POST" novalidate>
              @csrf
              <input type="hidden" name="topic" value="vendeur">
              <div class="mb-3">
                <label class="form-label" for="cta-name">Votre nom</label>
                <input class="form-control" id="cta-name" name="name" autocomplete="name" required>
              </div>
              <div class="mb-3">
                <label class="form-label" for="cta-email">Email</label>
                <input class="form-control" type="email" id="cta-email" name="email" autocomplete="email" required>
              </div>
              <div class="mb-3">
                <label class="form-label" for="cta-address">Adresse du bien</label>
                <input class="form-control" id="cta-address" name="message" placeholder="ex: Avenue des États-Unis, Hammamet" required>
              </div>
              <button type="submit" class="btn btn-key w-100">Réserver mon estimation</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
<script>
  // ============ Search: budget options change with purpose ============
  (function () {
    const tabs = document.querySelectorAll('.search-tab');
    const purposeInput = document.getElementById('search-purpose');
    const budgetSelect = document.getElementById('search-budget');

    const budgets = {
      sale: [
        { v: '',       l: 'Peu importe' },
        { v: '200000', l: 'Jusqu\'à 200 000 DT' },
        { v: '350000', l: 'Jusqu\'à 350 000 DT' },
        { v: '500000', l: 'Jusqu\'à 500 000 DT' },
        { v: '750000', l: 'Jusqu\'à 750 000 DT' },
        { v: '1000000', l: 'Jusqu\'à 1 000 000 DT' },
        { v: '2000000', l: 'Jusqu\'à 2 000 000 DT' },
      ],
      rent: [
        { v: '',       l: 'Peu importe' },
        { v: '500',    l: 'Jusqu\'à 500 DT/mois' },
        { v: '800',    l: 'Jusqu\'à 800 DT/mois' },
        { v: '1200',   l: 'Jusqu\'à 1 200 DT/mois' },
        { v: '1800',   l: 'Jusqu\'à 1 800 DT/mois' },
        { v: '2500',   l: 'Jusqu\'à 2 500 DT/mois' },
        { v: '5000',   l: 'Jusqu\'à 5 000 DT/mois' },
      ],
    };

    function setBudgetOptions(purpose) {
      budgetSelect.innerHTML = '';
      budgets[purpose].forEach(opt => {
        const o = document.createElement('option');
        o.value = opt.v;
        o.textContent = opt.l;
        budgetSelect.appendChild(o);
      });
    }

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const purpose = tab.dataset.purpose;
        purposeInput.value = purpose;
        setBudgetOptions(purpose);
      });
    });

    // Initial load — sale
    setBudgetOptions('sale');
  })();
</script>
@endpush