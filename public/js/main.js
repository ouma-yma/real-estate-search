/* ==================================================================
 * Keyhold — main.js
 * Vanilla JavaScript only, no jQuery. One function per feature, each
 * with guard clauses so it quietly does nothing on pages without it.
 * Content data (rentals, owner statement, calculator rents) sits at
 * the top of the file so it is easy to edit.
 * ================================================================== */
(() => {
  'use strict';

  /* ----------------------------------------------------------------
   * DATA — edit these arrays to change the demo content
   * ---------------------------------------------------------------- */

  // Rentals shown on rentals.html. `available` is an ISO date.
  const RENTALS = [
    { address: '418 Linden Avenue, Unit 3B', hood: 'Linden Park', type: 'Apartment', beds: 2, baths: 1, sqft: 940, rent: 1875, cats: true, dogs: true, available: '2026-11-01', img: 'img/r-2.jpg', alt: 'Brick walk-up apartment building on Linden Avenue', perk: 'Laundry in unit' },
    { address: 'The Wharfside, Unit 612', hood: 'Harbor Row', type: 'Apartment', beds: 1, baths: 1, sqft: 680, rent: 1590, cats: true, dogs: false, available: '2026-10-10', img: 'img/r-3.jpg', alt: 'Bright dining area with a round table and city views', perk: 'Rooftop deck' },
    { address: '62 Birchwood Drive', hood: 'Riverbend', type: 'House', beds: 3, baths: 2, sqft: 1560, rent: 2390, cats: true, dogs: true, available: '2026-12-01', img: 'img/r-5.jpg', alt: 'Living room with a stone fireplace and white armchairs', perk: 'Fenced yard' },
    { address: 'Bowen Building, Unit 3', hood: 'Old Mill', type: 'Loft', beds: 1, baths: 1, sqft: 860, rent: 1720, cats: true, dogs: true, available: '2026-11-15', img: 'img/r-1.jpg', alt: 'Painted brick facade of the Bowen Building', perk: '14 ft ceilings' },
    { address: '9 Orchard Street', hood: 'Cedar Hill', type: 'House', beds: 4, baths: 2, sqft: 1920, rent: 3150, cats: true, dogs: true, available: '2027-01-01', img: 'img/r-4.jpg', alt: 'Grey clapboard house with a covered porch in winter', perk: 'Two-car driveway' },
    { address: 'Foundry Lofts, Unit 4C', hood: 'Old Mill', type: 'Loft', beds: 1, baths: 1, sqft: 820, rent: 1760, cats: true, dogs: false, available: '2026-10-01', img: 'img/r-6.jpg', alt: 'Open-plan loft with two wooden dining tables', perk: 'Gym on site' },
    { address: '27 Ferris Lane', hood: 'Riverbend', type: 'Duplex', beds: 2, baths: 1, sqft: 1010, rent: 1690, cats: true, dogs: true, available: '2026-12-01', img: 'img/r-7.jpg', alt: 'Dark timber duplex houses with orange tile roofs', perk: 'Private garden' },
    { address: '155 Mercer Street, Unit 2', hood: 'Northgate', type: 'Apartment', beds: 2, baths: 2, sqft: 1060, rent: 2040, cats: false, dogs: false, available: '2026-11-15', img: 'img/r-8.jpg', alt: 'White kitchen with an island and mosaic backsplash', perk: 'Parking included' },
    { address: '3 Gull Point Road', hood: 'Harbor Row', type: 'House', beds: 3, baths: 2, sqft: 1480, rent: 2780, cats: true, dogs: true, available: '2027-01-15', img: 'img/r-9.jpg', alt: 'Shingled house with a deck overlooking the water', perk: 'Water views' },
    { address: 'Alder Court, Unit 11', hood: 'Northgate', type: 'Apartment', beds: 0, baths: 1, sqft: 470, rent: 1180, cats: true, dogs: false, available: '2026-10-05', img: 'img/r-10.jpg', alt: 'Stone-clad apartment building with balconies', perk: 'Elevator' },
    { address: '210 Quarry Street, Unit 1A', hood: 'Cedar Hill', type: 'Apartment', beds: 0, baths: 1, sqft: 520, rent: 1240, cats: false, dogs: false, available: '2026-11-01', img: 'img/r-11.jpg', alt: 'Made bed beside a tall window', perk: 'Heat included' },
    { address: '44 Lamplighter Row', hood: 'Linden Park', type: 'Townhouse', beds: 3, baths: 1.5, sqft: 1320, rent: 2280, cats: true, dogs: true, available: '2026-12-15', img: 'img/r-12.jpg', alt: 'Row of brightly painted townhouses', perk: 'Roof terrace' },
  ];

  // Owner statement on index.html: rent collected and expenses per month.
  const STATEMENT = [
    { m: 'Nov', rent: 2150, exp: 172 }, { m: 'Dec', rent: 2150, exp: 257 },
    { m: 'Jan', rent: 2150, exp: 172 }, { m: 'Feb', rent: 2150, exp: 512 },
    { m: 'Mar', rent: 2150, exp: 172 }, { m: 'Apr', rent: 2150, exp: 172 },
    { m: 'May', rent: 2150, exp: 297 }, { m: 'Jun', rent: 2150, exp: 172 },
    { m: 'Jul', rent: 2150, exp: 382 }, { m: 'Aug', rent: 2150, exp: 172 },
    { m: 'Sep', rent: 2150, exp: 552 }, { m: 'Oct', rent: 2150, exp: 172 },
  ];

  // Income calculator on owners.html: typical 2-bed apartment rent by neighborhood.
  const CALC = {
    base: { harbor: 2050, linden: 1880, mill: 1950, north: 1720, river: 1650, cedar: 1800 },
    beds: [0.68, 0.84, 1, 1.22, 1.4],        // studio, 1, 2, 3, 4+
    typicalSqft: [480, 680, 950, 1300, 1700],
    minimums: { 6: 95, 8: 125, 6.5: 85 },     // plan rate -> minimum monthly fee
    reserve: 0.05,                             // maintenance reserve
    vacancyDays: 19,
  };

  const TODAY = new Date();
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ----------------------------------------------------------------
   * Helpers
   * ---------------------------------------------------------------- */
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const money = (n, cents = false) => '$' + Number(n).toLocaleString('en-US', { minimumFractionDigits: cents ? 2 : 0, maximumFractionDigits: cents ? 2 : 0 });
  const svg = (paths) => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths}</svg>`;
  const ICON = {
    bed: svg('<path d="M3 18V7M3 13h18v5M21 13a3 3 0 0 0-3-3h-7v3"/><circle cx="7" cy="10" r="1.6"/>'),
    bath: svg('<path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M6 12V6a2 2 0 0 1 4 0M6 19l-1 2M18 19l1 2"/>'),
    area: svg('<path d="M4 4h16v16H4z"/><path d="M4 9h3M4 14h3M9 4v3M14 4v3"/>'),
    paw: svg('<circle cx="6.5" cy="10" r="1.8"/><circle cx="10" cy="5.8" r="1.8"/><circle cx="14" cy="5.8" r="1.8"/><circle cx="17.5" cy="10" r="1.8"/><path d="M12 12c-3 0-5.5 3.6-5.5 5.6 0 2.2 2.5 2 5.5 1.2 3 .8 5.5 1 5.5-1.2 0-2-2.5-5.6-5.5-5.6z"/>'),
    x: svg('<path d="M18 6 6 18M6 6l12 12"/>'),
  };

  function toast(msg) {
    const el = $('#toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(toast.t);
    toast.t = setTimeout(() => el.classList.remove('show'), 3200);
  }

  /* ----------------------------------------------------------------
   * Navigation: close the mobile menu after a tap, shadow on scroll
   * ---------------------------------------------------------------- */
  function initNav() {
    const collapse = $('#primary-nav');
    if (!collapse) return;
    $$('a', collapse).forEach((link) => link.addEventListener('click', () => {
      if (!collapse.classList.contains('show') || !window.bootstrap) return;
      window.bootstrap.Collapse.getOrCreateInstance(collapse).hide();
    }));
  }

  function initStickyNav() {
    const nav = $('.site-nav');
    if (!nav) return;
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ----------------------------------------------------------------
   * Reveal on scroll + count-up numbers
   * ---------------------------------------------------------------- */
  function initReveal() {
    const els = $$('.reveal');
    if (!els.length) return;
    if (prefersReduced || !('IntersectionObserver' in window)) {
      els.forEach((el) => el.classList.add('in'));
      return;
    }
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.classList.add('in');
        io.unobserve(e.target);
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
    els.forEach((el) => io.observe(el));
  }

  function initCountUp() {
    const nums = $$('[data-count]');
    if (!nums.length || prefersReduced || !('IntersectionObserver' in window)) return;
    const run = (el) => {
      const target = parseFloat(el.dataset.count);
      const dec = parseInt(el.dataset.decimals || '0', 10);
      const suffix = el.dataset.suffix || '';
      const start = performance.now();
      const dur = 1300;
      const step = (now) => {
        const p = Math.min(1, (now - start) / dur);
        const v = target * (1 - Math.pow(1 - p, 3));
        el.textContent = v.toLocaleString('en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec }) + suffix;
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        run(e.target);
        io.unobserve(e.target);
      });
    }, { threshold: 0.6 });
    nums.forEach((n) => io.observe(n));
  }

  /* ----------------------------------------------------------------
   * Forms: browser validation + success state (front-end only)
   * ---------------------------------------------------------------- */
  const formHooks = {};

  function validateField(f) {
    if (f.disabled || f.closest('[hidden]')) return true;
    const ok = f.checkValidity();
    f.classList.toggle('is-invalid', !ok);
    f.setAttribute('aria-invalid', String(!ok));
    return ok;
  }

  function validateGroup(group, form) {
    const name = group.dataset.requiredGroup;
    const ok = !!form.querySelector(`input[name="${name}"]:checked`);
    group.classList.toggle('is-invalid', !ok);
    const ext = form.querySelector(`[data-error-for="${name}"]`);
    if (ext) ext.classList.toggle('show', !ok);
    return ok;
  }

  function initForms() {
    $$('form[data-validate]').forEach((form) => {
      const fields = $$('input, select, textarea', form).filter((f) => f.type !== 'radio' || f.required);
      const groups = $$('[data-required-group]', form);

      fields.forEach((f) => {
        const recheck = () => { if (f.classList.contains('is-invalid')) validateField(f); };
        f.addEventListener('input', recheck);
        f.addEventListener('change', recheck);
      });
      groups.forEach((g) => g.addEventListener('change', () => { if (g.classList.contains('is-invalid')) validateGroup(g, form); }));

      form.addEventListener('submit', (e) => {
        e.preventDefault();
        let firstBad = null;
        fields.forEach((f) => { if (!validateField(f) && !firstBad) firstBad = f; });
        groups.forEach((g) => { if (!validateGroup(g, form) && !firstBad) firstBad = g.querySelector('input'); });
        if (firstBad) { firstBad.focus(); return; }

        const hook = Object.keys(formHooks).find((k) => form.hasAttribute(k));
        if (hook) formHooks[hook](form);

        form.classList.add('is-sent');
        form.reset();
        form.dispatchEvent(new Event('keyhold:reset'));
        const success = $('.form-success', form);
        if (success) {
          success.scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'center' });
          success.focus({ preventScroll: true });
        }
      });
    });
  }

  /* ----------------------------------------------------------------
   * index.html — fee plans priced from the rent input
   * ---------------------------------------------------------------- */
  function initPlanCalc() {
    const input = $('#plan-rent');
    const plans = $$('[data-plans] .plan');
    if (!input || !plans.length) return;
    const update = () => {
      const rent = Math.max(0, parseFloat(input.value) || 0);
      plans.forEach((p) => {
        const fee = Math.max(parseFloat(p.dataset.min), rent * parseFloat(p.dataset.rate) / 100);
        const out = $('output', p);
        if (out) out.textContent = money(Math.round(fee));
      });
    };
    input.addEventListener('input', update);
    update();
  }

  /* ----------------------------------------------------------------
   * index.html — owner statement bar chart (inline SVG)
   * ---------------------------------------------------------------- */
  function initStatementChart() {
    const box = $('#statement-chart');
    if (!box) return;
    const W = 640, H = 250, padL = 44, padB = 26, padT = 10;
    const max = 2500;
    const colW = (W - padL) / STATEMENT.length;
    const barW = Math.min(30, colW * 0.56);
    const y = (v) => padT + (H - padT - padB) * (1 - v / max);
    let out = `<svg class="chart" viewBox="0 0 ${W} ${H}" role="img" aria-label="Bar chart of the last 12 months: rent of $2,150 collected every month, with net to owner between $1,598 and $1,978.">`;
    [0, 500, 1000, 1500, 2000, 2500].forEach((v) => {
      out += `<line class="grid-line" x1="${padL}" x2="${W}" y1="${y(v)}" y2="${y(v)}"/><text x="${padL - 8}" y="${y(v) + 4}" text-anchor="end">${v ? '$' + v / 1000 + 'k' : '$0'}</text>`;
    });
    STATEMENT.forEach((d, i) => {
      const x = padL + colW * i + (colW - barW) / 2;
      const net = d.rent - d.exp;
      out += `<g><title>${d.m}: net ${money(net)}, fees and repairs ${money(d.exp)}</title>`
        + `<rect class="bar-net" x="${x}" y="${y(net)}" width="${barW}" height="${y(0) - y(net)}" rx="3"/>`
        + `<rect class="bar-exp" x="${x}" y="${y(d.rent)}" width="${barW}" height="${y(net) - y(d.rent) - 2}" rx="3"/>`
        + `<text x="${x + barW / 2}" y="${H - 6}" text-anchor="middle">${d.m}</text></g>`;
    });
    box.innerHTML = out + '</svg>';
  }

  /* ----------------------------------------------------------------
   * rentals.html — filterable rentals grid from RENTALS
   * ---------------------------------------------------------------- */
  function availability(iso) {
    const d = new Date(iso + 'T00:00:00');
    if (d <= TODAY) return { label: 'Available now', cls: 'pill-ok' };
    const soon = (d - TODAY) / 864e5 < 30;
    return { label: 'Available ' + d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }), cls: soon ? 'pill-ok' : 'pill-warn' };
  }

  function rentalCard(r) {
    const a = availability(r.available);
    const beds = r.beds === 0 ? 'Studio' : `${r.beds} bed${r.beds > 1 ? 's' : ''}`;
    const pets = r.cats && r.dogs ? 'Cats &amp; dogs' : r.cats ? 'Cats only' : r.dogs ? 'Dogs only' : 'No pets';
    return `<article class="rental-card">
      <div class="rental-media">
        <img src="${r.img}" alt="${r.alt}" width="720" height="540" loading="lazy">
        <span class="pill ${a.cls}">${a.label}</span>
        <span class="rental-price">${money(r.rent)}<small>/mo</small></span>
      </div>
      <div class="rental-body">
        <p class="rental-hood">${r.hood} &middot; ${r.type}</p>
        <h3><a href="listing.html">${r.address}</a></h3>
        <ul class="rental-facts"><li>${ICON.bed} ${beds}</li><li>${ICON.bath} ${r.baths} bath${r.baths > 1 ? 's' : ''}</li><li>${ICON.area} ${r.sqft.toLocaleString('en-US')} sq ft</li></ul>
        <div class="rental-foot"><span class="pets">${ICON.paw} ${pets}</span><span>${r.perk}</span></div>
      </div>
    </article>`;
  }

  function initRentals() {
    const grid = $('#rental-grid');
    const form = $('[data-filters]');
    if (!grid || !form) return;
    const count = $('#results-count');
    const empty = $('#empty-state');
    const sort = $('#sort');
    const minR = $('#rent-min'), maxR = $('#rent-max');
    const minOut = $('#rent-min-out'), maxOut = $('#rent-max-out');

    // Pre-set filters from the URL, e.g. rentals.html?beds=2&hood=Old%20Mill&pets=dogs
    const params = new URLSearchParams(location.search);
    if (params.get('beds')) { const b = form.querySelector(`input[name="beds"][value="${params.get('beds')}"]`); if (b) b.checked = true; }
    if (params.get('pets')) form.pets.value = params.get('pets');
    params.getAll('hood').forEach((h) => { const c = form.querySelector(`input[name="hood"][value="${h}"]`); if (c) c.checked = true; });
    if (params.get('max')) maxR.value = params.get('max');

    const render = () => {
      let lo = +minR.value, hi = +maxR.value;
      if (lo > hi) { if (document.activeElement === minR) { maxR.value = lo; hi = lo; } else { minR.value = hi; lo = hi; } }
      minOut.textContent = money(lo);
      maxOut.textContent = money(hi);

      const beds = form.querySelector('input[name="beds"]:checked').value;
      const pets = form.pets.value;
      const hoods = $$('input[name="hood"]:checked', form).map((c) => c.value);

      const list = RENTALS.filter((r) => (beds === 'any' || (beds === '0' ? r.beds === 0 : r.beds >= +beds))
        && r.rent >= lo && r.rent <= hi
        && (pets === 'any' || (pets === 'cats' && r.cats) || (pets === 'dogs' && r.dogs) || (pets === 'both' && r.cats && r.dogs))
        && (!hoods.length || hoods.includes(r.hood)));

      const by = {
        soonest: (a, b) => a.available.localeCompare(b.available),
        'rent-asc': (a, b) => a.rent - b.rent,
        'rent-desc': (a, b) => b.rent - a.rent,
        size: (a, b) => b.sqft - a.sqft,
      }[sort.value];
      list.sort(by);

      grid.innerHTML = list.map(rentalCard).join('');
      grid.hidden = !list.length;
      empty.classList.toggle('show', !list.length);
      count.innerHTML = `<span>${list.length}</span> ${list.length === 1 ? 'home matches' : 'homes match'}`;
    };

    form.addEventListener('input', render);
    form.addEventListener('change', render);
    form.addEventListener('submit', (e) => e.preventDefault());
    form.addEventListener('reset', () => setTimeout(render, 0));
    sort.addEventListener('change', render);
    $$('[data-clear-filters]').forEach((b) => b.addEventListener('click', () => form.reset()));
    render();
  }

  function initFiltersToggle() {
    const box = $('#filters');
    const btn = $('.filters-toggle');
    if (!box || !btn) return;
    btn.addEventListener('click', () => {
      const open = box.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(open));
      btn.textContent = open ? 'Hide filters' : 'Show filters';
    });
  }

  /* ----------------------------------------------------------------
   * listing.html — gallery lightbox, lease terms, tours, income check
   * ---------------------------------------------------------------- */
  function initGallery() {
    const gallery = $('[data-gallery]');
    const dialog = $('#lightbox');
    if (!gallery || !dialog || typeof dialog.showModal !== 'function') return;
    const buttons = $$('button', gallery);
    const img = $('img', dialog);
    const cap = $('figcaption', dialog);
    let index = 0, opener = null;

    const show = (i) => {
      index = (i + buttons.length) % buttons.length;
      const src = $('img', buttons[index]);
      img.src = src.getAttribute('src');
      img.alt = src.alt;
      cap.textContent = `${src.alt} (${index + 1} of ${buttons.length})`;
    };
    buttons.forEach((b, i) => b.addEventListener('click', () => { opener = b; show(i); dialog.showModal(); }));
    $('.lb-close', dialog).addEventListener('click', () => dialog.close());
    $('.lb-prev', dialog).addEventListener('click', () => show(index - 1));
    $('.lb-next', dialog).addEventListener('click', () => show(index + 1));
    dialog.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') show(index - 1);
      if (e.key === 'ArrowRight') show(index + 1);
    });
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
    dialog.addEventListener('close', () => { if (opener) opener.focus(); });
  }

  function currentRent() {
    const t = $('[data-terms] input:checked');
    return t ? +t.dataset.rent : 1875;
  }

  function initLeaseTerms() {
    const terms = $('[data-terms]');
    if (!terms) return;
    const deposit = 1875;
    const select = $('#ap-term');
    const update = () => {
      const t = $('input:checked', terms);
      const rent = +t.dataset.rent;
      const rentEl = $('[data-summary-rent]'), termEl = $('[data-summary-term]'), totEl = $('[data-summary-total]');
      if (rentEl) rentEl.textContent = money(rent);
      if (termEl) termEl.textContent = `${t.value} months`;
      if (totEl) totEl.textContent = money(rent + deposit);
      if (select) select.value = t.value;
      document.dispatchEvent(new Event('keyhold:rent'));
    };
    terms.addEventListener('change', update);
    if (select) select.addEventListener('change', () => {
      const r = $(`input[value="${select.value}"]`, terms);
      if (r) { r.checked = true; update(); }
    });
  }

  function initTourSlots() {
    const wrap = $('[data-slots]');
    const status = $('#slot-status');
    if (!wrap || !status) return;
    const slots = $$('.slot', wrap);
    slots.forEach((s) => s.addEventListener('click', () => {
      const on = s.getAttribute('aria-pressed') !== 'true';
      slots.forEach((o) => o.setAttribute('aria-pressed', 'false'));
      s.setAttribute('aria-pressed', String(on));
      const [day, time] = [s.firstChild.textContent.trim(), $('small', s).textContent];
      status.textContent = on ? `Held for you: ${day} at ${time}. We'll text to confirm the tour.` : 'Pick a time and we’ll hold it for you while you apply or call.';
    }));
  }

  function initIncomeRatio() {
    const input = $('#ap-income');
    const msg = $('#ratio-msg');
    const bar = $('.ratio-meter span');
    if (!input || !msg || !bar) return;
    const update = () => {
      const rent = currentRent();
      const need = rent * 3;
      const income = parseFloat(input.value) || 0;
      const ratio = income / rent;
      bar.style.width = Math.min(100, (income / need) * 100) + '%';
      msg.className = 'ratio-msg';
      if (!income) {
        msg.textContent = `We look for income of about 3× the rent (${money(need)} a month).`;
        bar.style.background = '';
      } else if (ratio >= 3) {
        msg.textContent = `${ratio.toFixed(1)}× the rent: meets our income guideline.`;
        msg.classList.add('good');
        bar.style.background = 'var(--ok)';
      } else {
        msg.textContent = `${ratio.toFixed(1)}× the rent: below 3×. You can still apply with a guarantor or a larger deposit.`;
        msg.classList.add('low');
        bar.style.background = 'var(--brass)';
      }
    };
    input.addEventListener('input', update);
    document.addEventListener('keyhold:rent', update);
    input.form.addEventListener('keyhold:reset', update);
  }

  /* ----------------------------------------------------------------
   * owners.html — rental income calculator
   * ---------------------------------------------------------------- */
  function initIncomeCalc() {
    const form = $('[data-calc]');
    if (!form) return;
    const el = (id) => $('#' + id);
    const sqft = el('c-sqft');
    const bars = $$('.breakdown-bar span', form);
    const round5 = (n) => Math.round(n / 5) * 5;

    const update = () => {
      const beds = +form.querySelector('input[name="c-beds"]:checked').value;
      const cond = +form.querySelector('input[name="c-cond"]:checked').value;
      const size = +sqft.value;
      const typical = CALC.typicalSqft[beds];
      const sizeAdj = 1 + Math.max(-0.15, Math.min(0.2, ((size - typical) / typical) * 0.35));
      const rent = round5(CALC.base[el('c-hood').value] * CALC.beds[beds] * sizeAdj * +el('c-type').value * cond);
      const rate = +el('c-plan').value;
      const fee = Math.max(CALC.minimums[rate], rent * rate / 100);
      const reserve = rent * CALC.reserve;
      const vacancy = rent * CALC.vacancyDays / 365;
      const net = rent - fee - reserve - vacancy;

      el('c-sqft-out').textContent = `${size.toLocaleString('en-US')} sq ft`;
      el('c-rent').textContent = money(rent);
      el('c-range').textContent = `Likely range ${money(round5(rent * 0.95))} – ${money(round5(rent * 1.05))}`;
      el('c-fee').textContent = '−' + money(Math.round(fee));
      el('c-res').textContent = '−' + money(Math.round(reserve));
      el('c-vac').textContent = '−' + money(Math.round(vacancy));
      el('c-net').textContent = money(Math.round(net));
      el('c-year').textContent = money(Math.round(net * 12));
      [net, fee, reserve, vacancy].forEach((v, i) => { if (bars[i]) bars[i].style.width = (v / rent) * 100 + '%'; });
    };
    form.addEventListener('input', update);
    form.addEventListener('change', update);
    form.addEventListener('submit', (e) => e.preventDefault());
    update();
  }

  /* ----------------------------------------------------------------
   * portal.html — greeting, section nav, pay rent, history, notices
   * ---------------------------------------------------------------- */
  function initGreeting() {
    const h = $('.portal-user h1');
    if (!h) return;
    const hr = new Date().getHours();
    const part = hr < 12 ? 'morning' : hr < 18 ? 'afternoon' : 'evening';
    h.textContent = h.textContent.replace(/Good \w+/, `Good ${part}`);
  }

  function initPortalNav() {
    const links = $$('.portal-nav a[href^="#"]');
    if (!links.length || !('IntersectionObserver' in window)) return;
    const map = new Map();
    links.forEach((l) => { const s = $(l.getAttribute('href')); if (s) map.set(s, l); });
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        links.forEach((l) => l.classList.remove('active'));
        const link = map.get(e.target);
        link.classList.add('active');
        const list = link.closest('ul');
        if (list && list.scrollWidth > list.clientWidth) list.scrollLeft = link.parentElement.offsetLeft - 12;
      });
    }, { rootMargin: '-35% 0px -60% 0px' });
    map.forEach((_, s) => io.observe(s));
  }

  let balance = 1871.20;
  function payAmount(form) {
    const pick = form.querySelector('input[name="amt"]:checked').value;
    return pick === 'other' ? (parseFloat($('#amt-other-val').value) || 0) : (pick === 'full' ? balance : +pick);
  }

  function initPayRent() {
    const form = $('form[data-pay]');
    if (!form) return;
    const otherWrap = $('[data-other-wrap]', form);
    const otherInput = $('#amt-other-val');
    const full = $('#amt-full');
    full.value = 'full';

    // Default the payment date to today; allow up to the end of the grace period.
    const date = $('#pay-date');
    if (date) {
      const iso = (d) => new Date(d.getTime() - d.getTimezoneOffset() * 6e4).toISOString().slice(0, 10);
      date.min = iso(TODAY);
      date.value = date.defaultValue = iso(TODAY);
      date.max = iso(new Date(TODAY.getTime() + 30 * 864e5));
    }

    const summary = () => {
      const amt = payAmount(form);
      const pct = +form.querySelector('input[name="method"]:checked').value;
      const fee = Math.round(amt * pct) / 100;
      $('[data-sum-amt]').textContent = money(amt, true);
      $('[data-sum-fee]').textContent = money(fee, true);
      $('[data-sum-total]').textContent = money(amt + fee, true);
      const other = form.querySelector('#amt-other').checked;
      otherWrap.hidden = !other;
      otherInput.required = other;
    };
    form.addEventListener('change', summary);
    form.addEventListener('input', summary);
    form.addEventListener('keyhold:reset', summary);

    formHooks['data-pay'] = () => {
      const amt = Math.min(payAmount(form), balance);
      const method = form.querySelector('input[name="method"]:checked + label span').firstChild.textContent.trim();
      balance = Math.round((balance - amt) * 100) / 100;
      const conf = 'KH-' + (58210 + Math.floor(Math.random() * 700));
      $('[data-pay-confirm]').textContent = `${money(amt, true)} from ${method}. Confirmation ${conf}; a receipt is on its way to your email.`;

      const card = $('[data-rent-card]');
      $('[data-balance]', card).textContent = money(balance, true);
      $('[data-due-pill]', card).textContent = balance ? 'Partly paid' : 'Paid in full';
      $('[data-due-meta]', card).textContent = balance ? `Remaining ${money(balance, true)} due November 1` : 'Nothing due until December 1. Thank you.';
      card.classList.toggle('is-paid', !balance);
      $('label[for="amt-full"] small').textContent = money(balance, true);
      otherInput.max = balance;

      const tbody = $('[data-history]');
      if (tbody) {
        const tr = document.createElement('tr');
        tr.className = 'is-new';
        tr.innerHTML = `<td>Today</td><td>November rent payment</td><td>${method}</td><td><span class="pill pill-info">Processing</span></td><td class="num">${money(amt, true)}</td>`;
        tbody.prepend(tr);
      }
      if (!balance) {
        const btn = $('button[type="submit"]', form);
        btn.disabled = true;
        btn.lastChild.textContent = ' Nothing due';
      }
    };
    summary();
  }

  function initHistoryToggle() {
    const btn = $('[data-show-all]');
    const table = $('#history-table');
    if (!btn || !table) return;
    btn.addEventListener('click', () => {
      const all = table.classList.toggle('show-all');
      btn.setAttribute('aria-expanded', String(all));
      btn.textContent = all ? 'Show recent' : 'Show all 8';
    });
  }

  function initNotices() {
    const badge = $('[data-unread]');
    $$('.mark-read').forEach((b) => b.addEventListener('click', () => {
      const n = b.closest('.notice');
      n.classList.add('read');
      b.remove();
      const left = $$('.notice:not(.read)').length;
      if (badge) { badge.textContent = left; badge.hidden = !left; }
      toast('Notice marked as read');
    }));
  }

  function initDemoDownloads() {
    $$('[data-demo-download]').forEach((b) => b.addEventListener('click', () => {
      toast('Demo portal: connect your property software to serve real documents.');
    }));
  }

  /* ----------------------------------------------------------------
   * maintenance.html — urgency notice, counter, photo previews
   * ---------------------------------------------------------------- */
  function initMaintenance() {
    const form = $('form[data-maint]');
    if (!form) return;
    const box = $('#emergency-box');
    const desc = $('#mt-desc');
    const counter = $('#mt-count');
    const fileInput = $('#mt-photos');
    const zone = $('[data-dropzone]');
    const list = $('[data-previews]');
    let files = [];

    const updateUrgency = () => box && box.classList.toggle('show', $('#u-em').checked);
    form.addEventListener('change', (e) => { if (e.target.name === 'urgency') updateUrgency(); });

    const updateCount = () => { counter.textContent = `${desc.value.length} / ${desc.maxLength}`; };
    desc.addEventListener('input', updateCount);

    const syncInput = () => {
      if (typeof DataTransfer === 'undefined') return;
      const dt = new DataTransfer();
      files.forEach((f) => dt.items.add(f));
      fileInput.files = dt.files;
    };
    const renderPreviews = () => {
      $$('img', list).forEach((i) => URL.revokeObjectURL(i.src));
      list.innerHTML = '';
      files.forEach((f, i) => {
        const li = document.createElement('li');
        const img = document.createElement('img');
        img.src = URL.createObjectURL(f);
        img.alt = `Photo ${i + 1}: ${f.name}`;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.setAttribute('aria-label', `Remove photo ${i + 1}`);
        btn.innerHTML = ICON.x;
        btn.addEventListener('click', () => { files.splice(i, 1); syncInput(); renderPreviews(); });
        li.append(img, btn);
        list.append(li);
      });
    };
    const addFiles = (incoming) => {
      const imgs = Array.from(incoming).filter((f) => f.type.startsWith('image/') && f.size <= 10 * 1024 * 1024);
      files = files.concat(imgs).slice(0, 5);
      if (incoming.length > imgs.length || files.length === 5) toast('Up to 5 images, 10 MB each.');
      syncInput();
      renderPreviews();
    };
    fileInput.addEventListener('change', () => addFiles(fileInput.files));
    ['dragenter', 'dragover'].forEach((t) => zone.addEventListener(t, (e) => { e.preventDefault(); zone.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach((t) => zone.addEventListener(t, (e) => { e.preventDefault(); zone.classList.remove('drag'); }));
    zone.addEventListener('drop', (e) => addFiles(e.dataTransfer.files));

    formHooks['data-maint'] = () => {
      const cat = form.querySelector('input[name="category"]:checked').value;
      const urg = form.querySelector('input[name="urgency"]:checked').value;
      const windows = $$('input[name="entry"]:checked', form).length;
      $('[data-maint-summary]').textContent = `${cat}, ${urg}. ${windows ? windows + ' entry window' + (windows > 1 ? 's' : '') : 'No entry windows picked, so we’ll call you'}, ${files.length} photo${files.length === 1 ? '' : 's'}. Owen will confirm a visit time by text, and you can follow progress in your tenant portal.`;
      files = [];
    };
    form.addEventListener('keyhold:reset', () => { renderPreviews(); updateCount(); updateUrgency(); });
    updateCount();
  }

  /* ----------------------------------------------------------------
   * contact.html — preselect the topic from ?topic=
   * ---------------------------------------------------------------- */
  function initContactTopic() {
    const sel = $('#ct-topic');
    if (!sel) return;
    const t = new URLSearchParams(location.search).get('topic');
    if (t && sel.querySelector(`option[value="${t}"]`)) sel.value = t;
  }

  /* ----------------------------------------------------------------
   * Boot
   * ---------------------------------------------------------------- */
  const init = () => {
    initNav();
    initStickyNav();
    initReveal();
    initCountUp();
    initPlanCalc();
    initStatementChart();
    initRentals();
    initFiltersToggle();
    initGallery();
    initLeaseTerms();
    initTourSlots();
    initIncomeRatio();
    initIncomeCalc();
    initGreeting();
    initPortalNav();
    initPayRent();
    initHistoryToggle();
    initNotices();
    initDemoDownloads();
    initMaintenance();
    initContactTopic();
    initForms();
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
