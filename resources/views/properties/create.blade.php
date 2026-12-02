<!DOCTYPE html>
<html lang="en">
<head>
  <script>document.documentElement.classList.add('js')</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Add a property &mdash; Keyhold Property Management</title>
  <meta name="description" content="Publish a new property listing on Keyhold: transaction type, property type, location, room counts, price, description, amenities and photos.">
  <meta name="theme-color" content="#17423a">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Figtree:ital,wght@0,400..800;1,400&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/vendor/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <a class="skip-link" href="#main">Skip to main content</a>

  <!-- ============================ TOP BAR ============================ -->
  <div class="topbar">
    <div class="container">
      <p class="topbar-left mb-0"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg> Port Alder&rsquo;s local property managers since 2009 &middot; Licensed broker #PA-40218</p>
      <div class="topbar-right">
        <a href="{{ route('properties.index') }}" class="hide-sm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/></svg> My listings</a>
        <a href="{{ route('rentals.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg> Browse rentals</a>
        <a href="tel:+15550140199" class="emergency"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg> Agent help <span class="hide-sm">(555) 014-0199</span></a>
      </div>
    </div>
  </div>

  <!-- ============================ NAVBAR ============================ -->
  <header class="site-nav">
    <nav class="navbar navbar-expand-lg" aria-label="Primary">
      <div class="container">
        <a class="brand" href="{{ route('home') }}" aria-label="Keyhold Property Management, home">
          <svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="11" fill="currentColor"/><g class="kh" fill="#d6a04a"><circle cx="20" cy="16" r="5.5"/><path d="M17.2 19.5h5.6l1.7 10.5h-9z"/></g></svg>
          <span>
            <span class="brand-name">Keyhold</span>
            <span class="brand-sub">Property Management</span>
          </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-nav" aria-controls="primary-nav" aria-expanded="false" aria-label="Toggle navigation menu">
          <span class="toggler-bar"></span><span class="toggler-bar"></span><span class="toggler-bar"></span>
        </button>
        <div class="collapse navbar-collapse" id="primary-nav">
          <ul class="navbar-nav nav-menu ms-auto align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="{{ route('rentals.index') }}">Rentals</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('owners.index') }}">For owners</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('portal.index') }}">Tenant portal</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('properties.create') }}" aria-current="page">Add property</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('contact.index') }}">Contact</a></li>
            <li class="nav-item"><a class="btn btn-key nav-cta" href="{{ route('owners.index') }}#assessment">Free rental analysis</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main id="main">
    @if (session('status'))
      <div class="container mt-3">
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
      </div>
    @endif
    @if (session('error'))
      <div class="container mt-3">
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
      </div>
    @endif

    <section class="page-hero plan-grid" aria-labelledby="page-title">
      <div class="container">
        <div class="page-hero-grid">
          <div>
            <ol class="crumbs" aria-label="Breadcrumb">
              <li><a href="{{ route('home') }}">Home</a></li>
              <li><a href="{{ route('properties.index') }}">My listings</a></li>
              <li aria-current="page">Add property</li>
            </ol>
            <h1 id="page-title">Add a property</h1>
            <p>Publish a new listing in a few minutes. Fill in the essentials here and upload photos; our team reviews every submission within two business days before it goes live.</p>
          </div>
          <div class="hero-facts">
            <div><strong>Free</strong><span>To publish a listing</span></div>
            <div><strong>2 days</strong><span>Average review time</span></div>
          </div>
        </div>
      </div>
    </section>

    <section class="section-sm">
      <div class="container">
        <div class="maint-layout">
          <form class="form-card" method="POST" action="{{ route('properties.store') }}"
                enctype="multipart/form-data" novalidate>
            @csrf

            {{-- ═══════════════════════════════════════════════════════════
                 1. Listing type
                 ═══════════════════════════════════════════════════════════ --}}
            <fieldset class="form-section">
              <legend class="fieldset-title"><span class="n">1</span> Listing type</legend>

              <span class="form-label d-block mb-2">Transaction</span>
              <div class="tiles field-group" role="radiogroup" aria-label="Transaction type">
                <div class="tile">
                  <input type="radio" name="transaction" id="tr-sale" value="sale"
                         @checked(old('transaction') === 'sale')>
                  <label for="tr-sale">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/></svg>
                    For sale<small>One-time price</small>
                  </label>
                </div>
                <div class="tile">
                  <input type="radio" name="transaction" id="tr-rent" value="rent"
                         @checked(old('transaction', 'rent') === 'rent')>
                  <label for="tr-rent">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    For rent<small>Monthly rent</small>
                  </label>
                </div>
              </div>
              @error('transaction')<span class="field-error">{{ $message }}</span>@enderror

              <span class="form-label d-block mt-4 mb-2">Property type</span>
              <div class="tiles field-group" role="radiogroup" aria-label="Property type">
                @foreach ([
                  'apartment'  => ['Apartment', 'Flats and units',      '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h1M15 6h1M8 10h1M15 10h1M8 14h1M15 14h1"/>'],
                  'house'      => ['House',     'Detached home',        '<path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>'],
                  'villa'      => ['Villa',     'Standalone with land', '<path d="M2 12h20"/><path d="M4 12v8h16v-8"/><path d="M8 12V6h8v6"/><circle cx="12" cy="9" r="1.5"/>'],
                  'land'       => ['Land',      'Plot or terrain',      '<path d="M3 18h18"/><path d="M4 18 9 8l4 7 3-4 4 7"/>'],
                  'commercial' => ['Commercial','Office or shop',       '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>'],
                  'other'      => ['Other',     'Something else',       '<circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/>'],
                ] as $val => [$label, $hint, $svg])
                  <div class="tile">
                    <input type="radio" name="property_type" id="pt-{{ $val }}" value="{{ $val }}"
                           @checked(old('property_type') === $val)>
                    <label for="pt-{{ $val }}">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg !!}</svg>
                      {{ $label }}<small>{{ $hint }}</small>
                    </label>
                  </div>
                @endforeach
              </div>
              @error('property_type')<span class="field-error">{{ $message }}</span>@enderror
            </fieldset>

            {{-- ═══════════════════════════════════════════════════════════
                 2. Location
                 ═══════════════════════════════════════════════════════════ --}}
            <fieldset class="form-section">
              <legend class="fieldset-title"><span class="n">2</span> Where is it?</legend>
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label" for="pr-street">Street address</label>
                  <input class="form-control" id="pr-street" name="street"
                         placeholder="e.g. 27 Ferris Lane" autocomplete="street-address"
                         value="{{ old('street') }}" required>
                  @error('street')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="pr-city">City</label>
                  <input class="form-control" id="pr-city" name="city"
                         value="{{ old('city', 'Port Alder') }}" required>
                  @error('city')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="pr-postal">Postal code <span class="opt">(optional)</span></label>
                  <input class="form-control" id="pr-postal" name="postal_code"
                         value="{{ old('postal_code') }}">
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="pr-neigh">Neighborhood <span class="opt">(optional)</span></label>
                  <input class="form-control" id="pr-neigh" name="neighborhood"
                         placeholder="e.g. Linden Park"
                         value="{{ old('neighborhood') }}">
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="pr-country">Country</label>
                  <select class="form-select" id="pr-country" name="country" required>
                    @foreach (['TN' => 'Tunisia', 'FR' => 'France', 'DZ' => 'Algeria', 'MA' => 'Morocco'] as $code => $name)
                      <option value="{{ $code }}" @selected(old('country', 'TN') === $code)>{{ $name }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </fieldset>

            {{-- ═══════════════════════════════════════════════════════════
                 3. Details
                 ═══════════════════════════════════════════════════════════ --}}
            <fieldset class="form-section">
              <legend class="fieldset-title"><span class="n">3</span> Property details</legend>
              <div class="row g-3">
                <div class="col-sm-4">
                  <label class="form-label" for="pr-beds">Bedrooms</label>
                  <select class="form-select" id="pr-beds" name="bedrooms" required>
                    <option value="">Choose&hellip;</option>
                    <option value="0" @selected(old('bedrooms') === '0')>Studio</option>
                    @foreach ([1,2,3,4,5,6,7,8] as $n)
                      <option value="{{ $n }}" @selected(old('bedrooms') === (string) $n)>{{ $n }}</option>
                    @endforeach
                    <option value="9" @selected(old('bedrooms') === '9')>9+</option>
                  </select>
                  @error('bedrooms')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="col-sm-4">
                  <label class="form-label" for="pr-baths">Bathrooms</label>
                  <select class="form-select" id="pr-baths" name="bathrooms" required>
                    <option value="">Choose&hellip;</option>
                    @foreach ([1,2,3,4,5,6] as $n)
                      <option value="{{ $n }}" @selected(old('bathrooms') === (string) $n)>{{ $n }}</option>
                    @endforeach
                    <option value="7" @selected(old('bathrooms') === '7')>7+</option>
                  </select>
                  @error('bathrooms')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="col-sm-4">
                  <label class="form-label" for="pr-area">Area (m&sup2;)</label>
                  <input class="form-control" type="number" id="pr-area" name="area_sqm"
                         min="1" max="100000" step="1"
                         value="{{ old('area_sqm') }}" required>
                  @error('area_sqm')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="col-sm-4">
                  <label class="form-label" for="pr-price">Price</label>
                  <div class="input-wrap">
                    <span aria-hidden="true">$</span>
                    <input class="form-control" type="number" id="pr-price" name="price"
                           min="0" step="1"
                           value="{{ old('price') }}" required>
                  </div>
                  <p class="form-text mt-1 mb-0">Sale price or monthly rent, depending on the listing type.</p>
                  @error('price')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="col-sm-4">
                  <label class="form-label" for="pr-year">Year built <span class="opt">(optional)</span></label>
                  <input class="form-control" type="number" id="pr-year" name="year_built"
                         min="1800" max="{{ date('Y') }}"
                         value="{{ old('year_built') }}">
                </div>
                <div class="col-sm-4">
                  <label class="form-label" for="pr-floor">Floor <span class="opt">(optional)</span></label>
                  <input class="form-control" id="pr-floor" name="floor"
                         placeholder="e.g. 3 of 5"
                         value="{{ old('floor') }}">
                </div>
                <div class="col-12">
                  <label class="form-label" for="pr-desc">Description</label>
                  <textarea class="form-control" id="pr-desc" name="description"
                            rows="6" minlength="40" maxlength="2000" required
                            aria-describedby="pr-count"
                            placeholder="Describe the property: layout, light, recent renovations, what makes it unique, nearby amenities. Buyers and renters read this carefully.">{{ old('description') }}</textarea>
                  @error('description')<span class="field-error">{{ $message }}</span>@enderror
                  <p class="char-count" id="pr-count" aria-live="polite">0 / 2000</p>
                </div>
              </div>
            </fieldset>

            {{-- ═══════════════════════════════════════════════════════════
                 4. Amenities
                 ═══════════════════════════════════════════════════════════ --}}
            <fieldset class="form-section">
              <legend class="fieldset-title"><span class="n">4</span> Amenities</legend>
              <p class="form-text mt-0 mb-3">Tick everything the property includes.</p>
              <div class="row g-2">
                @foreach ([
                  'pool'        => 'Swimming pool',
                  'parking'     => 'Parking',
                  'garden'      => 'Garden',
                  'elevator'    => 'Elevator',
                  'balcony'     => 'Balcony / terrace',
                  'ac'          => 'Air conditioning',
                  'heating'     => 'Central heating',
                  'furnished'   => 'Furnished',
                  'fireplace'   => 'Fireplace',
                  'security'    => '24h security',
                  'gym'         => 'Gym',
                  'fiber'       => 'Fiber internet',
                ] as $val => $label)
                  <div class="col-6 col-md-4">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox"
                             name="amenities[]" value="{{ $val }}"
                             id="am-{{ $val }}"
                             @checked(in_array($val, old('amenities', []), true))>
                      <label class="form-check-label" for="am-{{ $val }}">{{ $label }}</label>
                    </div>
                  </div>
                @endforeach
              </div>
            </fieldset>

            {{-- ═══════════════════════════════════════════════════════════
                 5. Photos
                 ═══════════════════════════════════════════════════════════ --}}
            <fieldset class="form-section">
              <legend class="fieldset-title"><span class="n">5</span> Photos <span class="opt fw-normal fs-6 text-muted-k">(required, at least one)</span></legend>
              <div class="dropzone" data-dropzone>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="6" width="18" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/><path d="M8 6l1.5-2h5L16 6"/></svg>
                <p><label for="pr-photos">Choose photos</label> or drag them here. Up to 10 images, 8 MB each. JPG or PNG.</p>
                <input type="file" id="pr-photos" name="photos[]" accept="image/jpeg,image/png" multiple required>
              </div>
              @error('photos')<span class="field-error">{{ $message }}</span>@enderror
              @error('photos.*')<span class="field-error">{{ $message }}</span>@enderror
              <ul class="previews" data-previews aria-label="Selected photos"></ul>
            </fieldset>

            <button type="submit" class="btn btn-key btn-lg">
              Publish property
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
            <p class="form-note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5h.01"/></svg> Every listing is reviewed by our team within two business days. You can edit or unpublish it any time from your dashboard.</p>
          </form>

          {{-- ═══════════════════════════════════════════════════════════
               Sidebar
               ═══════════════════════════════════════════════════════════ --}}
          <aside aria-label="Listing tips">
            <div class="side-card alert-card">
              <h2>Before you publish</h2>
              <p class="mb-2">A complete listing gets about 3&times; the enquiries of a sparse one. Make sure:</p>
              <ul>
                <li>At least 5 clear, daylit photos</li>
                <li>An honest description of the layout and condition</li>
                <li>Accurate price (we can suggest a range)</li>
                <li>Correct number of bedrooms and bathrooms</li>
                <li>Real amenities &mdash; no wishful tick-boxes</li>
              </ul>
            </div>

            <div class="side-card">
              <h2>What happens next</h2>
              <table class="response-table">
                <tbody>
                  <tr><th scope="row">Submit</th><td>You&rsquo;re here</td></tr>
                  <tr><th scope="row">Review</th><td>Within 2 business days</td></tr>
                  <tr><th scope="row">Live</th><td>Listed on 20+ sites</td></tr>
                  <tr><th scope="row">Enquiries</th><td>Forwarded instantly</td></tr>
                </tbody>
              </table>
            </div>

            <div class="side-card">
              <h2>Need a hand?</h2>
              <p class="mb-1">Our listing team can help with photos, pricing or the description.</p>
              <a class="big-phone" href="tel:+15550142210">(555) 014-2210</a>
              <ul class="mt-2">
                <li>Free photo shoot for Complete and Portfolio clients</li>
                <li>Suggested rent range from 40+ comparable listings</li>
                <li>Translation to French and Arabic on request</li>
              </ul>
            </div>
          </aside>
        </div>
      </div>
    </section>
  </main>

  <!-- ============================ FOOTER ============================ -->
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
          <a class="brand" href="{{ route('home') }}" aria-label="Keyhold Property Management, home">
            <svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="11" fill="currentColor"/><g class="kh" fill="#d6a04a"><circle cx="20" cy="16" r="5.5"/><path d="M17.2 19.5h5.6l1.7 10.5h-9z"/></g></svg>
            <span><span class="brand-name">Keyhold</span><span class="brand-sub">Property Management</span></span>
          </a>
          <p class="footer-about">Full-service residential management for owners of homes, duplexes and small apartment buildings across Port Alder and the river towns.</p>
          <div class="footer-badges"><span>1,240 homes managed</span><span>Licensed &amp; bonded</span><span>Equal housing opportunity</span></div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
          <h2>Owners</h2>
          <ul>
            <li><a href="{{ route('owners.index') }}#services">Services</a></li>
            <li><a href="{{ route('owners.index') }}#compare">Fee plans</a></li>
            <li><a href="{{ route('owners.index') }}#calculator">Income calculator</a></li>
            <li><a href="{{ route('owners.index') }}#assessment">Free rental analysis</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
          <h2>Residents</h2>
          <ul>
            <li><a href="{{ route('rentals.index') }}">Available rentals</a></li>
            <li><a href="{{ route('properties.create') }}">Add a listing</a></li>
            <li><a href="{{ route('portal.index') }}">Tenant portal</a></li>
            <li><a href="{{ route('contact.index') }}">Contact</a></li>
          </ul>
        </div>
        <div class="col-md-4 col-lg-4">
          <h2>Office</h2>
          <ul class="footer-contact">
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg><span>210 Foundry Street, Suite 300<br>Port Alder</span></li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg><a href="tel:+15550142200">(555) 014-2200</a></li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><a href="mailto:hello@example.com">hello@example.com</a></li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span>Mon&ndash;Fri 8:30&ndash;5:30 &middot; Sat 10&ndash;2</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; Keyhold Property Management. A fictional company for demonstration.</span>
        <span>Template by <a href="https://uicookies.com/">uiCookies</a></span>
      </div>
    </div>
  </footer>

  <div class="toast-note" role="status" aria-live="polite" id="toast"></div>

  <script src="{{ asset('js/vendor/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/main.js') }}"></script>
  <script>
    // Live character counter for the description field
    (function () {
      const ta = document.getElementById('pr-desc');
      const count = document.getElementById('pr-count');
      if (!ta || !count) return;
      const update = () => { count.textContent = ta.value.length + ' / 2000'; };
      ta.addEventListener('input', update);
      update();
    })();
  </script>
</body>
</html>