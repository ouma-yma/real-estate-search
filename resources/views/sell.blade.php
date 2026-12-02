@extends('layouts.app')

@section('title', 'Vendre son bien à Hammamet — Estimation gratuite | La Perle Immobilière')
@section('meta_description', 'Vous vendez un appartement, une villa ou un terrain à Hammamet ? Demandez une estimation gratuite. Un agent vous rappelle sous 24h et vous remet une estimation écrite sous 48h.')

@section('content')

  {{-- ============================ HERO ============================ --}}
  <section class="page-hero plan-grid" aria-labelledby="page-title">
    <div class="container">
      <ol class="crumbs" aria-label="Breadcrumb">
        <li><a href="{{ route('home') }}">Accueil</a></li>
        <li aria-current="page">Vendre mon bien</li>
      </ol>
      <h1 id="page-title">Vendez votre bien au juste prix</h1>
      <p>La Perle Immobilière vous accompagne de l'estimation à la signature. Un agent dédié, une estimation écrite sous 48h, et un réseau d'acheteurs actifs à Hammamet et sur la côte du Cap Bon.</p>

      <div class="hero-facts mt-4">
        <div><strong>48h</strong><span>Pour recevoir votre estimation écrite</span></div>
        <div><strong>21 jours</strong><span>Délai moyen de vente constaté</span></div>
        <div><strong>2%</strong><span>Honoraires tout compris (aucun frais caché)</span></div>
        <div><strong>350+</strong><span>Biens vendus depuis 2012</span></div>
      </div>
    </div>
  </section>

  {{-- ============================ ESTIMATION FORM (your code) ============================ --}}
  <section class="section section-band" id="valuation" style="padding: 4rem 0;">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-center">

        <div class="col-lg-5">
          <span class="eyebrow">Estimation gratuite</span>
          <h2 class="mb-4" style="font-family:'Bricolage Grotesque',sans-serif;font-weight:700;font-size:clamp(1.6rem,3vw,2.2rem);color:#17423a;letter-spacing:-.015em;">
            Quel est le vrai prix de votre bien à Hammamet ?
          </h2>
          <p style="color:#6b6b60;font-size:1.05rem;line-height:1.7;">
            Ne devinez pas. Un agent de La Perle Immobilière visitera votre propriété, analysera les transactions récentes du quartier et vous remettra une estimation écrite sous 48h. <br><br>
            <strong>C'est gratuit et sans engagement.</strong>
          </p>
          <ul class="check-list mt-4">
            <li><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Analyse du marché local</span></li>
            <li><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Conseils en aménagement</span></li>
            <li><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Rapport écrit sous 48h</span></li>
          </ul>
        </div>

        <div class="col-lg-7">
          <div class="form-card" style="background:#fff;border-radius:16px;padding:2.5rem;box-shadow:0 12px 40px rgba(23,66,58,.08);border:1px solid #e8e8e2;">

            <form action="{{ route('estimation.store') }}" method="POST">
              @csrf

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Nom et prénom *</label>
                  <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                  @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Téléphone *</label>
                  <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+216 ..." required>
                  @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="col-md-12">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Email <span class="text-muted fw-normal">(optionnel)</span></label>
                  <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                  @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="col-12 mt-4">
                  <h3 style="font-size:.9rem;font-weight:700;color:#17423a;border-bottom:1px solid #e8e8e2;padding-bottom:.5rem;margin-bottom:1rem;">Détails du bien</h3>
                </div>

                <div class="col-md-8">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Adresse complète *</label>
                  <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" placeholder="ex: Avenue des États-Unis" required>
                  @error('address')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-4">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Quartier</label>
                  <input type="text" name="neighborhood" class="form-control" value="{{ old('neighborhood') }}" placeholder="ex: Hammamet Centre">
                </div>

                <div class="col-md-6">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Type de bien *</label>
                  <select name="property_type" class="form-select @error('property_type') is-invalid @enderror" required>
                    <option value="">Choisir...</option>
                    <option value="apartment" {{ old('property_type') === 'apartment' ? 'selected' : '' }}>Appartement</option>
                    <option value="villa" {{ old('property_type') === 'villa' ? 'selected' : '' }}>Villa</option>
                    <option value="house" {{ old('property_type') === 'house' ? 'selected' : '' }}>Maison</option>
                    <option value="duplex" {{ old('property_type') === 'duplex' ? 'selected' : '' }}>Duplex</option>
                    <option value="land" {{ old('property_type') === 'land' ? 'selected' : '' }}>Terrain</option>
                    <option value="commercial" {{ old('property_type') === 'commercial' ? 'selected' : '' }}>Local commercial</option>
                  </select>
                  @error('property_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="col-md-3">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Surface (m²) *</label>
                  <input type="number" name="area_m2" class="form-control @error('area_m2') is-invalid @enderror" value="{{ old('area_m2') }}" min="10" required>
                  @error('area_m2')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-3">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Chambres</label>
                  <input type="number" name="beds" class="form-control" value="{{ old('beds') }}" min="0">
                </div>

                <div class="col-md-6">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">État actuel *</label>
                  <select name="condition" class="form-select" required>
                    <option value="recent" {{ old('condition') === 'recent' ? 'selected' : '' }}>Récemment rénové</option>
                    <option value="good" {{ old('condition', 'good') === 'good' ? 'selected' : '' }}>Bon état général</option>
                    <option value="to_renovate" {{ old('condition') === 'to_renovate' ? 'selected' : '' }}>À rénover</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Délai de vente *</label>
                  <select name="timeline" class="form-select @error('timeline') is-invalid @enderror" required>
                    <option value="">Choisir...</option>
                    <option value="urgent" {{ old('timeline') === 'urgent' ? 'selected' : '' }}>Urgent (dès que possible)</option>
                    <option value="3_6_months" {{ old('timeline') === '3_6_months' ? 'selected' : '' }}>Dans les 3 à 6 mois</option>
                    <option value="not_pressed" {{ old('timeline') === 'not_pressed' ? 'selected' : '' }}>Pas pressé</option>
                  </select>
                  @error('timeline')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="col-12">
                  <label class="form-label" style="font-size:.85rem;font-weight:600;">Message <span class="text-muted fw-normal">(optionnel)</span></label>
                  <textarea name="message" class="form-control" rows="3" placeholder="ex: Le bail du locataire actuel se termine en janvier.">{{ old('message') }}</textarea>
                </div>
              </div>

              <button type="submit" class="btn btn-key w-100 mt-4" style="padding:1rem;font-size:1.05rem;">
                Demander mon estimation gratuite
              </button>
              <p class="text-center text-muted mt-3 mb-0" style="font-size:.8rem;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1em;height:1em;vertical-align:-.15em;margin-right:.25em"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Vos données restent strictement confidentielles.
              </p>
            </form>

          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============================ WHY SELL WITH US ============================ --}}
  <section class="section">
    <div class="container">
      <div class="section-head split">
        <div>
          <span class="eyebrow">Pourquoi nous confier votre vente</span>
          <h2>Ce que nous faisons, concrètement.</h2>
        </div>
        <p>Une vente réussie ne se joue pas sur les photos. Elle se joue sur le prix juste, la sélection des acheteurs, et la vitesse d'exécution.</p>
      </div>

      <div class="service-grid">
        <article class="service-card">
          <span class="svc-num">01</span>
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
          </div>
          <h3>Estimation précise</h3>
          <p>Une estimation gratuite, argumentée, basée sur les transactions récentes du quartier. Pas un prix "pour faire signer".</p>
        </article>

        <article class="service-card">
          <span class="svc-num">02</span>
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/></svg>
          </div>
          <h3>Photos & mise en valeur</h3>
          <p>Photographe professionnel, photos par drone pour les villas, et visuels optimisés pour les portails immobiliers.</p>
        </article>

        <article class="service-card">
          <span class="svc-num">03</span>
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          </div>
          <h3>Visites qualifiées</h3>
          <p>Nous filtrons les acheteurs avant la visite : budget, financement, projet. Pas de visites "pour voir".</p>
        </article>

        <article class="service-card">
          <span class="svc-num">04</span>
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
          </div>
          <h3>Accompagnement notaire</h3>
          <p>Compromis, acte définitif, titre foncier : notre équipe gère les démarches avec le notaire de votre choix.</p>
        </article>
      </div>
    </div>
  </section>

  {{-- ============================ FAQ ============================ --}}
  <section class="section section-band">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
          <span class="eyebrow">Questions fréquentes</span>
          <h2>Vendre à Hammamet</h2>
          <p class="text-muted">Une question ? Appelez-nous au <a href="tel:+21672282120" style="color:#17423a;font-weight:600;">(+216) 72 282 120</a>.</p>
        </div>
        <div class="col-lg-8">
          <div class="faq">
            <details open>
              <summary>Combien de temps faut-il pour vendre à Hammamet ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>En moyenne 21 jours entre la mise en vente et le compromis, pour un bien correctement estimé. Les biens surévalués restent sur le marché 6 mois ou plus — c'est pourquoi l'estimation initiale est cruciale.</p></div>
            </details>
            <details>
              <summary>Quels sont vos honoraires de vente ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>2% à 3% du prix de vente selon le plan choisi, prélevés au moment de la signature de l'acte. Aucun frais d'entrée, aucun frais si le bien n'est pas vendu.</p></div>
            </details>
            <details>
              <summary>Puis-je vendre avec un locataire en place ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>Oui. C'est même une situation fréquente à Hammamet. Nous gérons la communication avec le locataire et, si nécessaire, la fin du bail en accord avec les deux parties.</p></div>
            </details>
            <details>
              <summary>Le titre foncier est-il obligatoire ?
                <span class="plus"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a"><p>Un titre foncier facilite et sécurise la vente, mais des biens sans titre peuvent être vendus via un contrat de vente (vente sur promesse). Notre équipe vous accompagne dans les deux cas.</p></div>
            </details>
          </div>
        </div>
      </div>
    </div>
  </section>

  <x-success-toast />

@endsection