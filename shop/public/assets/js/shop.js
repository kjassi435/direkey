(function () {
  "use strict";

  window.shopRender = (function () {
    var catalog = null;

    function fetchCatalog() {
      return fetch('/assets/data/products.json', { cache: "no-store" })
        .then(function (r) {
          if (!r.ok) throw new Error("catalog");
          return r.json();
        })
        .then(function (c) {
          catalog = c;
          return c;
        });
    }

    function byId(id) {
      if (!catalog || !catalog.products) return null;
      for (var i = 0; i < catalog.products.length; i++) {
        if (catalog.products[i].id === id) return catalog.products[i];
      }
      return null;
    }

    function fmtMoney(cents) {
      if (cents == null || isNaN(cents)) return "0.00 USD";
      return (cents / 100).toFixed(2) + " USD";
    }

    function imageUrl(product) {
      return product && product.image ? product.image : "";
    }

    function badgeText(product) {
      return (product && product.available && product.badge) ? product.badge : "";
    }

    function statusLabel(product) {
      if (!product) return "";
      if (!product.available) return "Unavailable";
      return product.status || "Available to order";
    }

    function isAvailable(product) {
      return !!(product && product.available);
    }

    return {
      fetchCatalog: fetchCatalog,
      setCatalog: function (c) { if (c && Array.isArray(c.products)) catalog = c; },
      byId: byId,
      fmtMoney: fmtMoney,
      imageUrl: imageUrl,
      badgeText: badgeText,
      statusLabel: statusLabel,
      isAvailable: isAvailable
    };
  })();

  window.DireKeyShopCart = (function () {
    var STORAGE_KEY = "direkey_shop_cart_v1";
    var state = null;

    function getState() {
      if (state) return state;
      try {
        var saved = localStorage.getItem(STORAGE_KEY);
        if (saved) state = JSON.parse(saved);
      } catch (e) {
        state = { items: [] };
      }
      if (!state || !state.items || !Array.isArray(state.items)) state = { items: [] };
      return state;
    }

    function saveState() {
      state = normalize(state);
      try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) {}
    }

    function normalize(s) {
      if (!s || typeof s !== "object") s = { items: [] };
      if (!s.items || !Array.isArray(s.items)) s.items = [];
      var byId = {};
      s.items.forEach(function (it) {
        if (!it || typeof it !== "object") return;
        if (!it.id) return;
        var qty = Math.max(1, Math.min(99, parseInt(it.qty, 10) || 1));
        var p = window.shopRender ? window.shopRender.byId(it.id) : null;
        var priceCents = (p && p.available && p.price_cents != null) ? p.price_cents : (it.price_cents || 0);
        byId[it.id] = {
          id: it.id,
          name: (p && p.available) ? p.name : (it.name || it.id),
          price_cents: priceCents,
          line_total_cents: priceCents * qty,
          qty: qty,
          image: (p && p.image) ? p.image : (it.image || "")
        };
      });
      s.items = Object.keys(byId).map(function (id) { return byId[id]; });
      return s;
    }

    function applyCatalog(s) {
      if (!window.shopRender) return s;
      s.items.forEach(function (it) {
        var p = window.shopRender.byId(it.id);
        if (p && p.available && p.price_cents != null) {
          it.price_cents = p.price_cents;
          it.name = p.name;
          it.image = p.image || it.image;
          it.line_total_cents = p.price_cents * it.qty;
        }
      });
      return s;
    }

    function current() {
      var s = getState();
      applyCatalog(s);
      return s;
    }

    function add(id, qty) {
      qty = Math.max(1, Math.min(99, parseInt(qty, 10) || 1));
      var s = getState();
      var existing = null;
      for (var i = 0; i < s.items.length; i++) {
        if (s.items[i].id === id) { existing = s.items[i]; break; }
      }
      if (existing) {
        existing.qty += qty;
        var p = window.shopRender ? window.shopRender.byId(id) : null;
        var priceCents = (p && p.available && p.price_cents != null) ? p.price_cents : (existing.price_cents || 0);
        existing.price_cents = priceCents;
        existing.name = (p && p.available) ? p.name : existing.name;
        existing.image = (p && p.image) ? p.image : existing.image;
        existing.line_total_cents = priceCents * existing.qty;
      } else {
        var p = window.shopRender ? window.shopRender.byId(id) : null;
        var priceCents = (p && p.available && p.price_cents != null) ? p.price_cents : 0;
        s.items.push({
          id: id,
          name: (p && p.available) ? p.name : id,
          price_cents: priceCents,
          line_total_cents: 0,
          qty: qty,
          image: (p && p.image) ? p.image : ""
        });
      }
      saveState();
      applyCatalog(s);
      return s;
    }

    function setQty(id, qty) {
      qty = Math.max(1, Math.min(99, parseInt(qty, 10) || 1));
      var s = getState();
      for (var i = 0; i < s.items.length; i++) {
        if (s.items[i].id === id) {
          s.items[i].qty = qty;
          s.items[i].line_total_cents = (s.items[i].price_cents || 0) * qty;
          break;
        }
      }
      saveState();
      applyCatalog(s);
      return s;
    }

    function remove(id) {
      var s = getState();
      s.items = s.items.filter(function (x) { return x.id !== id; });
      saveState();
      return s;
    }

    function clear() {
      state = { items: [] };
      saveState();
      return state;
    }

    function subtotal() {
      var s = getState();
      var total = 0;
      for (var i = 0; i < s.items.length; i++) total += (s.items[i].line_total_cents || 0);
      return total;
    }

    function count() {
      var s = getState();
      var n = 0;
      for (var i = 0; i < s.items.length; i++) n += s.items[i].qty;
      return n;
    }

    return {
      getState: getState,
      current: current,
      add: add,
      setQty: setQty,
      remove: remove,
      clear: clear,
      subtotal: subtotal,
      count: count
    };
  })();

  window.shopToast = (function () {
    var toast = null;
    var timer = null;
    function getEl() {
      if (!toast) {
        toast = document.getElementById("shopToast");
      }
      return toast;
    }
    function show(msg, isError) {
      var t = getEl();
      if (!t) return;
      t.classList.remove("error");
      if (isError) t.classList.add("error");
      t.textContent = msg || "";
      t.classList.add("show");
      if (timer) clearTimeout(timer);
      timer = setTimeout(function () { t.classList.remove("show"); }, 3200);
    }
    return { show: show };
  })();

  function escHtml(s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" } [c];
    });
  }

  function escAttr(s) {
    return String(s == null ? "" : s).replace(/["']/g, function (c) {
      return { '"': "&quot;", "'": "&#39;" } [c];
    });
  }

  // Global helpers used by inline HTML.
  window.shopRenderEscHtml = escHtml;
  window.shopRenderEscAttr = escAttr;

  function attachQuickAddButtons() {
    var items = document.querySelectorAll("[data-shop-add]");
    for (var i = 0; i < items.length; i++) {
      (function (btn) {
        btn.addEventListener("click", function (e) {
          e.preventDefault();
          var id = btn.getAttribute("data-shop-add");
          if (!id) return;
          var qty = parseInt(btn.getAttribute("data-shop-qty"), 10);
          if (isNaN(qty) || qty < 1) qty = 1;
          var p = window.shopRender.byId(id);
          window.DireKeyShopCart.add(id, qty);
          window.shopRender.renderQtyBadge();
          window.shopRender.renderCartButton();
          var name = p && p.available ? p.name : id;
          window.shopToast.show("Added " + qty + " × " + name + ".");
        });
      })(items[i]);
    }
  }

  function attachCartButtons() {
    var openBtn = document.getElementById("cartOpenBtn");
    var drawer = document.getElementById("cartDrawer");
    var overlay = document.getElementById("cartOverlay");
    var closeBtn = document.getElementById("cartCloseBtn");

    function openDrawer() {
      if (!drawer || !overlay) return;
      drawer.hidden = false;
      overlay.hidden = false;
      document.body.style.overflow = "hidden";
      renderCartDrawer();
      window.shopRender.renderCartButton();
    }

    function closeDrawer() {
      if (!drawer || !overlay) return;
      drawer.hidden = true;
      overlay.hidden = true;
      document.body.style.overflow = "";
    }

    if (openBtn && drawer) {
      openBtn.addEventListener("click", function (e) {
        e.preventDefault();
        openDrawer();
      });
    }
    if (closeBtn && drawer) {
      closeBtn.addEventListener("click", closeDrawer);
    }
    if (overlay && drawer) {
      overlay.addEventListener("click", closeDrawer);
    }
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && drawer && !drawer.hidden) closeDrawer();
    });
  }

  window.shopRender.renderQtyBadge = function () {
    var badges = document.querySelectorAll("[data-shop-qty-badge]");
    for (var i = 0; i < badges.length; i++) {
      var id = badges[i].getAttribute("data-shop-qty-badge");
      var qty = 0;
      var s = window.DireKeyShopCart ? window.DireKeyShopCart.getState() : null;
      if (s) {
        for (var j = 0; j < s.items.length; j++) {
          if (s.items[j].id === id) { qty = s.items[j].qty; break; }
        }
      }
      badges[i].textContent = String(qty);
    }
  };

  window.shopRender.renderCartButton = function () {
    var btn = document.querySelector("[data-shop-cart]");
    if (!btn) return;
    var count = (window.DireKeyShopCart) ? window.DireKeyShopCart.count() : 0;
    var countEl = btn.querySelector(".cart-count");
    if (countEl) {
      if (count > 0) {
        countEl.setAttribute("aria-label", count + " items in cart");
        countEl.textContent = String(count);
        countEl.style.display = "";
      } else {
        countEl.removeAttribute("aria-label");
        countEl.textContent = "";
        countEl.style.display = "none";
      }
    }
    var label = btn.getAttribute("aria-label");
    if (label) {
      btn.setAttribute("aria-label", count > 0 ? "Cart, " + count + " items" : "Cart, empty");
    }
  };

  window.shopRender.renderCartList = function () {
    var list = document.getElementById("cartList");
    if (!list) return;
    var s = (window.DireKeyShopCart) ? window.DireKeyShopCart.current() : null;
    if (!s || !s.items || s.items.length === 0) {
      list.innerHTML = "";
      return;
    }
    list.innerHTML = s.items.map(function (it) {
      var p = window.shopRender.byId(it.id);
      var name = (p && p.available) ? p.name : (it.name || it.id);
      var priceCents = (p && p.available) ? p.price_cents : (it.price_cents || 0);
      var img = (p && p.image) ? p.image : (it.image || "");
      var line = priceCents * it.qty;
      var note = (p && p.available && p.notes) ? p.notes : "";
      return "<div class=\"cart-item\" data-shop-cart-item-id=\"" + escAttr(it.id) + "\">" +
        "<div class=\"cart-item-media\"><img src=\"" + escAttr(img) + "\" alt=\"\" loading=\"lazy\" onerror=\"this.parentElement.innerHTML='<span class=\\'image-fallback\\'>' + '" + escHtml(name.slice(0, 2)) + "' + '</span>'\"></div>" +
        "<div class=\"cart-item-body\">" +
          "<div class=\"cart-item-title\">" + escHtml(name) + "</div>" +
          (note ? "<div class=\"cart-item-note\">" + escHtml(note) + "</div>" : "") +
          "<div class=\"cart-item-line\">" + window.shopRender.fmtMoney(line) + "</div>" +
          "<div class=\"cart-item-controls\">" +
            "<div class=\"qty\" data-shop-qty-control=\"" + escAttr(it.id) + "\" data-shop-qty-action=\"set\" data-shop-qty-current=\"" + it.qty + "\">" +
              "<button type=\"button\" data-shop-qty-action=\"dec\" data-shop-qty-control=\"" + escAttr(it.id) + "\" data-shop-qty-current=\"" + it.qty + "\">−</button>" +
              "<input type=\"number\" min=\"1\" max=\"99\" step=\"1\" value=\"" + it.qty + "\" readonly aria-label=\"Quantity for " + escHtml(name) + "\">" +
              "<button type=\"button\" data-shop-qty-action=\"inc\" data-shop-qty-control=\"" + escAttr(it.id) + "\" data-shop-qty-current=\"" + it.qty + "\">+</button>" +
            "</div>" +
            "<button type=\"button\" class=\"btn btn-small btn-remove\" data-shop-qty-action=\"remove\" data-shop-qty-control=\"" + escAttr(it.id) + "\">Remove</button>" +
          "</div>" +
        "</div>" +
      "</div>";
    }).join("");
    attachQtyControls();
  };

  window.shopRender.renderCartDrawer = function () {
    var list = document.getElementById("cartDrawerList");
    var empty = document.getElementById("cartDrawerEmpty");
    var totalEl = document.getElementById("cartDrawerTotal");
    var amountEl = document.getElementById("cartDrawerAmount");
    var promotionEl = document.getElementById("cartDrawerPromotion");

    var s = (window.DireKeyShopCart) ? window.DireKeyShopCart.current() : null;
    if (!s || !s.items || s.items.length === 0) {
      if (list) list.innerHTML = "";
      if (empty) empty.hidden = false;
      if (totalEl) totalEl.textContent = window.shopRender.fmtMoney(0);
      if (amountEl) amountEl.textContent = window.shopRender.fmtMoney(0);
      if (promotionEl) promotionEl.textContent = "Add items from the product grid to start checkout.";
      return;
    }
    if (empty) empty.hidden = true;

    if (list) {
      list.innerHTML = s.items.map(function (it) {
        var p = window.shopRender.byId(it.id);
        var name = (p && p.available) ? p.name : (it.name || it.id);
        var priceCents = (p && p.available) ? p.price_cents : (it.price_cents || 0);
        var img = (p && p.image) ? p.image : (it.image || "");
        var line = priceCents * it.qty;
        var note = (p && p.available && p.notes) ? p.notes : "";
        return "<div class=\"cart-drawer-item\" data-shop-cart-item-id=\"" + escAttr(it.id) + "\">" +
          "<div class=\"cart-item-media\"><img src=\"" + escAttr(img) + "\" alt=\"\" loading=\"lazy\" onerror=\"this.parentElement.innerHTML='<span class=\\'image-fallback\\'>' + '" + escHtml(name.slice(0, 2)) + "' + '</span>'\"></div>" +
          "<div class=\"cart-item-body\">" +
            "<div class=\"cart-item-title\">" + escHtml(name) + "</div>" +
            (note ? "<div class=\"cart-item-note\">" + escHtml(note) + "</div>" : "") +
            "<div class=\"cart-item-line\">" + window.shopRender.fmtMoney(line) + "</div>" +
            "<div class=\"cart-item-controls\">" +
              "<div class=\"qty\" data-shop-qty-control=\"" + escAttr(it.id) + "\" data-shop-qty-action=\"set\" data-shop-qty-current=\"" + it.qty + "\">" +
                "<button type=\"button\" data-shop-qty-action=\"dec\" data-shop-qty-control=\"" + escAttr(it.id) + "\" data-shop-qty-current=\"" + it.qty + "\">−</button>" +
                "<input type=\"number\" min=\"1\" max=\"99\" step=\"1\" value=\"" + it.qty + "\" readonly aria-label=\"Quantity for " + escHtml(name) + "\">" +
                "<button type=\"button\" data-shop-qty-action=\"inc\" data-shop-qty-control=\"" + escAttr(it.id) + "\" data-shop-qty-current=\"" + it.qty + "\">+</button>" +
              "</div>" +
              "<button type=\"button\" class=\"btn btn-small\" data-shop-qty-action=\"remove\" data-shop-qty-control=\"" + escAttr(it.id) + "\">Remove</button>" +
            "</div>" +
          "</div>" +
        "</div>";
      }).join("");
      attachQtyControls();
    }

    var total = (window.DireKeyShopCart) ? window.DireKeyShopCart.subtotal() : 0;
    if (totalEl) totalEl.textContent = window.shopRender.fmtMoney(total);
    if (amountEl) amountEl.textContent = window.shopRender.fmtMoney(total);
    if (promotionEl) promotionEl.textContent = "Order requests are reviewed by the Dire Key team. We reply from the email on the order.";
  };

  function attachQtyControls() {
    var controls = document.querySelectorAll("[data-shop-qty-control]");
    for (var i = 0; i < controls.length; i++) {
      (function (ctrl) {
        var id = ctrl.getAttribute("data-shop-qty-control");
        var action = ctrl.getAttribute("data-shop-qty-action") || "set";
        ctrl.addEventListener("click", function (e) {
          e.preventDefault();
          if (action === "dec") {
            var cur = parseInt(ctrl.getAttribute("data-shop-qty-current"), 10);
            if (isNaN(cur) || cur <= 1) return;
            window.DireKeyShopCart.setQty(id, cur - 1);
          } else if (action === "inc") {
            var cur = parseInt(ctrl.getAttribute("data-shop-qty-current"), 10);
            if (isNaN(cur) || cur >= 99) return;
            window.DireKeyShopCart.setQty(id, cur + 1);
          } else if (action === "remove") {
            window.DireKeyShopCart.remove(id);
          }
          window.shopRender.renderCartDrawer();
          window.shopRender.renderCartButton();
          window.shopRender.renderCartList();
        });
      })(controls[i]);
    }
  }

  window.shopRender.attachQtyControls = attachQtyControls;

  window.addEventListener("DOMContentLoaded", function () {
    try { window.shopRender.fetchCatalog(); } catch (e) {}
    attachQuickAddButtons();
    attachCartButtons();
    window.shopRender.renderCartButton();
    window.shopRender.renderQtyBadge();
    window.shopRender.renderCartList();
    window.shopRender.renderCartDrawer();
    attachQtyControls();
  });

  if (document.readyState === "complete" || document.readyState === "interactive") {
    try { window.shopRender.fetchCatalog(); } catch (e) {}
    attachQuickAddButtons();
    attachCartButtons();
    window.shopRender.renderCartButton();
    window.shopRender.renderQtyBadge();
    window.shopRender.renderCartList();
    window.shopRender.renderCartDrawer();
    attachQtyControls();
  }
})();

// Mobile menu toggle for shop pages.
(function () {
  function ready(fn) {
    if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", fn);
    else fn();
  }
  ready(function () {
    var open = document.getElementById("mobileMenuOpen");
    var menu = document.getElementById("mobileMenu");
    var close = document.getElementById("mobileMenuClose");
    if (!open || !menu) return;
    function show() {
      menu.hidden = false;
      open.setAttribute("aria-expanded", "true");
      document.body.style.overflow = "hidden";
    }
    function hide() {
      menu.hidden = true;
      open.setAttribute("aria-expanded", "false");
      document.body.style.overflow = "";
    }
    open.addEventListener("click", function (e) { e.preventDefault(); show(); });
    if (close) close.addEventListener("click", hide);
    Array.prototype.forEach.call(menu.querySelectorAll("a"), function (a) {
      a.addEventListener("click", hide);
    });
  });
})();
