<?php
$site = site_config();
$path = current_path();
?>
<a class="advisory-bar audit-bar" href="/security/audit-report">
  <svg class="advisory-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2 20 5v6c0 5-3.4 9.4-8 11-4.6-1.6-8-6-8-11V5l8-3Z"></path><path d="m8.5 11.5 2.2 2.2 4.8-5"></path></svg>
  <strong>Independent Security Audit</strong>
  <span class="advisory-detail">Independent source and binary review of D Key 7 and D Key 5 firmware 1.0.0 — report CHL-2026-1218-DK.</span>
  <span class="advisory-link">Read the audit report <?= icon('arrow') ?></span>
</a>
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a class="brand" href="/" aria-label="Dire Key home">
      <span class="brand-mark" aria-hidden="true">D</span>
      <span class="brand-word">DIRE<span>KEY</span></span>
    </a>
    <nav class="desktop-nav" aria-label="Primary navigation">
      <ul class="nav-list">
        <li class="has-mega">
          <button type="button" class="nav-link nav-toggle" aria-expanded="false" aria-controls="megaProducts">Products <?= icon('chevron') ?></button>
          <div class="mega-menu" id="megaProducts" hidden>
            <div class="mega-grid">
              <div class="mega-feature">
                <p class="eyebrow">Choose your signer</p>
                <h3>Two sizes. One security foundation.</h3>
                <p>D Key 7 adds a large screen, full keyboard and QR camera. D Key 5 is pocketable with an OLED and numeric keypad.</p>
                <a class="text-link" href="/compare/d-key-7-vs-d-key-5">Compare D Key 7 vs D Key 5 <?= icon('arrow') ?></a>
              </div>
              <div>
                <p class="mega-label">Devices</p>
                <a class="mega-link" href="/d-key-7"><strong>D Key 7</strong><span>Flagship · QR, keyboard, dual MicroSD</span></a>
                <a class="mega-link" href="/d-key-5"><strong>D Key 5</strong><span>Compact · OLED, keypad, NFC</span></a>
                <a class="mega-link" href="/compare"><strong>Compare models</strong><span>Dated, source-linked comparisons</span></a>
              </div>
              <div>
                <p class="mega-label">D-series</p>
                <a class="mega-link" href="/accessories/d-plate"><strong>D Plate</strong><span>Metal seed backup</span></a>
                <a class="mega-link" href="/accessories/d-power"><strong>D Power</strong><span>9V battery to USB power</span></a>
                <a class="mega-link" href="/accessories/d-card"><strong>D Card</strong><span>MicroSD card</span></a>
                <a class="mega-link" href="/accessories/d-display"><strong>D Display</strong><span>Desk display</span></a>
                <a class="mega-link" href="/accessories/d-tag"><strong>D Tag</strong><span>NFC signing card</span></a>
                <a class="mega-link" href="/accessories"><strong>All D-series</strong><span>Five D-series products</span></a>
              </div>
            </div>
          </div>
        </li>
        <li class="has-mega">
          <button type="button" class="nav-link nav-toggle" aria-expanded="false" aria-controls="megaSecurity">Security <?= icon('chevron') ?></button>
          <div class="mega-menu mega-menu-small" id="megaSecurity" hidden>
            <div class="mega-grid mega-grid-2">
              <div>
                <p class="mega-label">Verify</p>
                <a class="mega-link" href="/downloads"><strong>Downloads</strong><span>Signed firmware 1.0.0, hashes and signatures</span></a>
                <a class="mega-link" href="/security/status"><strong>Current status</strong><span>Firmware status and advisories</span></a>
                <a class="mega-link" href="/security/verification"><strong>Verify firmware</strong><span>SHA-256, Ed25519 key and version checks</span></a>
                <a class="mega-link" href="/downloads/source"><strong>Public source code</strong><span>MIT source, reproducible builds and test vectors</span></a>
              </div>
              <div>
                <p class="mega-label">Evidence</p>
                <a class="mega-link" href="/security/audit-report"><strong>Independent audit</strong><span>CipherHarbor Security Labs report</span></a>
                <a class="mega-link" href="/security"><strong>Security overview</strong><span>Controls, evidence and limits</span></a>
                <a class="mega-link" href="/security/disclosures"><strong>Disclosures</strong><span>Dated findings and fixes</span></a>
                <a class="mega-link" href="/security/how-to-evaluate"><strong>Evaluate a signer</strong><span>Vendor-neutral checklist</span></a>
                <a class="mega-link" href="/security/report"><strong>Report an issue</strong><span>Private, coordinated disclosure</span></a>
              </div>
            </div>
          </div>
        </li>
        <li class="has-mega">
          <button type="button" class="nav-link nav-toggle" aria-expanded="false" aria-controls="megaLearn">Learn <?= icon('chevron') ?></button>
          <div class="mega-menu mega-menu-small" id="megaLearn" hidden>
            <div class="mega-grid mega-grid-2">
              <div>
                <p class="mega-label">Learn</p>
                <a class="mega-link" href="/learn"><strong>Learn</strong><span>Hardware wallet and seed education</span></a>
                <a class="mega-link" href="/guides"><strong>Guides</strong><span>Step-by-step setup and signing</span></a>
                <a class="mega-link" href="/docs"><strong>Docs</strong><span>The complete product manual</span></a>
              </div>
              <div>
                <p class="mega-label">Start</p>
                <a class="mega-link" href="/start"><strong>Start here</strong><span>From unopened box to tested device</span></a>
                <a class="mega-link" href="/faq"><strong>FAQ</strong><span>Short answers with deeper links</span></a>
                <a class="mega-link" href="/support"><strong>Support</strong><span>Fix common problems safely</span></a>
              </div>
            </div>
          </div>
        </li>
        <li><a class="nav-link<?= is_active('/support') ? ' is-active' : '' ?>" href="/support">Support</a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <button type="button" class="icon-button" id="searchOpen" aria-label="Search Dire Key" aria-haspopup="dialog">
        <?= icon('search') ?>
      </button>
      <button type="button" class="icon-button mobile-menu-button" id="mobileMenuOpen" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu">
        <?= icon('menu') ?>
      </button>
    </div>
  </div>
</header>
<div class="mobile-menu" id="mobileMenu" hidden>
  <div class="mobile-menu-head">
    <a class="brand" href="/"><span class="brand-mark" aria-hidden="true">D</span><span class="brand-word">DIRE<span>KEY</span></span></a>
    <button type="button" class="icon-button" id="mobileMenuClose" aria-label="Close menu"><?= icon('close') ?></button>
  </div>
  <nav aria-label="Mobile navigation">
    <p class="mobile-group-label">Devices</p>
    <a href="/d-key-7">D Key 7</a>
    <a href="/d-key-5">D Key 5</a>
    <a href="/compare">Compare models</a>
    <a href="/accessories">D-series accessories</a>
    <p class="mobile-group-label">Trust</p>
    <a href="/downloads">Downloads</a>
    <a href="/downloads/source">Public source code</a>
    <a href="/security">Security</a>
    <a href="/security/status">Security status</a>
    <a href="/security/audit-report">Independent audit</a>
    <p class="mobile-group-label">Learn and help</p>
    <a href="/start">Start here</a>
    <a href="/docs">Docs</a>
    <a href="/learn">Learn</a>
    <a href="/guides">Guides</a>
    <a href="/faq">FAQ</a>
    <a href="/support">Support</a>
    <p class="mobile-group-label">Company</p>
    <a href="/about">About</a>
    <a href="/careers">Careers</a>
    <a href="/media-kit">Media kit</a>
    <a href="/opresearch">Open research</a>
    <a href="/contact">Contact</a>
    <a href="/official-links">Official links</a>
    <a href="/legal">Legal and policies</a>
    <div class="mobile-menu-cta">
      <a class="btn btn-red btn-block" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a>
      <a class="btn btn-outline btn-block" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a>
    </div>
  </nav>
</div>
<div class="search-overlay" id="searchOverlay" role="dialog" aria-modal="true" aria-labelledby="searchTitle" hidden>
  <div class="search-panel">
    <div class="search-head">
      <h2 id="searchTitle">Search Dire Key</h2>
      <button type="button" class="icon-button" id="searchClose" aria-label="Close search"><?= icon('close') ?></button>
    </div>
    <form class="search-form" action="/search" method="get" role="search">
      <label class="sr-only" for="siteSearchInput">Search products, docs, guides, support and FAQ</label>
      <input id="siteSearchInput" name="q" type="search" placeholder="Search products, docs, guides, support and FAQ" autocomplete="off" maxlength="100">
      <button class="btn btn-red" type="submit">Search</button>
    </form>
    <div class="search-results" id="searchResults" aria-live="polite">
      <p class="search-hint">Popular: <a href="/d-key-7">D Key 7</a>, <a href="/docs/passphrase">passphrase</a>, <a href="/security/status">firmware status</a>, <a href="/start">setup checklist</a>.</p>
    </div>
  </div>
</div>
