const { chromium } = require('playwright-core');
const path = require('path');
const fs = require('fs');

const BASE = 'http://127.0.0.1:8080';
const exe = path.join(process.env.LOCALAPPDATA, 'ms-playwright', 'chromium-1234', 'chrome-win64', 'chrome.exe');
const shotDir = path.join(__dirname, 'shots');
fs.mkdirSync(shotDir, { recursive: true });
const out = {};

(async () => {
  const browser = await chromium.launch({ executablePath: exe, headless: true, args: ['--disable-gpu', '--disable-dev-shm-usage'] });
  const context = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 });
  const page = await context.newPage();
  const errors = [];
  page.on('pageerror', e => errors.push('pageerror: ' + e.message));
  page.on('console', m => { if (m.type() === 'error') errors.push('console: ' + m.text()); });
  const overflow = () => page.evaluate(() => ({ vw: innerWidth, docW: document.documentElement.scrollWidth }));

  // Home
  await page.goto(BASE + '/', { waitUntil: 'load' });
  await page.waitForTimeout(300);
  await page.screenshot({ path: path.join(shotDir, '01-home-top.png') });
  out.home = await overflow();

  // Mobile menu
  await page.click('#mobileMenuOpen');
  await page.waitForTimeout(150);
  out.mobileMenu = await page.evaluate(() => {
    const m = document.querySelector('#mobileMenu');
    const r = m.getBoundingClientRect();
    const links = Array.from(m.querySelectorAll('a')).map(a => { const b = a.getBoundingClientRect(); return { t: a.textContent.trim(), w: Math.round(b.width), h: Math.round(b.height) }; });
    return { hidden: m.hidden, rect: { w: Math.round(r.width), h: Math.round(r.height) }, linkCount: links.length, smallLinks: links.filter(l => l.h < 36 || l.w < 36).length, scrollH: m.scrollHeight, clientH: m.clientHeight };
  });
  await page.screenshot({ path: path.join(shotDir, '02-mobile-menu.png') });
  await page.click('#mobileMenuClose');
  await page.waitForTimeout(100);
  out.mobileMenuClosed = await page.evaluate(() => document.querySelector('#mobileMenu').hidden);

  // Search overlay
  await page.click('#searchOpen');
  await page.fill('#siteSearchInput', 'Sparrow');
  await page.waitForTimeout(800);
  out.searchOverlay = await page.evaluate(() => {
    const i = document.querySelector('#siteSearchInput').getBoundingClientRect();
    return { overlayHidden: document.querySelector('#searchOverlay').hidden, inputH: Math.round(i.height), results: document.querySelectorAll('#searchResults .search-result').length, first: document.querySelector('#searchResults .search-result strong')?.textContent?.trim(), inline: document.querySelector('#searchResults .search-empty')?.textContent?.trim() || null };
  });
  await page.screenshot({ path: path.join(shotDir, '03-search-overlay.png') });
  await page.keyboard.press('Escape');

  // Footer
  await page.locator('.site-footer').scrollIntoViewIfNeeded();
  await page.waitForTimeout(200);
  await page.screenshot({ path: path.join(shotDir, '04-home-footer.png') });

  // Product
  await page.goto(BASE + '/d-key-7', { waitUntil: 'load' });
  await page.waitForTimeout(250);
  await page.screenshot({ path: path.join(shotDir, '05-product-top.png') });
  out.product = await overflow();

  // Compare
  await page.goto(BASE + '/compare', { waitUntil: 'load' });
  await page.waitForTimeout(250);
  await page.screenshot({ path: path.join(shotDir, '06-compare-top.png') });
  out.compare = await page.evaluate(() => {
    const w = document.querySelector('.compare-table-wrap');
    return { vw: innerWidth, docW: document.documentElement.scrollWidth, wrapClient: w?.clientWidth, wrapScroll: w?.scrollWidth };
  });

  // FAQ
  await page.goto(BASE + '/faq', { waitUntil: 'load' });
  await page.waitForTimeout(200);
  await page.click('.faq-cat[data-cat="seed-backup"]');
  await page.waitForTimeout(150);
  out.faq = await page.evaluate(() => ({ visibleGroups: document.querySelectorAll('.faq-group:not([hidden])').length, visibleItems: document.querySelectorAll('.faq-item:not(.is-hidden)').length, firstCatH: Math.round(document.querySelector('.faq-cat').getBoundingClientRect().height), searchH: Math.round(document.querySelector('#faqSearch').getBoundingClientRect().height) }));
  await page.screenshot({ path: path.join(shotDir, '07-faq.png') });

  // Wallet filter
  await page.goto(BASE + '/wallet', { waitUntil: 'load' });
  await page.waitForTimeout(200);
  const before = await page.evaluate(() => document.querySelectorAll('#walletTable tbody tr:not(.is-hidden)').length);
  await page.selectOption('#wfPlatform', { index: 1 });
  await page.waitForTimeout(150);
  out.walletFilter = await page.evaluate((before) => ({ before, after: document.querySelectorAll('#walletTable tbody tr:not(.is-hidden)').length, label: document.querySelector('#walletCount')?.textContent }), before);

  // Docs
  await page.goto(BASE + '/docs/feature-guides', { waitUntil: 'load' });
  await page.waitForTimeout(250);
  await page.screenshot({ path: path.join(shotDir, '08-docs.png') });
  out.docs = await page.evaluate(() => ({ vw: innerWidth, docW: document.documentElement.scrollWidth, sidebarLinks: Array.from(document.querySelectorAll('.docs-layout .sidebar a')).slice(0, 3).map(a => Math.round(a.getBoundingClientRect().height)), tocDisplay: getComputedStyle(document.querySelector('.docs-layout .toc')).display }));

  // Contact form
  await page.goto(BASE + '/contact', { waitUntil: 'load' });
  await page.fill('#cName', 'Demo User');
  await page.fill('#cEmail', 'demo@example.com');
  await page.fill('#cFirmware', '1.0.0');
  await page.check('.contact-form input[type="checkbox"]');
  await page.click('.contact-form button[type="submit"]');
  await page.waitForTimeout(150);
  out.contact = await page.evaluate(() => ({ successHidden: document.querySelector('.contact-form-wrap [data-form-success]')?.hidden, url: location.pathname }));
  await page.screenshot({ path: path.join(shotDir, '09-contact.png') });

  // Newsletter form
  await page.goto(BASE + '/newsletter', { waitUntil: 'load' });
  await page.fill('#newsEmail', 'demo@example.com');
  await page.check('.newsletter-form input[type="checkbox"]');
  await page.click('.newsletter-form button[type="submit"]');
  await page.waitForTimeout(150);
  out.newsletter = await page.evaluate(() => ({ successHidden: document.querySelector('[data-form-success]')?.hidden, url: location.pathname }));

  // 320 home top screenshot
  const c2 = await browser.newContext({ viewport: { width: 320, height: 700 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 });
  const p2 = await c2.newPage();
  await p2.goto(BASE + '/', { waitUntil: 'load' });
  await p2.waitForTimeout(300);
  await p2.screenshot({ path: path.join(shotDir, '10-home-320.png') });
  out.home320 = await p2.evaluate(() => ({ vw: innerWidth, docW: document.documentElement.scrollWidth }));

  out.errors = errors;
  console.log(JSON.stringify(out, null, 2));
  await browser.close();
})().catch(e => { console.error(e); process.exit(1); });
