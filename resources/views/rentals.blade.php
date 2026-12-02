<!DOCTYPE html>
<html lang="en">
<head>
  <script>document.documentElement.classList.add('js')</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Available Rentals &mdash; Keyhold Property Management</title>
  <meta name="description" content="Browse homes and apartments for rent in Port Alder managed by Keyhold. Filter by bedrooms, rent, pets and neighborhood, then apply online.">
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
        <a href="portal.html#pay" class="hide-sm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg> Pay rent</a>
        <a href="maintenance.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg> Request a repair</a>
        <a href="tel:+15550140199" class="emergency"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg> 24/7 emergencies <span class="hide-sm">(555) 014-0199</span></a>
      </div>
    </div>
  </div>

  <!-- ============================ NAVBAR ============================ -->
  <header class="site-nav">
    <nav class="navbar navbar-expand-lg" aria-label="Primary">
      <div class="container">
        <a class="brand" href="index.html" aria-label="Keyhold Property Management, home">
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
            <li class="nav-item"><a class="nav-link" href="rentals.html" aria-current="page">Rentals</a></li>
            <li class="nav-item"><a class="nav-link" href="owners.html">For owners</a></li>
            <li class="nav-item"><a class="nav-link" href="portal.html">Tenant portal</a></li>
            <li class="nav-item"><a class="nav-link" href="maintenance.html">Repairs</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
            <li class="nav-item"><a class="btn btn-key nav-cta" href="owners.html#assessment">Free rental analysis</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main id="main">
    <section class="page-hero plan-grid" aria-labelledby="page-title">
      <div class="container">
        <div class="page-hero-grid">
          <div>
            <ol class="crumbs" aria-label="Breadcrumb"><li><a href="index.html">Home</a></li><li aria-current="page">Rentals</li></ol>
            <h1 id="page-title">Homes for rent in Port Alder</h1>
            <p>Apartments, townhomes and houses managed by Keyhold. Every home is inspected before move-in, repairs go through a 24/7 desk, and you can apply online in about 15 minutes.</p>
          </div>
          <div class="hero-facts">
            <div><strong>12</strong><span>Homes listed this week</span></div>
            <div><strong>$45</strong><span>Application fee per adult</span></div>
            <div><strong>48 hrs</strong><span>Typical approval time</span></div>
            <div><strong>7</strong><span>Homes taking cats &amp; dogs</span></div>
          </div>
        </div>
      </div>
    </section>

    <section class="section-sm" aria-label="Rental search">
      <div class="container">
        <div class="rentals-layout">
          <aside class="filters" id="filters" aria-labelledby="filters-title">
            <h2 id="filters-title"><span class="d-inline-flex align-items-center gap-2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg> Filters</span>
              <button type="button" class="btn btn-line btn-sm filters-toggle" aria-expanded="false" aria-controls="filters-body">Show filters</button>
            </h2>
            <form class="filters-body" id="filters-body" data-filters>
              <fieldset class="filter-group">
                <legend>Bedrooms</legend>
                <div class="chip-set">
                  <div class="chip"><input type="radio" name="beds" id="beds-any" value="any" checked><label for="beds-any">Any</label></div>
                  <div class="chip"><input type="radio" name="beds" id="beds-0" value="0"><label for="beds-0">Studio</label></div>
                  <div class="chip"><input type="radio" name="beds" id="beds-1" value="1"><label for="beds-1">1+</label></div>
                  <div class="chip"><input type="radio" name="beds" id="beds-2" value="2"><label for="beds-2">2+</label></div>
                  <div class="chip"><input type="radio" name="beds" id="beds-3" value="3"><label for="beds-3">3+</label></div>
                </div>
              </fieldset>
              <fieldset class="filter-group">
                <legend>Monthly rent</legend>
                <div class="range-row">
                  <div>
                    <label for="rent-min">Minimum <output id="rent-min-out" for="rent-min">$1,000</output></label>
                    <input type="range" class="form-range" id="rent-min" name="min" min="1000" max="3500" step="50" value="1000">
                  </div>
                  <div>
                    <label for="rent-max">Maximum <output id="rent-max-out" for="rent-max">$3,500</output></label>
                    <input type="range" class="form-range" id="rent-max" name="max" min="1000" max="3500" step="50" value="3500">
                  </div>
                </div>
              </fieldset>
              <fieldset class="filter-group">
                <legend>Pets</legend>
                <label class="visually-hidden" for="pets">Pets allowed</label>
                <select class="form-select" id="pets" name="pets">
                  <option value="any">No preference</option>
                  <option value="cats">Cats allowed</option>
                  <option value="dogs">Dogs allowed</option>
                  <option value="both">Cats and dogs allowed</option>
                </select>
              </fieldset>
              <fieldset class="filter-group">
                <legend>Neighborhood</legend>
                <div class="chip-set">
                  <div class="chip"><input type="checkbox" name="hood" id="h-harbor" value="Harbor Row"><label for="h-harbor">Harbor Row</label></div>
                  <div class="chip"><input type="checkbox" name="hood" id="h-linden" value="Linden Park"><label for="h-linden">Linden Park</label></div>
                  <div class="chip"><input type="checkbox" name="hood" id="h-mill" value="Old Mill"><label for="h-mill">Old Mill</label></div>
                  <div class="chip"><input type="checkbox" name="hood" id="h-north" value="Northgate"><label for="h-north">Northgate</label></div>
                  <div class="chip"><input type="checkbox" name="hood" id="h-river" value="Riverbend"><label for="h-river">Riverbend</label></div>
                  <div class="chip"><input type="checkbox" name="hood" id="h-cedar" value="Cedar Hill"><label for="h-cedar">Cedar Hill</label></div>
                </div>
              </fieldset>
              <button type="reset" class="btn btn-line btn-sm w-100">Clear all filters</button>
            </form>
          </aside>

          <div>
            <div class="results-bar">
              <p class="results-count" aria-live="polite" id="results-count"><span>12</span> homes match</p>
              <div class="sort-wrap">
                <label for="sort">Sort by</label>
                <select class="form-select" id="sort">
                  <option value="soonest">Soonest available</option>
                  <option value="rent-asc">Rent: low to high</option>
                  <option value="rent-desc">Rent: high to low</option>
                  <option value="size">Largest first</option>
                </select>
              </div>
            </div>

            <div class="rental-grid" id="rental-grid">
              <!-- JavaScript renders all rentals from the RENTALS array in js/main.js.
                   These three cards are what visitors see with JavaScript turned off. -->
              <article class="rental-card">
                <div class="rental-media">
                  <img src="img/r-3.jpg" alt="Bright dining area with a round table and city views" width="720" height="540" loading="lazy">
                  <span class="pill pill-ok">Available now</span>
                  <span class="rental-price">$1,590<small>/mo</small></span>
                </div>
                <div class="rental-body">
                  <p class="rental-hood">Harbor Row &middot; Apartment</p>
                  <h3><a href="listing.html">The Wharfside, Unit 612</a></h3>
                  <ul class="rental-facts"><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18V7M3 13h18v5M21 13a3 3 0 0 0-3-3h-7v3"/><circle cx="7" cy="10" r="1.6"/></svg> 1 bed</li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M6 12V6a2 2 0 0 1 4 0M6 19l-1 2M18 19l1 2"/></svg> 1 bath</li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="M4 9h3M4 14h3M9 4v3M14 4v3"/></svg> 680 sq ft</li></ul>
                  <div class="rental-foot"><span class="pets"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6.5" cy="10" r="1.8"/><circle cx="10" cy="5.8" r="1.8"/><circle cx="14" cy="5.8" r="1.8"/><circle cx="17.5" cy="10" r="1.8"/><path d="M12 12c-3 0-5.5 3.6-5.5 5.6 0 2.2 2.5 2 5.5 1.2 3 .8 5.5 1 5.5-1.2 0-2-2.5-5.6-5.5-5.6z"/></svg> Cats only</span><span>Rooftop deck</span></div>
                </div>
              </article>
              <article class="rental-card">
                <div class="rental-media">
                  <img src="img/r-2.jpg" alt="Brick walk-up apartment building on Linden Avenue" width="720" height="540" loading="lazy">
                  <span class="pill pill-ok">Available Nov 1</span>
                  <span class="rental-price">$1,875<small>/mo</small></span>
                </div>
                <div class="rental-body">
                  <p class="rental-hood">Linden Park &middot; Apartment</p>
                  <h3><a href="listing.html">418 Linden Avenue, Unit 3B</a></h3>
                  <ul class="rental-facts"><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18V7M3 13h18v5M21 13a3 3 0 0 0-3-3h-7v3"/><circle cx="7" cy="10" r="1.6"/></svg> 2 beds</li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M6 12V6a2 2 0 0 1 4 0M6 19l-1 2M18 19l1 2"/></svg> 1 bath</li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="M4 9h3M4 14h3M9 4v3M14 4v3"/></svg> 940 sq ft</li></ul>
                  <div class="rental-foot"><span class="pets"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6.5" cy="10" r="1.8"/><circle cx="10" cy="5.8" r="1.8"/><circle cx="14" cy="5.8" r="1.8"/><circle cx="17.5" cy="10" r="1.8"/><path d="M12 12c-3 0-5.5 3.6-5.5 5.6 0 2.2 2.5 2 5.5 1.2 3 .8 5.5 1 5.5-1.2 0-2-2.5-5.6-5.5-5.6z"/></svg> Cats &amp; dogs</span><span>Laundry in unit</span></div>
                </div>
              </article>
              <article class="rental-card">
                <div class="rental-media">
                  <img src="img/r-5.jpg" alt="Living room with a stone fireplace and white armchairs" width="720" height="540" loading="lazy">
                  <span class="pill pill-warn">Available Dec 1</span>
                  <span class="rental-price">$2,390<small>/mo</small></span>
                </div>
                <div class="rental-body">
                  <p class="rental-hood">Riverbend &middot; House</p>
                  <h3><a href="listing.html">62 Birchwood Drive</a></h3>
                  <ul class="rental-facts"><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18V7M3 13h18v5M21 13a3 3 0 0 0-3-3h-7v3"/><circle cx="7" cy="10" r="1.6"/></svg> 3 beds</li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M6 12V6a2 2 0 0 1 4 0M6 19l-1 2M18 19l1 2"/></svg> 2 baths</li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="M4 9h3M4 14h3M9 4v3M14 4v3"/></svg> 1,560 sq ft</li></ul>
                  <div class="rental-foot"><span class="pets"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6.5" cy="10" r="1.8"/><circle cx="10" cy="5.8" r="1.8"/><circle cx="14" cy="5.8" r="1.8"/><circle cx="17.5" cy="10" r="1.8"/><path d="M12 12c-3 0-5.5 3.6-5.5 5.6 0 2.2 2.5 2 5.5 1.2 3 .8 5.5 1 5.5-1.2 0-2-2.5-5.6-5.5-5.6z"/></svg> Cats &amp; dogs</span><span>Fenced yard</span></div>
                </div>
              </article>
            </div>
            <p class="js-note">Turn on JavaScript to see and filter all 12 rentals, or call leasing at (555) 014-2230.</p>

            <div class="empty-state" id="empty-state" role="status">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/></svg>
              <h2 class="h4">No homes match those filters</h2>
              <p class="text-muted-k">Try a wider rent range or another neighborhood. New homes are listed most weeks.</p>
              <button type="button" class="btn btn-key btn-sm" data-clear-filters>Clear all filters</button>
            </div>

            <div class="waitlist">
              <div>
                <h2>Not seeing the right home?</h2>
                <p>Tell leasing what you need and we&rsquo;ll email you before new homes go public.</p>
              </div>
              <a href="contact.html?topic=leasing" class="btn btn-key">Join the early-alert list</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ============================ FOOTER ============================ -->
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
          <a class="brand" href="index.html" aria-label="Keyhold Property Management, home">
            <svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="11" fill="currentColor"/><g class="kh" fill="#d6a04a"><circle cx="20" cy="16" r="5.5"/><path d="M17.2 19.5h5.6l1.7 10.5h-9z"/></g></svg>
            <span><span class="brand-name">Keyhold</span><span class="brand-sub">Property Management</span></span>
          </a>
          <p class="footer-about">Full-service residential management for owners of homes, duplexes and small apartment buildings across Port Alder and the river towns.</p>
          <div class="footer-badges"><span>1,240 homes managed</span><span>Licensed &amp; bonded</span><span>Equal housing opportunity</span></div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
          <h2>Owners</h2>
          <ul>
            <li><a href="owners.html#services">Services</a></li>
            <li><a href="owners.html#compare">Fee plans</a></li>
            <li><a href="owners.html#calculator">Income calculator</a></li>
            <li><a href="owners.html#assessment">Free rental analysis</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
          <h2>Residents</h2>
          <ul>
            <li><a href="rentals.html">Available rentals</a></li>
            <li><a href="listing.html#apply">Apply online</a></li>
            <li><a href="portal.html">Tenant portal</a></li>
            <li><a href="maintenance.html">Request a repair</a></li>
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
</body>
</html>
