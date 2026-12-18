(function () {
  "use strict";

  var MAIN = "https://direkey.world";
  var CATALOG_URL = "/assets/data/products.json";

  function esc(s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }
  function money(cents) {
    if (cents == null || isNaN(cents)) return "";
    return (cents / 100).toFixed(2);
  }
  function param(name) {
    try {
      return new URLSearchParams(window.location.search).get(name) || "";
    } catch (e) {
      return "";
    }
  }
  function findProduct(cat, id) {
    var list = (cat && cat.products) || [];
    for (var i = 0; i < list.length; i++) {
      if (list[i].id === id) return list[i];
    }
    return null;
  }
  function isAvailable(p) {
    return !!(p && p.available && p.price_cents != null);
  }
  function orderLabel(p) {
    return String(p.type || "") === "device" ? "Order hardware device" : "Order " + (p.name || "item");
  }

  function productCard(p) {
    var avail = isAvailable(p);
    var href = "/p/" + encodeURIComponent(p.id);
    var price = avail
      ? '<span class="price">' + money(p.price_cents) + ' USD</span>' +
        (p.compare_at_cents ? '<span class="compare-at">' + money(p.compare_at_cents) + '</span>' : '')
      : '<span class="price" style="font-size:15px;color:#666">Unavailable</span>';
    var addBtn = avail
      ? '<button type="button" class="btn btn-red" data-shop-add="' + esc(p.id) + '" data-shop-qty="1">' + esc(orderLabel(p)) + '</button>'
      : '';
    var detailBtn = avail
      ? '<a class="btn btn-outline" href="' + href + '">Details</a>'
      : '<a class="btn btn-outline" style="flex:1 1 auto" href="' + href + '">Details</a>';
    return '<article class="store-card">' +
      '<a class="store-card-media" href="' + href + '" tabindex="-1" aria-hidden="true">' +
        '<img src="' + esc(p.image) + '" alt="' + esc(p.image_alt || p.name) + '" loading="lazy">' +
        (p.badge ? '<span class="store-card-badge">' + esc(p.badge) + '</span>' : '') +
      '</a>' +
      '<div class="store-card-body">' +
        '<h3 class="store-card-title"><a href="' + href + '">' + esc(p.name) + '</a></h3>' +
        '<p class="store-card-tagline">' + esc(p.tagline || "") + '</p>' +
        '<div class="store-card-price">' + price + '</div>' +
        '<div class="store-card-actions">' + addBtn + detailBtn + '</div>' +
      '</div>' +
    '</article>';
  }

  function filterProducts(list, opts, gridCat) {
    var catFilter = (opts.category || gridCat || "").toLowerCase();
    return list.filter(function (p) {
      if (!isAvailable(p)) return false;
      if (catFilter) {
        var c = String(p.category || "").toLowerCase();
        var type = String(p.type || "").toLowerCase();
        if (catFilter === "devices" && type !== "device") return false;
        if (catFilter === "accessories" && type !== "accessory") return false;
        if (catFilter !== "devices" && catFilter !== "accessories" && c !== catFilter) return false;
      }
      if (opts.q) {
        var hay = [p.name, p.tagline, p.summary, p.category, (p.chipRow || []).join(" "), (p.specs || []).map(function (r) { return r.join(" "); }).join(" ")].join(" ").toLowerCase();
        if (hay.indexOf(opts.q.toLowerCase()) === -1) return false;
      }
      return true;
    });
  }

  function renderGrids(cat, opts) {
    opts = opts || {};
    var list = (cat && cat.products) || [];
    var grids = document.querySelectorAll("[data-shop-grid]");
    for (var g = 0; g < grids.length; g++) {
      var grid = grids[g];
      var gridCat = grid.getAttribute("data-shop-grid") || "";
      var shown = filterProducts(list, opts, gridCat);
      if (shown.length) {
        grid.innerHTML = shown.map(productCard).join("");
      } else {
        grid.innerHTML = '<p class="small muted">No products match this search. <a href="/products">See all products</a>.</p>';
      }
      var section = grid.closest ? grid.closest("[data-shop-section]") : null;
      if (section) {
        if (opts.category || opts.q) section.hidden = shown.length === 0;
        else section.hidden = false;
      }
    }
  }

  var qty = 1;
  var activeCatalog = null;

  function productDetail(p) {
    var avail = isAvailable(p);
    var catLabel = p.category || "Product";
    var catHref = "/products?category=" + encodeURIComponent(String(p.type || catLabel).toLowerCase());
    var desc = (p.description || []).map(function (para) { return "<p>" + esc(para) + "</p>"; }).join("");

    var chips = (p.chipRow && p.chipRow.length)
      ? '<div class="pd-chips">' + p.chipRow.map(function (c) { return '<span class="pd-chip">' + esc(c) + "</span>"; }).join("") + "</div>"
      : "";

    var specsHtml = "";
    if (p.specs && p.specs.length) {
      specsHtml = p.specs.map(function (row) { return "<tr><th>" + esc(row[0]) + "</th><td>" + esc(row[1]) + "</td></tr>"; }).join("");
    } else {
      specsHtml = "<tr><th>Form</th><td>" + esc(p.name) + "</td></tr><tr><th>Category</th><td>" + esc(catLabel) + "</td></tr><tr><th>Status</th><td>" + esc(p.status || "") + "</td></tr>";
    }

    var includesHtml = "";
    if ((p.includes && p.includes.length) || (p.not_included && p.not_included.length)) {
      includesHtml = '<div class="pd-includes">';
      if (p.includes && p.includes.length) {
        includesHtml += "<div><h3>In the box</h3><ul>" + p.includes.map(function (i) { return "<li>" + esc(i) + "</li>"; }).join("") + "</ul></div>";
      }
      if (p.not_included && p.not_included.length) {
        includesHtml += "<div><h3>Sold separately</h3><ul>" + p.not_included.map(function (i) { return "<li>" + esc(i) + "</li>"; }).join("") + "</ul></div>";
      }
      includesHtml += "</div>";
    }

    var isDevice = String(p.type || "") === "device";
    var firmwareBlock = "";
    if (isDevice) {
      firmwareBlock =
        '<h3>Firmware status and updates</h3>' +
        '<p>This model ships with signed Standard firmware 1.0.0. Download the firmware image, manifest, SHA-256 hash and detached Ed25519 signature from the <a href="' + MAIN + '/downloads">Downloads page</a>, verify both checks, and read the <a href="' + MAIN + '/security/status">Security status page</a> for current advisories. The source code is public under the MIT licence at <a href="' + MAIN + '/downloads/source">/downloads/source</a> and the release is independently audited by CipherHarbor Security Labs (<a href="' + MAIN + '/security/audit-report">audit report</a>). Do not install a firmware file from any other source.</p>' +
        '<h3>Setup requirements</h3>' +
        '<p>Inspect the tamper-evident bag, match the bag number with the device screen, set a PIN, create and back up the seed, then test recovery. Read the <a href="' + MAIN + '/start">Start here checklist</a> before you move funds.</p>';
    } else {
      firmwareBlock =
        '<h3>Firmware and keys</h3>' +
        '<p>This product is an accessory. It is not a hardware wallet and does not hold keys or sign transactions. D Key 7 and D Key 5 are the Dire Key hardware signing devices.</p>';
    }
    var compatBlock = isDevice
      ? '<p>The signer holds keys and signs. Compatible third-party wallet software builds transactions and broadcasts them. That software is independently operated and is not owned or controlled by Dire Key. Review its terms and privacy policy.</p>'
      : "";

    var priceHtml = avail
      ? '<span class="pd-price">' + money(p.price_cents) + ' USD</span>' +
        (p.compare_at_cents ? '<span class="pd-compare">' + money(p.compare_at_cents) + '</span>' : '') +
        '<span class="badge badge-green">' + esc(p.status || "Available to order") + '</span>'
      : '<span class="pd-price" style="font-size:24px">Unavailable</span><span class="badge badge-amber">Out of stock</span>';

    var cartHtml = avail
      ? '<div class="pd-cart">' +
          '<div class="qty" data-dk-qty>' +
            '<button type="button" data-dk-qty-dec aria-label="Decrease quantity">−</button>' +
            '<input type="number" min="1" max="99" step="1" value="1" readonly aria-label="Quantity">' +
            '<button type="button" data-dk-qty-inc aria-label="Increase quantity">+</button>' +
          '</div>' +
          '<button type="button" class="btn btn-red btn-large pd-add" data-shop-add="' + esc(p.id) + '" data-shop-qty="1">' + esc(orderLabel(p)) + '</button>' +
          '<button type="button" class="btn btn-outline btn-large" data-shop-checkout="' + esc(p.id) + '" data-shop-qty="1">' + esc(orderLabel(p)) + ' — Checkout</button>' +
        '</div>' +
        '<p class="pd-note">No payment is taken on this page. Add the item to your order, or go straight to checkout to send an order request. The Dire Key team replies by email.</p>'
      : '<div class="pd-unavailable">This product is not available to order right now. Contact support for the next restock.</div>' +
        '<div class="pd-cart">' +
          '<a class="btn btn-red btn-large" href="/products">Browse products</a>' +
          '<a class="btn btn-outline btn-large" href="' + MAIN + '/contact">Contact support</a>' +
        '</div>';

    return '' +
      '<section class="pd"><div class="container">' +
        '<nav class="breadcrumbs">' +
          '<a href="/">Shop all</a><span aria-hidden="true">/</span>' +
          '<a href="' + esc(catHref) + '">' + esc(catLabel) + '</a><span aria-hidden="true">/</span>' +
          '<span>' + esc(p.name) + '</span>' +
        '</nav>' +
        '<div class="pd-grid">' +
          '<div class="pd-media">' +
            '<img src="' + esc(p.image) + '" alt="' + esc(p.image_alt || p.name) + '" loading="eager">' +
            (avail && p.badge ? '<span class="pd-badge">' + esc(p.badge) + '</span>' : '') +
          '</div>' +
          '<div class="pd-info">' +
            '<p class="pd-kicker">' + esc(p.kicker || catLabel) + '</p>' +
            '<h1>' + esc(p.name) + '</h1>' +
            (p.tagline ? '<p class="pd-tagline">' + esc(p.tagline) + '</p>' : '') +
            '<div class="pd-price-row">' + priceHtml + '</div>' +
            '<p class="pd-summary">' + esc(p.summary || "") + '</p>' +
            cartHtml +
            '<ul class="pd-points">' +
              '<li><strong>Order request only.</strong> No card details are collected and no payment is taken online.</li>' +
              '<li><strong>Availability confirmed by email.</strong> This page is not a live inventory counter. An order request does not reserve stock; we confirm availability and the next steps in our reply.</li>' +
              '<li><strong>Reply by email.</strong> The Dire Key team reviews each request and replies within 1 business day with an invoice or payment link and the next steps.</li>' +
              '<li><strong>Order acceptance.</strong> Your request becomes a confirmed order only when MN Electronics accepts it by email. Any invoice or payment link comes from MN Electronics.</li>' +
              (p.notes ? '<li>' + esc(p.notes) + '</li>' : '') +
              '<li><strong>Seller and payment recipient:</strong> MN Electronics, 3826 Smith Ave, Everett, WA 98201, United States. Dire Key is a brand of MN Electronics.</li>' +
            '</ul>' +
            chips +
          '</div>' +
        '</div>' +
        '<div class="pd-body">' +
          '<div class="pd-desc">' +
            '<h2>About ' + esc(p.name) + '</h2>' +
            '<div class="prose">' + desc + '</div>' +
            '<div class="pd-reminders">' +
              '<h3>Security reminders</h3>' +
              '<ul>' +
                '<li>Inspect the tamper-evident bag before use and match the bag number with the device screen.</li>' +
                '<li>Never enter your seed words, PIN, passphrase or wallet secrets anywhere on this site.</li>' +
                '<li>Keep your device and your seed material separate from photos, scans and cloud storage.</li>' +
              '</ul>' +
              '<p class="small mt-2" style="margin-bottom:0"><a href="' + MAIN + '/security">Read the security overview</a></p>' +
            '</div>' +
            includesHtml +
          '</div>' +
          '<aside class="pd-side">' +
            '<div class="pd-specs">' +
              '<h2>Specifications</h2>' +
              '<table>' + specsHtml + '</table>' +
            '</div>' +
            '<div class="pd-help">' +
              '<h3>Shipping</h3><p>We ship within the United States only. Read the <a href="' + MAIN + '/legal/delivery-policy">Delivery Policy</a>.</p>' +
              '<h3>Returns and warranty</h3><p>30-day returns for unused, unopened items and a 12-month warranty. Read the <a href="' + MAIN + '/legal/product-terms">Terms of Sale</a>, <a href="' + MAIN + '/legal/returns-refunds">Returns &amp; Refunds Policy</a> and <a href="' + MAIN + '/legal/warranty">Warranty Policy</a>.</p>' +
              '<h3>Support</h3><p>Email <a href="mailto:support@direkey.world">support@direkey.world</a> or phone <a href="tel:+14252589193">+1 425 258 9193</a>. First human response target: 1 business day.</p>' +
              '<p>Seller: MN Electronics, 3826 Smith Ave, Everett, WA 98201, United States.</p>' +
            '</div>' +
            '<div class="pd-help">' +
              firmwareBlock +
              compatBlock +
              '<h3>Need help choosing?</h3>' +
              '<p>Compare D Key 7 and D Key 5, or start with a tested backup before you rely on any device.</p>' +
              '<div class="product-cta-row">' +
                '<a class="btn btn-red" href="' + MAIN + '/compare/d-key-7-vs-d-key-5">Compare the two</a>' +
                '<a class="btn btn-outline" href="' + MAIN + '/start/backup-first">Backup first</a>' +
              '</div>' +
            '</div>' +
          '</aside>' +
        '</div>' +
      '</div></section>';
  }

  function renderProductPage(cat) {
    var root = document.getElementById("productRoot");
    if (!root) return;
    var id = param("p");
    var p = findProduct(cat, id);
    if (!p) {
      root.innerHTML = '<div class="pd"><div class="container"><nav class="breadcrumbs"><a href="/">Shop all</a><span aria-hidden="true">/</span><span>Product not found</span></nav>' +
        '<h1 class="mt-3">Product not found</h1>' +
        '<p class="lead">The product "' + esc(id || "unknown") + '" is not in the catalog.</p>' +
        '<a class="btn btn-red" href="/">Back to the shop</a></div></div>';
      return;
    }
    document.title = p.name + " — Dire Key shop";
    var md = document.querySelector('meta[name="description"]');
    if (md) md.setAttribute("content", p.summary || p.tagline || "");
    var main = document.getElementById("main");
    if (main) main.innerHTML = productDetail(p);
  }

  function initQtyDelegation() {
    document.addEventListener("click", function (e) {
      var dec = e.target.closest("[data-dk-qty-dec]");
      var inc = e.target.closest("[data-dk-qty-inc]");
      if (!dec && !inc) return;
      e.preventDefault();
      qty = Math.max(1, Math.min(99, qty + (inc ? 1 : -1)));
      Array.prototype.forEach.call(document.querySelectorAll("[data-dk-qty]"), function (box) {
        var input = box.querySelector("input");
        if (input) input.value = String(qty);
      });
      Array.prototype.forEach.call(document.querySelectorAll("[data-shop-add],[data-shop-checkout]"), function (btn) {
        btn.setAttribute("data-shop-qty", String(qty));
      });
    });
  }

  function initAddDelegation() {
    document.addEventListener("click", function (e) {
      var checkoutBtn = e.target.closest("[data-shop-checkout]");
      var btn = checkoutBtn || e.target.closest("[data-shop-add]");
      if (!btn) return;
      e.preventDefault();
      var id = btn.getAttribute("data-shop-add") || btn.getAttribute("data-shop-checkout");
      var q = parseInt(btn.getAttribute("data-shop-qty"), 10);
      if (isNaN(q) || q < 1) q = 1;
      var addNow = function () {
        if (!window.DireKeyShopCart) return;
        window.DireKeyShopCart.add(id, q);
        if (window.shopRender) {
          window.shopRender.renderQtyBadge();
          window.shopRender.renderCartButton();
          window.shopRender.renderCartDrawer();
        }
        if (checkoutBtn) {
          window.location.href = "/checkout";
          return;
        }
        var prod = activeCatalog ? findProduct(activeCatalog, id) : null;
        if (window.shopToast) window.shopToast.show("Added " + q + " × " + (prod && prod.name ? prod.name : id) + " to cart.");
      };
      if (activeCatalog) {
        addNow();
        return;
      }
      fetch(CATALOG_URL, { cache: "no-store" })
        .then(function (r) { return r.json(); })
        .then(function (cat) {
          activeCatalog = cat;
          if (window.shopRender && window.shopRender.setCatalog) window.shopRender.setCatalog(cat);
        })
        .catch(function () {})
        .then(addNow);
    });
  }

  function run() {
    var page = document.body ? document.body.getAttribute("data-shop-page") : "";
    if (!page) return;
    fetch(CATALOG_URL, { cache: "no-store" })
      .then(function (r) { if (!r.ok) throw new Error("catalog"); return r.json(); })
      .then(function (cat) {
        activeCatalog = cat;
        if (window.shopRender && window.shopRender.setCatalog) window.shopRender.setCatalog(cat);
        if (page === "static-product") {
          return;
        }
        if (page === "home") {
          renderGrids(cat, {});
        } else if (page === "products") {
          var category = param("category");
          var q = param("q");
          var heading = document.querySelector("[data-shop-heading]");
          var crumb = document.querySelector("[data-shop-crumb]");
          var sub = document.querySelector("[data-shop-sub]");
          var title = "All products";
          if (q) title = "Search: " + q;
          else if (category.toLowerCase() === "accessories") title = "Accessories";
          else if (category.toLowerCase() === "devices") title = "Devices";
          if (heading) heading.textContent = title;
          if (crumb) crumb.textContent = title;
          if (sub) sub.textContent = q ? "Results from the Dire Key catalog." : (category ? "Dire Key " + category.toLowerCase() + "." : "Devices and accessories available from the official Dire Key storefront.");
          document.title = title + " — Dire Key shop";
          renderGrids(cat, { category: category, q: q });
        } else if (page === "product") {
          renderProductPage(cat);
        } else if (page === "cart" || page === "checkout") {
          // Cart page has its own inline renderer; checkout summary reads cart directly.
        }
      })
      .catch(function () {
        var grid = document.querySelector("[data-shop-grid]");
        if (grid) grid.innerHTML = '<p class="small muted">The catalog could not be loaded. Please refresh the page.</p>';
      });
  }

  initQtyDelegation();
  initAddDelegation();
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", run);
  } else {
    run();
  }
})();
