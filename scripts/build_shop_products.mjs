import fs from "node:fs";
import path from "node:path";

/**
 * Build static shop pages from products.json so product listings and product
 * details render without JavaScript. Run after editing products.json:
 *   node scripts/build_shop_products.mjs
 * Writes: shop/public/p/<id>.html, static grids in index.html/products.html,
 * the product.html fallback list and shop/public/sitemap.xml.
 */

const root = process.cwd();
const shop = path.join(root, "shop", "public");
const catalog = JSON.parse(fs.readFileSync(path.join(shop, "assets/data/products.json"), "utf8"));
const products = (catalog.products || []).filter((p) => p && p.available);

const MAIN = "https://direkey.world";
const SELLER = "MN Electronics, 3826 Smith Ave, Everett, WA 98201, United States";

function esc(s) {
  return String(s == null ? "" : s).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
}
function money(cents) {
  return (Number(cents || 0) / 100).toFixed(2);
}
function isDevice(p) {
  return p.type === "device";
}
function catHref(p) {
  return "/products?category=" + (isDevice(p) ? "devices" : "accessories");
}
function catLabel(p) {
  return isDevice(p) ? "Hardware signing devices" : "Accessories";
}

function orderLabel(p) {
  return isDevice(p) ? "Order hardware device" : "Order " + p.name;
}
function card(p) {
  const href = "/p/" + encodeURIComponent(p.id);
  const price = `<span class="price">${money(p.price_cents)} USD</span>` +
    (p.compare_at_cents ? `<span class="compare-at">${money(p.compare_at_cents)}</span>` : "");
  return `<article class="store-card">` +
    `<a class="store-card-media" href="${href}" tabindex="-1" aria-hidden="true">` +
      `<img src="${esc(p.image)}" alt="${esc(p.image_alt || p.name)}" loading="lazy">` +
      (p.badge ? `<span class="store-card-badge">${esc(p.badge)}</span>` : "") +
    `</a>` +
    `<div class="store-card-body">` +
      `<h3 class="store-card-title"><a href="${href}">${esc(p.name)}</a></h3>` +
      `<p class="store-card-tagline">${esc(p.tagline || "")}</p>` +
      `<div class="store-card-price">${price}</div>` +
      `<div class="store-card-actions">` +
        `<button type="button" class="btn btn-red" data-shop-add="${esc(p.id)}" data-shop-qty="1">${esc(orderLabel(p))}</button>` +
        `<a class="btn btn-outline" href="${href}">Details</a>` +
      `</div>` +
    `</div>` +
  `</article>`;
}

function detailBody(p) {
  const device = isDevice(p);
  const desc = (p.description || []).map((x) => `<p>${esc(x)}</p>`).join("");
  const chips = (p.chipRow || []).length
    ? `<div class="pd-chips">${p.chipRow.map((c) => `<span class="pd-chip">${esc(c)}</span>`).join("")}</div>`
    : "";
  const specs = (p.specs || []).map((row) => `<tr><th>${esc(row[0])}</th><td>${esc(row[1])}</td></tr>`).join("");
  let includes = "";
  if ((p.includes && p.includes.length) || (p.not_included && p.not_included.length)) {
    includes = `<div class="pd-includes">`;
    if (p.includes && p.includes.length) includes += `<div><h3>In the box</h3><ul>${p.includes.map((i) => `<li>${esc(i)}</li>`).join("")}</ul></div>`;
    if (p.not_included && p.not_included.length) includes += `<div><h3>Sold separately</h3><ul>${p.not_included.map((i) => `<li>${esc(i)}</li>`).join("")}</ul></div>`;
    includes += `</div>`;
  }
  const firmwareBlock = device
    ? `<h3>Firmware status and updates</h3>` +
      `<p>This model ships with signed Standard firmware 1.0.0. Download the firmware image, manifest, SHA-256 hash and detached Ed25519 signature from the <a href="${MAIN}/downloads">Downloads page</a>, verify both checks, and read the <a href="${MAIN}/security/status">Security status page</a> for current advisories. The source code is public under the MIT licence at <a href="${MAIN}/downloads/source">/downloads/source</a> and the release is independently audited by CipherHarbor Security Labs (<a href="${MAIN}/security/audit-report">audit report</a>). Do not install a firmware file from any other source.</p>` +
      `<h3>Setup requirements</h3>` +
      `<p>Inspect the tamper-evident bag, match the bag number with the device screen, set a PIN, create and back up the seed, then test recovery. Read the <a href="${MAIN}/start">Start here checklist</a> before you move funds.</p>`
    : `<h3>Firmware and keys</h3>` +
      `<p>This product is an accessory. It is not a hardware wallet and does not hold keys or sign transactions. D Key 7 and D Key 5 are the Dire Key hardware signing devices.</p>`;
  const compat = device
    ? `<p>The signer holds keys and signs. Compatible third-party wallet software builds transactions and broadcasts them. That software is independently operated and is not owned or controlled by Dire Key. Review its terms and privacy policy.</p>`
    : "";
  return `<section class="pd">` +
    `<nav class="breadcrumbs"><a href="/">Shop all</a><span aria-hidden="true">/</span><a href="${catHref(p)}">${esc(catLabel(p))}</a><span aria-hidden="true">/</span><span>${esc(p.name)}</span></nav>` +
    `<div class="pd-grid">` +
      `<div class="pd-media">` +
        `<img src="/${esc(p.image)}" alt="${esc(p.image_alt || p.name)}" loading="eager">` +
        (p.badge ? `<span class="pd-badge">${esc(p.badge)}</span>` : "") +
      `</div>` +
      `<div class="pd-info">` +
        `<p class="pd-kicker">${esc(p.kicker || catLabel(p))}</p>` +
        `<h1>${esc(p.name)}</h1>` +
        (p.tagline ? `<p class="pd-tagline">${esc(p.tagline)}</p>` : "") +
        `<div class="pd-price-row"><span class="pd-price">${money(p.price_cents)} USD</span>` +
          (p.compare_at_cents ? `<span class="pd-compare">${money(p.compare_at_cents)}</span>` : "") +
          `<span class="badge badge-green">${esc(p.status || "Available to order")}</span></div>` +
        `<p class="pd-summary">${esc(p.summary || "")}</p>` +
        `<div class="pd-cart">` +
          `<div class="qty" data-dk-qty>` +
            `<button type="button" data-dk-qty-dec aria-label="Decrease quantity">−</button>` +
            `<input type="number" min="1" max="99" step="1" value="1" readonly aria-label="Quantity">` +
            `<button type="button" data-dk-qty-inc aria-label="Increase quantity">+</button>` +
          `</div>` +
          `<button type="button" class="btn btn-red btn-large pd-add" data-shop-add="${esc(p.id)}" data-shop-qty="1">${esc(orderLabel(p))}</button>` +
          `<button type="button" class="btn btn-outline btn-large" data-shop-checkout="${esc(p.id)}" data-shop-qty="1">${esc(orderLabel(p))} — Checkout</button>` +
        `</div>` +
        `<p class="pd-note">No payment is taken on this page. Add the item to your order, or go straight to checkout to send an order request. The Dire Key team replies by email within 1 business day. Online ordering needs JavaScript. You can also contact <a href="${MAIN}/contact">Dire Key support</a>.</p>` +
        `<ul class="pd-points">` +
          `<li><strong>Order request only.</strong> No card details are collected and no payment is taken online.</li>` +
          `<li><strong>Availability confirmed by email.</strong> This page is not a live inventory counter. An order request does not reserve stock; we confirm availability and the next steps in our reply.</li>` +
          `<li><strong>Reply by email.</strong> The Dire Key team reviews each request and replies within 1 business day with an invoice or payment link and the next steps.</li>` +
          `<li><strong>Order acceptance.</strong> Your request becomes a confirmed order only when MN Electronics accepts it by email. Any invoice or payment link comes from MN Electronics.</li>` +
          (p.notes ? `<li>${esc(p.notes)}</li>` : "") +
          `<li><strong>Seller and payment recipient:</strong> ${esc(SELLER)}. Dire Key is a brand of MN Electronics.</li>` +
        `</ul>` +
        chips +
      `</div>` +
    `</div>` +
    `<div class="pd-body">` +
      `<div class="pd-desc">` +
        `<h2>About ${esc(p.name)}</h2>` +
        `<div class="prose">${desc}</div>` +
        `<div class="pd-reminders">` +
          `<h3>Security reminders</h3>` +
          `<ul>` +
            `<li>Inspect the tamper-evident bag before use and match the bag number with the device screen.</li>` +
            `<li>Never enter your seed words, PIN, passphrase or wallet secrets anywhere on this site.</li>` +
            `<li>Keep your device and your seed material separate from photos, scans and cloud storage.</li>` +
          `</ul>` +
          `<p class="small mt-2" style="margin-bottom:0"><a href="${MAIN}/security">Read the security overview</a></p>` +
        `</div>` +
        includes +
      `</div>` +
      `<aside class="pd-side">` +
        `<div class="pd-specs">` +
          `<h2>Specifications</h2>` +
          `<table>${specs}</table>` +
        `</div>` +
        `<div class="pd-help">` +
          `<h3>Shipping</h3><p>We ship within the United States only. Read the <a href="${MAIN}/legal/delivery-policy">Delivery Policy</a>.</p>` +
          `<h3>Returns and warranty</h3><p>30-day returns for unused, unopened items and a 12-month warranty. Read the <a href="${MAIN}/legal/product-terms">Terms of Sale</a>, <a href="${MAIN}/legal/returns-refunds">Returns &amp; Refunds Policy</a> and <a href="${MAIN}/legal/warranty">Warranty Policy</a>.</p>` +
          `<h3>Support</h3><p>Email <a href="mailto:support@direkey.world">support@direkey.world</a> or phone <a href="tel:+14252589193">+1 425 258 9193</a>. First human response target: 1 business day.</p>` +
          `<p>Seller: ${esc(SELLER)}.</p>` +
        `</div>` +
        `<div class="pd-help">` +
          firmwareBlock +
          compat +
          `<h3>Need help choosing?</h3>` +
          `<p>Compare D Key 7 and D Key 5, or start with a tested backup before you rely on any device.</p>` +
          `<div class="product-cta-row">` +
            `<a class="btn btn-red" href="${MAIN}/compare/d-key-7-vs-d-key-5">Compare the two</a>` +
            `<a class="btn btn-outline" href="${MAIN}/start/backup-first">Backup first</a>` +
          `</div>` +
        `</div>` +
      `</aside>` +
    `</div>` +
  `</section>`;
}

function staticProductPage(p) {
  const shell = fs.readFileSync(path.join(shop, "product.html"), "utf8").replace(/\r\n/g, "\n");
  let html = shell;
  html = html.replace(/<title>[^<]*<\/title>/, `<title>${esc(p.name)} — Dire Key shop</title>`);
  html = html.replace(/<meta name="description" content="[^"]*">/, `<meta name="description" content="${esc(p.summary || p.tagline || "")}">`);
  html = html.replace("</head>", `  <link rel="canonical" href="https://shop.direkey.world/p/${encodeURIComponent(p.id)}">\n</head>`);
  html = html.replace('data-shop-page="product"', 'data-shop-page="static-product"');
  html = html.replace(/<main id="main">[\s\S]*?<\/main>/, `<main id="main">\n    <section class="product-hero">\n      <div class="container">\n        ${detailBody(p)}\n      </div>\n    </section>\n  </main>`);
  // Pages under /p/ need root-relative asset paths.
  html = html.replace(/(href|src)="assets\//g, '$1="/assets/');
  return html;
}

function fillGrids(file, grids) {
  const p = path.join(shop, file);
  let html = fs.readFileSync(p, "utf8").replace(/\r\n/g, "\n");
  for (const key of Object.keys(grids)) {
    const re = new RegExp(`(<!-- grid:${key} -->)[\\s\\S]*?(<!-- /grid:${key} -->)`);
    if (!re.test(html)) throw new Error(`Missing grid marker ${key} in ${file}`);
    html = html.replace(re, `$1\n${grids[key]}\n          $2`);
  }
  fs.writeFileSync(p, html, "utf8");
}

// Static product pages.
const outDir = path.join(shop, "p");
fs.rmSync(outDir, { recursive: true, force: true });
fs.mkdirSync(outDir, { recursive: true });
for (const p of products) {
  fs.writeFileSync(path.join(outDir, p.id + ".html"), staticProductPage(p), "utf8");
}

// Grids (devices and accessories are separate categories).
const grids = {
  devices: products.filter(isDevice).map(card).join("\n          "),
  accessories: products.filter((p) => !isDevice(p)).map(card).join("\n          ")
};
fillGrids("index.html", grids);
fillGrids("products.html", grids);

// Fallback for the dynamic /product?p= route (no JS): a plain list of links.
let productHtml = fs.readFileSync(path.join(shop, "product.html"), "utf8").replace(/\r\n/g, "\n");
const fallback = `<h1 class="mt-3">Choose a product</h1>` +
  `<p class="lead">Open a product page for price, specifications, box contents and order details.</p>` +
  `<div class="shop-grid">${products.map((p) => `<article class="store-card"><div class="store-card-body"><h3 class="store-card-title"><a href="/p/${encodeURIComponent(p.id)}">${esc(p.name)}</a></h3><p class="store-card-tagline">${esc(p.tagline || "")}</p><div class="store-card-price"><span class="price">${money(p.price_cents)} USD</span></div><div class="store-card-actions"><a class="btn btn-red" href="/p/${encodeURIComponent(p.id)}">View ${esc(p.name)}</a></div></div></article>`).join("")}</div>`;
productHtml = productHtml.replace(/(<!-- product-fallback -->)[\s\S]*?(<!-- \/product-fallback -->)/, `$1\n        ${fallback}\n        $2`);
fs.writeFileSync(path.join(shop, "product.html"), productHtml, "utf8");

// Sitemap: canonical /p/ product URLs.
const urls = [
  "https://shop.direkey.world/",
  "https://shop.direkey.world/products",
  "https://shop.direkey.world/products?category=devices",
  "https://shop.direkey.world/products?category=accessories",
  ...products.map((p) => "https://shop.direkey.world/p/" + encodeURIComponent(p.id))
];
const sitemap = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n` +
  urls.map((u) => `  <url><loc>${u}</loc><lastmod>2026-12-18</lastmod></url>`).join("\n") + `\n</urlset>\n`;
fs.writeFileSync(path.join(shop, "sitemap.xml"), sitemap, "utf8");

console.log(`shop catalog build complete: ${products.length} static product pages`);
