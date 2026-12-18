(() => {
  'use strict';
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const on = (el, ev, fn) => el && el.addEventListener(ev, fn);

  // Header compact state
  const header = $('#siteHeader');
  if (header) {
    const onScroll = () => header.classList.toggle('is-compact', window.scrollY > 12);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Mobile menu
  const mobileMenu = $('#mobileMenu');
  const openMobile = $('#mobileMenuOpen');
  const closeMobile = $('#mobileMenuClose');
  const setMobile = (open) => {
    if (!mobileMenu) return;
    mobileMenu.hidden = !open;
    if (openMobile) openMobile.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
    if (open && closeMobile) closeMobile.focus();
  };
  on(openMobile, 'click', () => setMobile(true));
  on(closeMobile, 'click', () => setMobile(false));
  $$('#mobileMenu a').forEach(a => on(a, 'click', () => setMobile(false)));

  // Collapsible documentation navigation on small screens
  $$('.sidebar-docs').forEach(sidebar => {
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'sidebar-toggle';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.innerHTML = '<span>Browse documentation</span><span class="sidebar-toggle-plus" aria-hidden="true">+</span>';
    sidebar.classList.add('is-collapsible', 'is-collapsed');
    sidebar.prepend(toggle);
    on(toggle, 'click', () => {
      const open = sidebar.classList.toggle('is-open');
      sidebar.classList.toggle('is-collapsed', !open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.querySelector('span').textContent = open ? 'Hide documentation menu' : 'Browse documentation';
    });
  });

  // Mega menus
  const toggles = $$('.nav-toggle');
  const closeMegas = (except = null) => {
    toggles.forEach(btn => {
      if (btn === except) return;
      btn.setAttribute('aria-expanded', 'false');
      const panel = document.getElementById(btn.getAttribute('aria-controls'));
      if (panel) panel.hidden = true;
    });
  };
  toggles.forEach(btn => {
    on(btn, 'click', (e) => {
      e.stopPropagation();
      const panel = document.getElementById(btn.getAttribute('aria-controls'));
      if (!panel) return;
      const willOpen = panel.hidden;
      closeMegas(btn);
      panel.hidden = !willOpen;
      btn.setAttribute('aria-expanded', String(willOpen));
    });
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.has-mega')) closeMegas();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMegas();
      if (mobileMenu && !mobileMenu.hidden) setMobile(false);
      closeSearch();
    }
  });

  // Search overlay
  const overlay = $('#searchOverlay');
  const searchInput = $('#siteSearchInput');
  const searchResults = $('#searchResults');
  const openSearchBtn = $('#searchOpen');
  const closeSearchBtn = $('#searchClose');
  let searchTimer = null;
  let lastQuery = '';

  function openSearch() {
    if (!overlay) return;
    overlay.hidden = false;
    document.body.style.overflow = 'hidden';
    if (searchInput) { searchInput.focus(); searchInput.select(); }
  }
  function closeSearch() {
    if (!overlay || overlay.hidden) return;
    overlay.hidden = true;
    document.body.style.overflow = '';
    if (openSearchBtn) openSearchBtn.focus();
  }
  on(openSearchBtn, 'click', openSearch);
  on(closeSearchBtn, 'click', closeSearch);
  on(overlay, 'click', (e) => { if (e.target === overlay) closeSearch(); });
  document.addEventListener('keydown', (e) => {
    if ((e.key === '/' || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k')) && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)) {
      e.preventDefault();
      openSearch();
    }
  });

  const escapeHtml = (s) => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  let searchIndexPromise = null;
  function loadSearchIndex() {
    if (!searchIndexPromise) {
      searchIndexPromise = fetch('/assets/search-index.json').then(res => {
        if (!res.ok) throw new Error('Search index request failed');
        return res.json();
      });
    }
    return searchIndexPromise;
  }
  function querySearch(index, q, type = '') {
    const query = String(q || '').trim().toLowerCase();
    if (query.length < 2) return [];
    const tokens = query.replace(/[^\p{L}\p{N}\s]+/gu, ' ').split(/\s+/).filter(Boolean);
    const wantedType = String(type || '').toLowerCase();
    const results = [];
    (index || []).forEach(r => {
      if (wantedType && String(r.type || '').toLowerCase() !== wantedType) return;
      const title = String(r.title || '').toLowerCase();
      const summary = String(r.summary || '').toLowerCase();
      const content = String(r.content || '').toLowerCase();
      let score = 0;
      if (title === query) score += 40;
      if (title.includes(query)) score += 18;
      if (summary.includes(query)) score += 8;
      if (content.includes(query)) score += 4;
      tokens.forEach(t => {
        if (title.includes(t)) score += 6;
        if (summary.includes(t)) score += 3;
        if (content.includes(t)) score += 1;
      });
      if (score > 0) results.push({ ...r, score });
    });
    results.sort((a, b) => b.score - a.score || String(a.title).localeCompare(String(b.title)));
    return results.slice(0, 40);
  }
  async function runSearch(q) {
    if (!searchResults) return;
    q = q.trim();
    if (q.length < 2) {
      searchResults.innerHTML = '<p class="search-hint">Popular: <a href="/d-key-7">D Key 7</a>, <a href="/docs/passphrase">passphrase</a>, <a href="/security/status">firmware status</a>, <a href="/start">setup checklist</a>.</p>';
      return;
    }
    if (lastQuery !== q) return;
    searchResults.innerHTML = '<p class="search-empty">Searching…</p>';
    try {
      const index = await loadSearchIndex();
      if (lastQuery !== q) return;
      const results = querySearch(index, q);
      if (!results.length) {
        searchResults.innerHTML = '<p class="search-empty">No matches for “' + escapeHtml(q) + '”. Try “D Key 7”, “passphrase” or “firmware”.</p>';
        return;
      }
      searchResults.innerHTML = results.map(r =>
        '<a class="search-result" href="' + escapeHtml(r.url) + '"><span class="badge badge-red">' + escapeHtml(r.type) + '</span><strong>' + escapeHtml(r.title) + '</strong><span>' + escapeHtml(r.summary) + '</span></a>'
      ).join('');
    } catch (err) {
      searchResults.innerHTML = '<p class="search-empty">Search is unavailable. Use the <a href="/search?q=' + encodeURIComponent(q) + '">search page</a>.</p>';
    }
  }
  on(searchInput, 'input', () => {
    const q = searchInput.value;
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => { lastQuery = q; runSearch(q); }, 180);
  });
  on($('.search-form'), 'submit', (e) => {
    e.preventDefault();
    if (searchInput && searchInput.value.trim().length >= 2) {
      window.location.href = '/search?q=' + encodeURIComponent(searchInput.value.trim());
    }
  });

  // Search results page (works on static hosting too)
  const searchPageResults = $('[data-search-page-results]');
  if (searchPageResults) {
    const params = new URLSearchParams(window.location.search);
    const q = (params.get('q') || '').trim();
    const type = (params.get('type') || '').trim();
    const pageInput = $('#searchPageInput');
    const pageType = $('#searchPageType');
    if (pageInput && q) pageInput.value = q;
    if (pageType && type) {
      const option = Array.from(pageType.options).find(o => o.value.toLowerCase() === type.toLowerCase());
      if (option) option.selected = true;
    }
    if (q.length >= 2) {
      loadSearchIndex().then(index => {
        const results = querySearch(index, q, type);
        if (!results.length) {
          searchPageResults.innerHTML = '<div class="empty-state"><h2>No results for “' + escapeHtml(q) + '”</h2><p>Try a shorter word, check the spelling or search all types. You can also browse the <a href="/docs">Docs</a>, <a href="/learn">Learn</a> or <a href="/support">Support</a>.</p><a class="btn btn-outline" href="/search">Clear search</a></div>';
          return;
        }
        const noun = results.length === 1 ? 'result' : 'results';
        searchPageResults.innerHTML = '<p class="muted">' + results.length + ' ' + noun + ' for “' + escapeHtml(q) + '”' + (type ? ' in ' + escapeHtml(type) : '') + '.</p>' + results.map(r =>
          '<article class="search-page-result"><span class="badge badge-red">' + escapeHtml(r.type) + '</span><h2><a href="' + escapeHtml(r.url) + '">' + escapeHtml(r.title) + '</a></h2><p>' + escapeHtml(r.summary) + '</p></article>'
        ).join('');
      }).catch(() => {
        if (!searchPageResults.querySelector('.search-page-result')) {
          searchPageResults.innerHTML = '<div class="empty-state"><h2>Search is unavailable</h2><p>Reload the page or use the <a href="/docs">Docs</a>, <a href="/learn">Learn</a> or <a href="/support">Support</a>.</p></div>';
        }
      });
    }
  }

  // Cookie banner
  const cookieBanner = $('#cookieBanner');
  const cookiePanel = $('#cookieCustomize');
  const consentKey = 'direkey_cookie_consent';
  const gpc = navigator.globalPrivacyControl === true;
  let consent = null;
  try { consent = JSON.parse(localStorage.getItem(consentKey) || 'null'); } catch (e) { consent = null; }
  const defaultConsent = { essential: true, analytics: false, advertising: false };
  const currentConsent = consent && typeof consent === 'object' ? consent : defaultConsent;
  function saveConsent(value) {
    try { localStorage.setItem(consentKey, JSON.stringify(value)); } catch (e) {}
    if (cookieBanner) cookieBanner.hidden = true;
  }
  function syncToggles() {
    $$('[data-cookie-toggle]').forEach(box => {
      const key = box.dataset.cookieToggle;
      box.checked = key === 'advertising' && gpc ? false : !!currentConsent[key];
    });
  }
  if (cookieBanner && !consent) cookieBanner.hidden = false;
  syncToggles();
  $$('[data-cookie]').forEach(btn => on(btn, 'click', () => {
    const action = btn.dataset.cookie;
    if (action === 'customize') {
      if (cookiePanel) {
        cookiePanel.hidden = !cookiePanel.hidden;
        btn.setAttribute('aria-expanded', String(!cookiePanel.hidden));
      }
      return;
    }
    if (action === 'reject') saveConsent({ essential: true, analytics: false, advertising: false });
    else if (action === 'accept') saveConsent({ essential: true, analytics: true, advertising: gpc ? false : true });
    else if (action === 'save') {
      const analytics = $('[data-cookie-toggle="analytics"]');
      const advertising = $('[data-cookie-toggle="advertising"]');
      saveConsent({ essential: true, analytics: !!(analytics && analytics.checked), advertising: gpc ? false : !!(advertising && advertising.checked) });
    }
  }));
  $$('[data-cookie-open]').forEach(link => on(link, 'click', (event) => {
    event.preventDefault();
    if (cookieBanner) {
      cookieBanner.hidden = false;
      if (cookiePanel) cookiePanel.hidden = true;
      const btn = $('[data-cookie="customize"]');
      if (btn) btn.setAttribute('aria-expanded', 'false');
      syncToggles();
    }
  }));

  // Accordions
  $$('.accordion-trigger').forEach(btn => {
    on(btn, 'click', () => {
      const panel = document.getElementById(btn.getAttribute('aria-controls'));
      if (!panel) return;
      const open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      panel.hidden = open;
    });
  });
  if (location.hash) {
    const target = document.getElementById(location.hash.slice(1));
    if (target && target.classList.contains('accordion-item')) {
      const btn = $('.accordion-trigger', target);
      if (btn) btn.click();
    }
  }

  // FAQ search and category filter
  const faqSearch = $('#faqSearch');
  const faqCats = $$('.faq-cat');
  const faqGroups = $$('.faq-group');
  let activeCat = 'all';
  function filterFaq() {
    const q = (faqSearch ? faqSearch.value : '').trim().toLowerCase();
    faqGroups.forEach(group => {
      const cat = group.dataset.category || '';
      let visible = 0;
      $$('.faq-item', group).forEach(item => {
        const text = item.textContent.toLowerCase();
        const catOk = activeCat === 'all' || activeCat === cat;
        const qOk = !q || text.includes(q);
        const show = catOk && qOk;
        item.classList.toggle('is-hidden', !show);
        if (show) visible++;
      });
      group.hidden = visible === 0;
    });
  }
  on(faqSearch, 'input', filterFaq);
  faqCats.forEach(btn => on(btn, 'click', () => {
    activeCat = btn.dataset.cat || 'all';
    faqCats.forEach(b => b.classList.toggle('is-active', b === btn));
    filterFaq();
  }));

  // Checklist progress
  $$('[data-checklist]').forEach(list => {
    const key = 'direkey_checklist_' + list.dataset.checklist;
    const boxes = $$('input[type="checkbox"]', list);
    const bar = $('[data-progress-bar]', list.closest('[data-checklist-wrap]') || document);
    const label = $('[data-progress-label]', list.closest('[data-checklist-wrap]') || document);
    let saved = {};
    try { saved = JSON.parse(localStorage.getItem(key) || '{}'); } catch (e) {}
    const update = () => {
      const done = boxes.filter(b => b.checked).length;
      const pct = boxes.length ? Math.round(done / boxes.length * 100) : 0;
      if (bar) bar.style.width = pct + '%';
      if (label) label.textContent = done + ' of ' + boxes.length + ' steps complete';
      const state = {};
      boxes.forEach(b => { state[b.value] = b.checked; });
      try { localStorage.setItem(key, JSON.stringify(state)); } catch (e) {}
    };
    boxes.forEach(b => {
      if (saved[b.value]) b.checked = true;
      on(b, 'change', update);
    });
    update();
  });

  // Contact form: sends a message to the shop Worker contact endpoint.
  const contactForm = $('#contactForm');
  if (contactForm) {
    const contactStatus = $('#contactStatus');
    const contactBtn = contactForm.querySelector('button[type="submit"]');
    const showContactStatus = (text) => {
      if (!contactStatus) return;
      contactStatus.textContent = text;
      contactStatus.hidden = false;
    };
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(contactForm);
      const payload = {
        name: String(fd.get('name') || '').trim(),
        email: String(fd.get('email') || '').trim(),
        topic: String(fd.get('topic') || 'support'),
        message: String(fd.get('message') || '').trim(),
        website: String(fd.get('website') || '')
      };
      if (payload.name.length < 2 || !payload.email || payload.message.length < 10) {
        showContactStatus('Enter your name, a valid email address and a message of at least 10 characters.');
        return;
      }
      showContactStatus('Sending your message…');
      if (contactBtn) contactBtn.disabled = true;
      try {
        const res = await fetch('https://shop.direkey.world/api/contact', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error((data && data.message) || 'Your message could not be sent.');
        contactForm.reset();
        showContactStatus('Message sent' + (data && data.message_ref ? ' (reference ' + data.message_ref + ')' : '') + '. We reply within 1 business day. For privacy requests, we answer within 30 days.');
      } catch (err) {
        showContactStatus('Message not sent: ' + ((err && err.message) || 'connection problem') + ' You can also email support@direkey.world.');
      } finally {
        if (contactBtn) contactBtn.disabled = false;
      }
    });
  }

  // Copy buttons
  $$('[data-copy]').forEach(btn => on(btn, 'click', async () => {
    const text = btn.dataset.copy || '';
    try {
      await navigator.clipboard.writeText(text);
      const old = btn.textContent;
      btn.textContent = 'Copied';
      setTimeout(() => { btn.textContent = old; }, 1600);
    } catch (e) {
      btn.textContent = 'Select and copy';
    }
  }));

  // Feedback
  $$('[data-feedback]').forEach(box => {
    $$('button', box).forEach(btn => on(btn, 'click', () => {
      const note = $('.feedback-note', box);
      if (note) note.hidden = false;
      $$('button', box).forEach(b => { b.disabled = true; b.style.opacity = '.55'; });
    }));
  });

  // Print buttons
  $$('[data-print]').forEach(btn => on(btn, 'click', () => window.print()));

  // Smooth anchor offset for sticky header
  $$('a[href^="#"]').forEach(a => on(a, 'click', (e) => {
    const id = a.getAttribute('href');
    if (!id || id === '#') return;
    const el = document.querySelector(id);
    if (!el) return;
    e.preventDefault();
    const y = el.getBoundingClientRect().top + window.scrollY - 100;
    window.scrollTo({ top: y, behavior: 'smooth' });
    history.pushState(null, '', id);
  }));
})();
