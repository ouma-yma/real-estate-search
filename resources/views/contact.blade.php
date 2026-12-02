@extends('layouts.app')

@section('title', 'Contact — La Perle Immobilière | Hammamet')
@section('meta_description', 'Contactez La Perle Immobilière à Hammamet : transaction immobilière et gestion locative. Avenue des États-Unis, 8050 Hammamet. (+216) 72 282 120.')

@section('content')
  <x-success-toast /> 

  {{-- ============= HERO ============= --}}
  <section class="page-hero plan-grid" aria-labelledby="page-title">
    <div class="container">
      <ol class="crumbs" aria-label="Breadcrumb">
        <li><a href="{{ route('home') }}">Accueil</a></li>
        <li aria-current="page">Contact</li>
      </ol>
      <h1 id="page-title">Parlons de votre projet immobilier</h1>
      <p>Transaction immobilière et gestion locative à Hammamet. Une équipe joignable, trois numéros, une adresse — et une réponse sous 24h ouvrées.</p>
    </div>
  </section>

  {{-- ============= 3-COLUMN LAYOUT ============= --}}
  <section class="section-sm">
    <div class="container">
      <div class="row g-4">

        {{-- ===================== COL 1 — FORM ===================== --}}
        <div class="col-12 col-lg-5">
          <form class="form-card h-100" method="POST" action="{{ route('contact.store') }}" novalidate>
            @csrf

            {{-- @if (session('status'))
              <div class="alert alert-success mb-4" role="status">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1.1em;height:1.1em;vertical-align:-0.2em;margin-right:.4em"><path d="M20 6 9 17l-5-5"/></svg>
                {{ session('status') }}
              </div>
            @endif --}}

            @if ($errors->any())
              <div class="alert alert-danger mb-4">
                <strong>Merci de corriger les erreurs ci-dessous.</strong>
              </div>
            @endif

            <h2>Envoyez-nous un message</h2>
            <p class="text-muted-k">Nous vous répondons sous 24h ouvrées.</p>

            @if ($prefilledListing)
              <div class="mb-3 p-3" style="background:#f5f5ec;border-radius:8px;font-size:.85rem">
                <strong>À propos du bien :</strong> {{ $prefilledListing->title }}<br>
                <span class="text-muted">{{ $prefilledListing->neighborhood }} — {{ $prefilledListing->display_price }}</span>
                <input type="hidden" name="listing_slug" value="{{ $prefilledListing->slug }}">
              </div>
            @endif

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label" for="ct-name">Nom complet *</label>
                <input class="form-control @error('name') is-invalid @enderror" id="ct-name" name="name"
                       autocomplete="name" value="{{ old('name') }}" required>
                @error('name')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
              </div>

              <div class="col-12">
                <label class="form-label" for="ct-email">Email *</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" id="ct-email"
                       name="email" autocomplete="email" value="{{ old('email') }}" required>
                @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
              </div>

              <div class="col-12">
                <label class="form-label" for="ct-phone">Téléphone <span class="opt">(optionnel)</span></label>
                <input class="form-control @error('phone') is-invalid @enderror" type="tel" id="ct-phone"
                       name="phone" autocomplete="tel" value="{{ old('phone') }}" placeholder="+216 …">
                @error('phone')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
              </div>

              <div class="col-12">
                <label class="form-label" for="ct-topic">Je suis… *</label>
                <select class="form-select @error('topic') is-invalid @enderror" id="ct-topic" name="topic" required>
                  <option value="">Choisir…</option>
                  <option value="vendeur"    {{ old('topic', $prefillTopic) === 'vendeur'    ? 'selected' : '' }}>Vendeur</option>
                  <option value="acheteur"   {{ old('topic', $prefillTopic) === 'acheteur'   ? 'selected' : '' }}>Acheteur</option>
                  <option value="locataire"  {{ old('topic', $prefillTopic) === 'locataire'  ? 'selected' : '' }}>Locataire</option>
                  <option value="visite"     {{ old('topic', $prefillTopic) === 'visite'     ? 'selected' : '' }}>Demande de visite</option>
                  <option value="gestion"    {{ old('topic', $prefillTopic) === 'gestion'    ? 'selected' : '' }}>Gestion locative</option>
                  <option value="autre"      {{ old('topic', $prefillTopic) === 'autre'      ? 'selected' : '' }}>Autre</option>
                </select>
                @error('topic')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
              </div>

              <div class="col-12">
                <label class="form-label" for="ct-msg">Message *</label>
                <textarea class="form-control @error('message') is-invalid @enderror" id="ct-msg" name="message"
                          rows="5" required minlength="10" maxlength="2000"
                          placeholder="Décrivez votre projet, le bien qui vous intéresse ou vos disponibilités…">{{ old('message') }}</textarea>
                @error('message')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
              </div>
            </div>

            <button type="submit" class="btn btn-key w-100 mt-3">
              Envoyer le message
            </button>
            <p class="form-note mt-2 mb-0 text-muted" style="font-size:.75rem">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1em;height:1em;vertical-align:-.15em;margin-right:.25em"><circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5h.01"/></svg>
              Vos données ne sont utilisées que pour répondre à votre demande.
            </p>
          </form>
        </div>

        {{-- ===================== COL 2 — AGENCY ===================== --}}
        <div class="col-12 col-lg-3">
          <div class="office-card h-100">
            <div style="aspect-ratio:25/8;background:linear-gradient(135deg,#17423a 0%,#2a6d5f 100%);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.9);font-family:'Bricolage Grotesque',sans-serif;font-size:1.05rem;letter-spacing:.08em;text-align:center;padding:.75rem;line-height:1.3">
              LA PERLE<br>IMMOBILIÈRE
            </div>
            <div class="office-body">
              <h2 style="font-size:1.15rem">Notre agence</h2>

              <div class="d-flex align-items-center gap-2 mb-3" style="font-size:.82rem">
                <span style="color:#d6a04a;font-size:1rem">★★★★☆</span>
                <strong>3,7</strong>
                <span class="text-muted">· 10 avis Google</span>
              </div>

              <p class="d-flex gap-2 mb-3" style="font-size:.88rem">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0;width:1.1em;height:1.1em;margin-top:.15em"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                <span>Avenue des États-Unis<br>8050 Hammamet, Tunisie</span>
              </p>

              <div class="mb-2">
                <small class="d-block text-muted" style="font-size:.72rem;letter-spacing:.06em;text-transform:uppercase">Téléphone 1</small>
                <a href="tel:+21672282120" class="text-decoration-none" style="font-weight:600;font-size:.88rem">(+216) 72 282 120</a>
              </div>
              <div class="mb-2">
                <small class="d-block text-muted" style="font-size:.72rem;letter-spacing:.06em;text-transform:uppercase">Téléphone 2</small>
                <a href="tel:+21623402852" class="text-decoration-none" style="font-weight:600;font-size:.88rem">(+216) 23 402 852</a>
              </div>
              <div class="mb-2">
                <small class="d-block text-muted" style="font-size:.72rem;letter-spacing:.06em;text-transform:uppercase">Téléphone 3</small>
                <a href="tel:+21654590027" class="text-decoration-none" style="font-weight:600;font-size:.88rem">(+216) 54 590 027</a>
              </div>
              <div class="mb-2">
                <small class="d-block text-muted" style="font-size:.72rem;letter-spacing:.06em;text-transform:uppercase">Email</small>
                <a href="mailto:contact@laperle-immobiliere.com" class="text-decoration-none" style="font-weight:600;font-size:.82rem;word-break:break-all">contact@laperle-immobiliere.com</a>
              </div>
              <div class="mb-0">
                <small class="d-block text-muted" style="font-size:.72rem;letter-spacing:.06em;text-transform:uppercase">Horaires</small>
                <span style="font-size:.85rem">Lun–Ven 9h–18h<br>Sam 9h–13h</span>
              </div>
            </div>
          </div>
        </div>

        {{-- ===================== COL 3 — LATEST OFFERS ===================== --}}
        <div class="col-12 col-lg-4">
          <div class="panel h-100">
            <div class="panel-head" style="margin-bottom:.85rem;display:flex;justify-content:space-between;align-items:center;gap:.5rem">
              <div>
                <h2 class="fs-6 mb-0" style="font-weight:700">Nos dernières offres</h2>
                <span class="text-muted small">
                  {{ $totalAvailable ?? $latest->count() }}
                  bien{{ ($totalAvailable ?? $latest->count()) === 1 ? '' : 's' }}
                </span>
              </div>
              <a href="{{ route('properties.index') }}" class="small text-decoration-none" style="white-space:nowrap">Tout voir →</a>
            </div>

            @forelse ($latest as $listing)
              <a href="{{ route('properties.show', $listing) }}"
                 class="d-flex gap-3 text-decoration-none py-2"
                 style="border-top:1px solid #f0f0ea">
                <img src="{{ $listing->image_url }}" alt="{{ $listing->image_alt }}"
                     width="80" height="60"
                     style="object-fit:cover;border-radius:6px;flex-shrink:0;background:#eee">
                <div style="min-width:0;flex:1">
                  <strong class="d-block text-dark" style="font-size:.85rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $listing->title }}</strong>
                  <span class="text-muted" style="font-size:.78rem">{{ $listing->neighborhood }} · {{ $listing->type_label }}</span>
                  <span class="d-block" style="color:#17423a;font-weight:700;font-size:.88rem;margin-top:.15rem">{{ $listing->display_price }}</span>
                </div>
              </a>
            @empty
              <p class="text-muted small mb-0">Aucune offre disponible pour le moment.</p>
            @endforelse

            @if ($latest->isNotEmpty())
              <a href="{{ route('properties.index') }}"
                 class="btn btn-line btn-sm w-100 mt-3"
                 style="font-size:.82rem">
                Parcourir tous les biens
              </a>
            @endif
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- ============= GOOGLE MAP ============= --}}
  <section class="section-sm pt-0" aria-labelledby="map-title">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
        <div>
          <span class="eyebrow">Nous trouver</span>
          <h2 id="map-title" class="mb-1">La Perle Immobilière à Hammamet</h2>
          <p class="text-muted mb-0" style="font-size:.9rem">
            Avenue des États-Unis, 8050 Hammamet — Lun–Ven 9h–18h, Sam 9h–13h
          </p>
        </div>
        <a href="https://www.google.com/maps/place/La+Perle+Immobili%C3%A8re+Hammamet/@36.405691,10.591678,13z/data=!4m6!3m5!1s0x12fd618ddecfdd2b:0xb9c3226ec6e555e7!8m2!3d36.4056905!4d10.5916775!16s%2Fg%2F11f3rllvm9!5m1!1e1?hl=fr"
           target="_blank"
           rel="noopener"
           class="btn btn-line btn-sm">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:1em;height:1em;vertical-align:-0.15em;margin-right:.35em"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
          Ouvrir dans Google Maps
        </a>
      </div>

      <div style="border-radius:12px;overflow:hidden;border:1px solid #e8e8e2;box-shadow:0 1px 3px rgba(0,0,0,.05)">
        <iframe
          src="https://www.google.com/maps?q=36.4056905,10.5916775&z=16&output=embed&hl=fr"
          width="100%"
          height="420"
          style="border:0;display:block"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen
          title="La Perle Immobilière Hammamet sur Google Maps">
        </iframe>
      </div>

      <div class="row g-3 mt-3">
        <div class="col-md-4">
          <div class="d-flex gap-2" style="font-size:.88rem">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0;width:1.15em;height:1.15em;margin-top:.15em;color:#17423a"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
            <div>
              <strong class="d-block">Adresse</strong>
              <span class="text-muted">Avenue des États-Unis<br>8050 Hammamet, Tunisie</span>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="d-flex gap-2" style="font-size:.88rem">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0;width:1.15em;height:1.15em;margin-top:.15em;color:#17423a"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <div>
              <strong class="d-block">Horaires</strong>
              <span class="text-muted">Lun–Ven 9h00–18h00<br>Sam 9h00–13h00</span>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="d-flex gap-2" style="font-size:.88rem">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0;width:1.15em;height:1.15em;margin-top:.15em;color:#17423a"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
            <div>
              <strong class="d-block">Téléphone</strong>
              <a href="tel:+21672282120" class="text-muted text-decoration-none">(+216) 72 282 120</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============= DEPARTMENTS ============= --}}
  <section class="section-sm pt-0">
    <div class="container">
      <div class="dept-grid">
        <article class="dept reveal">
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/></svg>
          </div>
          <h2>Vendeurs</h2>
          <p>Estimation gratuite, mise en vente, visites, négociation jusqu'au compromis.</p>
          <ul>
            <li><a href="tel:+21672282120">(+216) 72 282 120</a></li>
            <li><a href="mailto:contact@laperle-immobiliere.com?subject=Estimation%20-%20Vendeur">contact@laperle-immobiliere.com</a></li>
          </ul>
        </article>

        <article class="dept reveal d1">
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7.5" cy="15.5" r="4.5"/><path d="m10.7 12.3 9.8-9.8M17 6l3 3M14.5 8.5l2 2"/></svg>
          </div>
          <h2>Acheteurs</h2>
          <p>Sélection personnalisée, visites organisées et accompagnement jusqu'à la remise des clés.</p>
          <ul>
            <li><a href="tel:+21623402852">(+216) 23 402 852</a></li>
            <li><a href="mailto:contact@laperle-immobiliere.com?subject=Recherche%20-%20Acheteur">contact@laperle-immobiliere.com</a></li>
          </ul>
        </article>

        <article class="dept reveal d2">
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M16 4a4 4 0 0 1 0 8M22 21a7 7 0 0 0-4-6.3"/></svg>
          </div>
          <h2>Gestion locative</h2>
          <p>Recherche de locataires, encaissement des loyers, état des lieux et suivi des réparations.</p>
          <ul>
            <li><a href="tel:+21654590027">(+216) 54 590 027</a></li>
            <li><a href="mailto:contact@laperle-immobiliere.com?subject=Gestion%20locative">contact@laperle-immobiliere.com</a></li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  {{-- ============= FAQ ============= --}}
  <section class="section-sm pt-0">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
          <span class="eyebrow">Questions fréquentes</span>
          <h2>Avant de nous écrire</h2>
        </div>
        <div class="col-lg-8">
          <div class="faq">
            <details>
              <summary>Comment faire estimer mon bien à Hammamet ?
                <span class="plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a">
                <p>Remplissez le formulaire en choisissant « Vendeur ». Nous vous contactons sous 24h ouvrées pour organiser une visite gratuite et vous remettre une estimation écrite basée sur les transactions récentes du quartier.</p>
              </div>
            </details>
            <details>
              <summary>Quels sont vos honoraires ?
                <span class="plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a">
                <p>Nos honoraires sont de 2 à 3 % du prix de vente pour une transaction, et d'un mois de loyer pour une location ou la mise en place d'une gestion locative. Aucun frais caché, aucun frais d'entrée.</p>
              </div>
            </details>
            <details>
              <summary>Puis-je visiter un bien ce week-end ?
                <span class="plus" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></span>
              </summary>
              <div class="faq-a">
                <p>Oui. Sur chaque annonce, cliquez « Planifier une visite » ou contactez-nous directement au (+216) 23 402 852. Nous organisons des visites le samedi matin et en soirée en semaine.</p>
              </div>
            </details>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection