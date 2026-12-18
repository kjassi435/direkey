const { chromium } = require('playwright-core');
const path = require('path');

const BASE = process.env.BASE || 'http://127.0.0.1:8080';
const widths = (process.env.WIDTHS || '390').split(',').map(Number);
const exe = path.join(process.env.LOCALAPPDATA, 'ms-playwright', 'chromium-1234', 'chrome-win64', 'chrome.exe');
const BATCH = 15;

const measure = () => {
  const vw = window.innerWidth;
  const skipSel = '.table-wrap,.compare-table-wrap,.product-subnav .container,.search-results,.search-overlay,.mobile-menu,pre,.code-wrap,.sr-only,.cookie-banner';
  const seen = new Set();
  const overflow = [];
  for (const el of document.querySelectorAll('body *')) {
    const tag = el.tagName;
    if (['SCRIPT', 'STYLE', 'LINK', 'META', 'NOSCRIPT'].includes(tag)) continue;
    const cs = getComputedStyle(el);
    if (cs.display === 'none' || cs.visibility === 'hidden') continue;
    const r = el.getBoundingClientRect();
    if (r.width === 0 || r.height === 0) continue;
    if (r.right > vw + 1 || r.left < -1) {
      if (el.closest(skipSel)) continue;
      const key = tag + '|' + (el.className || '').toString().slice(0, 60) + '|' + Math.round(r.left) + '|' + Math.round(r.right);
      if (seen.has(key)) continue;
      seen.add(key);
      overflow.push({
        tag: tag.toLowerCase(),
        cls: (el.className || '').toString().slice(0, 50),
        l: Math.round(r.left), r: Math.round(r.right), w: Math.round(r.width),
        text: (el.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 55)
      });
    }
  }
  const tap = [];
  const tapSel = '.btn,.icon-button,.faq-cat,.copy-button,.footer-col a,.footer-bottom a,.product-subnav a,.breadcrumbs a,.nav-link,.cookie-actions .btn,.sidebar a,.toc a,.text-link,input:not([type=checkbox]):not([type=radio]),select,textarea';
  for (const el of document.querySelectorAll(tapSel)) {
    const cs = getComputedStyle(el);
    if (cs.display === 'none' || cs.visibility === 'hidden') continue;
    if (el.closest('[hidden]')) continue;
    const r = el.getBoundingClientRect();
    if (r.width === 0 || r.height === 0) continue;
    if (r.width < 36 || r.height < 36) {
      tap.push({ tag: el.tagName.toLowerCase(), cls: (el.className || '').toString().slice(0, 45), w: Math.round(r.width), h: Math.round(r.height) });
    }
  }
  return { vw, docW: document.documentElement.scrollWidth, overflow: overflow.slice(0, 10), overflowCount: overflow.length, tap, tapCount: tap.length };
};

(async () => {
  const sitemap = await (await fetch(BASE + '/sitemap.xml')).text();
  const paths = [...sitemap.matchAll(/<loc>https?:\/\/[^<]+?(\/[^<]*)<\/loc>/g)].map(m => m[1] || '/');
  console.log('paths', paths.length);
  const browser = await chromium.launch({
    executablePath: exe,
    headless: true,
    args: ['--disable-gpu', '--disable-dev-shm-usage', '--disable-extensions', '--mute-audio', '--disable-background-networking'],
  });

  async function makeContext(width) {
    const context = await browser.newContext({
      viewport: { width, height: 844 },
      isMobile: true,
      hasTouch: true,
      deviceScaleFactor: 1,
      userAgent: 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Mobile Safari/537.36',
    });
    const page = await context.newPage();
    return { context, page };
  }

  for (const width of widths) {
    let overflowPages = 0, tapPages = 0, checked = 0;
    const overflowExamples = [];
    const tapSummary = {};
    const failed = [];
    const chunks = [];
    for (let i = 0; i < paths.length; i += BATCH) chunks.push(paths.slice(i, i + BATCH));

    for (const chunk of chunks) {
      let ctx, page;
      try {
        ({ context: ctx, page } = await makeContext(width));
        for (const p of chunk) {
          let result = null;
          for (let attempt = 0; attempt < 2 && !result; attempt++) {
            try {
              await page.goto(BASE + p, { waitUntil: 'load', timeout: 15000 });
              result = await page.evaluate(measure);
            } catch (e) {
              try { await page.close(); } catch (_) {}
              page = await ctx.newPage();
            }
          }
          if (!result) { failed.push(p); continue; }
          checked++;
          if (result.overflowCount > 0 || result.docW > result.vw + 1) {
            overflowPages++;
            if (overflowExamples.length < 25) overflowExamples.push({ path: p, docW: result.docW, count: result.overflowCount, items: result.overflow.slice(0, 5) });
          }
          if (result.tapCount > 0) {
            tapPages++;
            for (const t of result.tap) {
              const key = t.tag + '.' + t.cls + ' ' + t.w + 'x' + t.h;
              tapSummary[key] = (tapSummary[key] || 0) + 1;
            }
          }
        }
      } catch (e) {
        for (const p of chunk) if (!checked || !failed.includes(p)) { /* fall through to retry */ }
      } finally {
        try { await ctx.close(); } catch (_) {}
      }
    }

    // Retry failed pages with a fresh context.
    if (failed.length) {
      const retry = [...new Set(failed)];
      failed.length = 0;
      let ctx, page;
      try {
        ({ context: ctx, page } = await makeContext(width));
        for (const p of retry) {
          let result = null;
          try {
            await page.goto(BASE + p, { waitUntil: 'load', timeout: 15000 });
            result = await page.evaluate(measure);
          } catch (e) {
            try { await page.close(); } catch (_) {}
            page = await ctx.newPage();
          }
          if (!result) { failed.push(p); continue; }
          checked++;
          if (result.overflowCount > 0 || result.docW > result.vw + 1) {
            overflowPages++;
            if (overflowExamples.length < 25) overflowExamples.push({ path: p, docW: result.docW, count: result.overflowCount, items: result.overflow.slice(0, 5) });
          }
          if (result.tapCount > 0) {
            tapPages++;
            for (const t of result.tap) {
              const key = t.tag + '.' + t.cls + ' ' + t.w + 'x' + t.h;
              tapSummary[key] = (tapSummary[key] || 0) + 1;
            }
          }
        }
      } catch (e) {
        failed.push(...retry);
      } finally {
        try { await ctx.close(); } catch (_) {}
      }
    }

    console.log(`\n=== WIDTH ${width} (${paths.length} pages, checked ${checked}) ===`);
    console.log('overflow pages:', overflowPages, '| tap-target pages:', tapPages, '| failed:', failed.length ? failed.join(', ') : 'none');
    for (const ex of overflowExamples) console.log(JSON.stringify(ex));
    console.log('tap summary:', Object.entries(tapSummary).sort((a, b) => b[1] - a[1]).slice(0, 25));
  }
  await browser.close();
})();
