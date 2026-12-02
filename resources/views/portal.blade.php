<!DOCTYPE html>
<html lang="en">
<head>
  <script>document.documentElement.classList.add('js')</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tenant Portal &mdash; Keyhold Property Management</title>
  <meta name="description" content="Keyhold resident portal demo: see rent due, pay rent online, review payment history, track maintenance requests, download lease documents and read building notices.">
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
            <li class="nav-item"><a class="nav-link" href="rentals.html">Rentals</a></li>
            <li class="nav-item"><a class="nav-link" href="owners.html">For owners</a></li>
            <li class="nav-item"><a class="nav-link" href="portal.html" aria-current="page">Tenant portal</a></li>
            <li class="nav-item"><a class="nav-link" href="maintenance.html">Repairs</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
            <li class="nav-item"><a class="btn btn-key nav-cta" href="owners.html#assessment">Free rental analysis</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main id="main">
    <section class="portal-bar on-dark" aria-labelledby="page-title">
      <div class="container">
        <div class="portal-user">
          <span class="avatar brass" aria-hidden="true">MA</span>
          <div>
            <h1 id="page-title">Good evening, Maya</h1>
            <p>418 Linden Avenue, Unit 2A &middot; Lease ends August 31</p>
          </div>
        </div>
        <span class="demo-flag"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5h.01"/></svg> Demo portal: no real payments are made</span>
      </div>
    </section>

    <div class="container">
      <div class="portal-layout">
        <nav class="portal-nav" aria-label="Portal sections">
          <ul>
            <li><a href="#overview" class="active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg> Overview</a></li>
            <li><a href="#pay"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg> Pay rent</a></li>
            <li><a href="#history"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg> Payments</a></li>
            <li><a href="#requests"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg> Maintenance <span class="badge-n">2</span></a></li>
            <li><a href="#documents"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/></svg> Documents</a></li>
            <li><a href="#notices"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8"/><path d="M10 20a2 2 0 0 0 4 0"/></svg> Notices <span class="badge-n" data-unread>2</span></a></li>
          </ul>
          <div class="portal-help"><strong>Questions about your account?</strong>Resident desk: <a href="tel:+15550142240">(555) 014-2240</a></div>
        </nav>

        <div>
          <!-- Overview -->
          <div class="panel-row" id="overview">
            <section class="panel rent-due" aria-labelledby="due-title" data-rent-card>
              <div class="panel-head"><h2 id="due-title">Rent due</h2><span class="pill" data-due-pill>Due in 17 days</span></div>
              <div class="amount" data-balance>$1,871.20</div>
              <p class="due-meta" data-due-meta>Due November 1 &middot; late fee of $75 after November 5</p>
              <ul class="due-lines">
                <li><span>November rent</span><span>$1,825.00</span></li>
                <li><span>Water &amp; sewer (Oct)</span><span>$46.20</span></li>
              </ul>
              <div class="due-progress">
                <div class="track"><span style="width:45%"></span></div>
                <p>14 of 31 days into the billing month</p>
              </div>
              <div class="actions mt-3">
                <a href="#pay" class="btn btn-brass">Pay now</a>
                <a href="#history" class="btn btn-ghost-light">View history</a>
              </div>
            </section>

            <section class="panel" aria-labelledby="home-title">
              <div class="panel-head"><h2 id="home-title">Your home</h2><span class="pill pill-ok">Lease active</span></div>
              <div class="unit-card">
                <img src="img/gal-5.jpg" alt="Front door of 418 Linden Avenue" width="1200" height="800" loading="lazy">
                <div>
                  <h3>418 Linden Ave, Unit 2A</h3>
                  <p>2 bed &middot; 1 bath &middot; 910 sq ft</p>
                  <p>Manager: <strong>Owen Pratt</strong></p>
                </div>
              </div>
              <div class="mini-stats">
                <div><strong>$1,825</strong><span>Monthly rent</span></div>
                <div><strong>$1,800</strong><span>Deposit held in trust</span></div>
                <div><strong>On</strong><span>Autopay, from Nov 1</span></div>
                <div><strong>10 mo</strong><span>Left on lease</span></div>
              </div>
              <div class="quick-actions">
                <a href="maintenance.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg> New repair</a>
                <a href="#documents"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/></svg> My lease</a>
              </div>
            </section>
          </div>

          <!-- Pay rent -->
          <section class="panel" id="pay" aria-labelledby="pay-title">
            <div class="panel-head"><h2 id="pay-title">Pay rent</h2><p>Bank transfers are free and clear in 1&ndash;2 business days.</p></div>
            <form data-validate data-pay novalidate>
              <div class="form-success" role="status" tabindex="-1"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><div><strong>Payment scheduled.</strong><p data-pay-confirm>Confirmation KH-58210. A receipt has been sent to your email.</p></div></div>
              <fieldset class="mb-3">
                <legend class="form-label">Amount</legend>
                <div class="tiles">
                  <div class="tile"><input type="radio" name="amt" id="amt-full" value="1871.20" checked><label for="amt-full">Full balance<small>$1,871.20</small></label></div>
                  <div class="tile"><input type="radio" name="amt" id="amt-rent" value="1825"><label for="amt-rent">Rent only<small>$1,825.00</small></label></div>
                  <div class="tile"><input type="radio" name="amt" id="amt-other" value="other"><label for="amt-other">Other amount<small>Partial payment</small></label></div>
                </div>
                <div class="mt-3" data-other-wrap hidden>
                  <label class="form-label" for="amt-other-val">Amount to pay</label>
                  <input class="form-control" type="number" id="amt-other-val" min="1" max="1871.20" step="0.01" inputmode="decimal" placeholder="e.g. 900.00" style="max-width:220px">
                  <span class="field-error">Enter an amount between $1 and $1,871.20.</span>
                </div>
              </fieldset>
              <fieldset class="mb-3">
                <legend class="form-label">Pay with</legend>
                <div class="pay-methods tiles">
                  <div class="tile"><input type="radio" name="method" id="m-bank" value="0" checked><label for="m-bank"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1M10 21v-3h4v3"/></svg><span>Checking &bull;&bull;4417<small class="d-block">Free &middot; 1&ndash;2 days</small></span></label></div>
                  <div class="tile"><input type="radio" name="method" id="m-card" value="2.95"><label for="m-card"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg><span>Visa &bull;&bull;0921<small class="d-block">2.95% card fee &middot; instant</small></span></label></div>
                </div>
              </fieldset>
              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label" for="pay-date">Payment date</label>
                  <input class="form-control" type="date" id="pay-date" min="2026-10-15" max="2026-11-05" value="2026-10-15" required>
                  <span class="field-error">Choose a date within the next 30 days.</span>
                </div>
              </div>
              <div class="pay-summary" aria-live="polite">
                <div><span>Payment</span><span data-sum-amt>$1,871.20</span></div>
                <div><span>Processing fee</span><span data-sum-fee>$0.00</span></div>
                <div class="tot"><span>Total</span><span data-sum-total>$1,871.20</span></div>
              </div>
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="pay-ok" required>
                <label class="form-check-label" for="pay-ok">I authorize Keyhold to debit this account for the total shown.</label>
                <span class="field-error">Please confirm the payment authorization.</span>
              </div>
              <button type="submit" class="btn btn-key"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg> Schedule payment</button>
            </form>
          </section>

          <!-- History -->
          <section class="panel" id="history" aria-labelledby="hist-title">
            <div class="panel-head"><h2 id="hist-title">Payment history</h2><button type="button" class="btn btn-line btn-sm" data-show-all aria-controls="history-table" aria-expanded="false">Show all 8</button></div>
            <div class="history-wrap">
              <table class="data-table" id="history-table">
                <thead><tr><th scope="col">Date</th><th scope="col">Description</th><th scope="col">Method</th><th scope="col">Status</th><th scope="col" class="num">Amount</th></tr></thead>
                <tbody data-history>
                  <tr><td>Oct 1</td><td>October rent + water</td><td>Autopay &bull;&bull;4417</td><td><span class="pill pill-ok">Paid</span></td><td class="num">$1,871.40</td></tr>
                  <tr><td>Sep 1</td><td>September rent + water</td><td>Autopay &bull;&bull;4417</td><td><span class="pill pill-ok">Paid</span></td><td class="num">$1,866.10</td></tr>
                  <tr><td>Aug 22</td><td>Bike room key replacement</td><td>Visa &bull;&bull;0921</td><td><span class="pill pill-ok">Paid</span></td><td class="num">$25.00</td></tr>
                  <tr><td>Aug 3</td><td>August rent + water</td><td>Checking &bull;&bull;4417</td><td><span class="pill pill-warn">Paid 2 days late, fee waived</span></td><td class="num">$1,872.80</td></tr>
                  <tr class="extra"><td>Jul 1</td><td>July rent + water</td><td>Checking &bull;&bull;4417</td><td><span class="pill pill-ok">Paid</span></td><td class="num">$1,869.50</td></tr>
                  <tr class="extra"><td>Jun 1</td><td>June rent + water</td><td>Checking &bull;&bull;4417</td><td><span class="pill pill-ok">Paid</span></td><td class="num">$1,864.90</td></tr>
                  <tr class="extra"><td>May 1</td><td>May rent + water</td><td>Checking &bull;&bull;4417</td><td><span class="pill pill-ok">Paid</span></td><td class="num">$1,863.20</td></tr>
                  <tr class="extra"><td>Apr 28</td><td>Security deposit + first month</td><td>Checking &bull;&bull;4417</td><td><span class="pill pill-ok">Paid</span></td><td class="num">$3,625.00</td></tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- Maintenance -->
          <section class="panel" id="requests" aria-labelledby="req-title">
            <div class="panel-head"><h2 id="req-title">Maintenance requests</h2><a href="maintenance.html" class="btn btn-key btn-sm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg> New request</a></div>
            <div class="tickets">
              <article class="ticket">
                <div class="ticket-top"><h3><small>#4519</small> Dishwasher not draining</h3><span class="pill pill-info">In review</span></div>
                <p>Submitted Oct 14 &middot; Appliance &middot; Routine. Owen will confirm a visit time by tomorrow.</p>
                <ol class="stepper" aria-label="Progress: step 2 of 4"><li class="done">Submitted</li><li class="now">In review</li><li>Scheduled</li><li>Completed</li></ol>
              </article>
              <article class="ticket">
                <div class="ticket-top"><h3><small>#4502</small> Bedroom window latch loose</h3><span class="pill pill-warn">Scheduled</span></div>
                <p>Visit booked Fri, Oct 17, 9:00&ndash;12:00 with Alder Glass &amp; Glazing. You don&rsquo;t need to be home.</p>
                <ol class="stepper" aria-label="Progress: step 3 of 4"><li class="done">Submitted</li><li class="done">In review</li><li class="now">Scheduled</li><li>Completed</li></ol>
              </article>
              <article class="ticket">
                <div class="ticket-top"><h3><small>#4471</small> Kitchen faucet dripping</h3><span class="pill pill-ok">Completed</span></div>
                <p>Cartridge replaced Oct 9 by Northgate Plumbing. Rated 5 out of 5.</p>
                <ol class="stepper" aria-label="Progress: completed"><li class="done">Submitted</li><li class="done">In review</li><li class="done">Scheduled</li><li class="done">Completed</li></ol>
              </article>
            </div>
          </section>

          <div class="panel-row">
            <!-- Documents -->
            <section class="panel" id="documents" aria-labelledby="docs-title">
              <div class="panel-head"><h2 id="docs-title">Documents</h2></div>
              <ul class="docs">
                <li><span class="doc-icon">PDF</span><span class="meta"><strong>Lease agreement</strong><span>Signed Apr 24 &middot; 14 pages &middot; 1.2 MB</span></span><button type="button" class="icon-btn" data-demo-download aria-label="Download lease agreement"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg></button></li>
                <li><span class="doc-icon warn">PDF</span><span class="meta"><strong>Renewal offer, 12 months</strong><span>Action needed by Jun 30</span></span><button type="button" class="icon-btn" data-demo-download aria-label="Download renewal offer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg></button></li>
                <li><span class="doc-icon">PDF</span><span class="meta"><strong>Move-in inspection report</strong><span>126 photos &middot; 8.4 MB</span></span><button type="button" class="icon-btn" data-demo-download aria-label="Download move-in inspection report"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg></button></li>
                <li><span class="doc-icon">PDF</span><span class="meta"><strong>Building rules &amp; recycling guide</strong><span>Updated Mar 2</span></span><button type="button" class="icon-btn" data-demo-download aria-label="Download building rules"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg></button></li>
                <li><span class="doc-icon">PDF</span><span class="meta"><strong>Renter&rsquo;s insurance certificate</strong><span>Valid until Apr 30</span></span><button type="button" class="icon-btn" data-demo-download aria-label="Download insurance certificate"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg></button></li>
              </ul>
            </section>

            <!-- Notices -->
            <section class="panel" id="notices" aria-labelledby="notices-title">
              <div class="panel-head"><h2 id="notices-title">Building notices</h2></div>
              <div class="notices">
                <article class="notice">
                  <span class="when"><strong>22</strong><span>Oct</span></span>
                  <div><h3>Water off 9 am &ndash; 1 pm</h3><p>The city is replacing the main valve on Linden Avenue. Fill a jug the night before.</p></div>
                  <button type="button" class="mark-read">Mark read</button>
                </article>
                <article class="notice">
                  <span class="when"><strong>28</strong><span>Oct</span></span>
                  <div><h3>Gutter cleaning and roof check</h3><p>Crew on ladders at the back of the building from 8 am. Please move bikes from the rear yard.</p></div>
                  <button type="button" class="mark-read">Mark read</button>
                </article>
                <article class="notice read">
                  <span class="when"><strong>27</strong><span>Nov</span></span>
                  <div><h3>Office closed for Thanksgiving</h3><p>The 24/7 emergency line stays open: (555) 014-0199.</p></div>
                </article>
              </div>
            </section>
          </div>
        </div>
      </div>
    </div>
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

  <script src="js/vendor/bootstrap.bundle.min.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
