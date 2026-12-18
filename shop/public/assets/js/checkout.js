(function () {
  "use strict";

  var US_STATES = [
    ["AL", "Alabama"], ["AK", "Alaska"], ["AZ", "Arizona"], ["AR", "Arkansas"], ["CA", "California"],
    ["CO", "Colorado"], ["CT", "Connecticut"], ["DE", "Delaware"], ["DC", "District of Columbia"], ["FL", "Florida"],
    ["GA", "Georgia"], ["HI", "Hawaii"], ["ID", "Idaho"], ["IL", "Illinois"], ["IN", "Indiana"],
    ["IA", "Iowa"], ["KS", "Kansas"], ["KY", "Kentucky"], ["LA", "Louisiana"], ["ME", "Maine"],
    ["MD", "Maryland"], ["MA", "Massachusetts"], ["MI", "Michigan"], ["MN", "Minnesota"], ["MS", "Mississippi"],
    ["MO", "Missouri"], ["MT", "Montana"], ["NE", "Nebraska"], ["NV", "Nevada"], ["NH", "New Hampshire"],
    ["NJ", "New Jersey"], ["NM", "New Mexico"], ["NY", "New York"], ["NC", "North Carolina"], ["ND", "North Dakota"],
    ["OH", "Ohio"], ["OK", "Oklahoma"], ["OR", "Oregon"], ["PA", "Pennsylvania"], ["RI", "Rhode Island"],
    ["SC", "South Carolina"], ["SD", "South Dakota"], ["TN", "Tennessee"], ["TX", "Texas"], ["UT", "Utah"],
    ["VT", "Vermont"], ["VA", "Virginia"], ["WA", "Washington"], ["WV", "West Virginia"], ["WI", "Wisconsin"],
    ["WY", "Wyoming"]
  ];

  // US ZIP code ranges by state (5-digit ZIP, first 5 digits are compared as a number).
  var ZIP_RANGES = {
    AL: [[35000, 35299], [35400, 36999]], AK: [[99500, 99999]], AZ: [[85000, 85399], [85500, 85799], [85900, 86099], [86300, 86599]],
    AR: [[71600, 72999]], CA: [[90000, 90899], [91000, 92899], [93000, 96199]], CO: [[80000, 81699]],
    CT: [[6000, 6389], [6391, 6999]], DE: [[19700, 19999]], DC: [[20000, 20099], [20200, 20599], [56900, 56999]],
    FL: [[32000, 33999], [34100, 34999]], GA: [[30000, 31999], [39800, 39999]], HI: [[96701, 96798], [96800, 96899]],
    ID: [[83200, 83413], [83415, 83899]], IL: [[60000, 62099], [62200, 62999]], IN: [[46000, 47999]],
    IA: [[50000, 51699], [52000, 52899]], KS: [[66000, 66299], [66400, 67999]], KY: [[40000, 42799]],
    LA: [[70000, 71499]], ME: [[3900, 4999]], MD: [[20600, 21999]], MA: [[1000, 2799], [5500, 5599]],
    MI: [[48000, 49999]], MN: [[55000, 56799]], MS: [[38600, 39799]], MO: [[63000, 65899]], MT: [[59000, 59999]],
    NE: [[68000, 69399]], NV: [[88900, 89899]], NH: [[3000, 3899]], NJ: [[7000, 8999]],
    NM: [[87000, 88499]], NY: [[10000, 14999]], NC: [[27000, 28999]], ND: [[58000, 58899]], OH: [[43000, 45899]],
    OK: [[73000, 74999]], OR: [[97000, 97999]], PA: [[15000, 19699]], RI: [[2800, 2999]], SC: [[29000, 29999]],
    SD: [[57000, 57799]], TN: [[37000, 38599]], TX: [[75000, 79999], [88500, 88599]], UT: [[84000, 84799]],
    VT: [[5000, 5999]], VA: [[22000, 24699]], WA: [[98000, 99499]], WV: [[24700, 26899]], WI: [[53000, 54999]],
    WY: [[82000, 83199]]
  };

  var COUNTRY_ERROR = "We are sorry. Shipping is not available in your country right now. We currently ship only within the United States.";
  var STORAGE_LAST_ORDER = "direkey_shop_last_order";
  var STORAGE_THANKYOU_REF = "direkey_shop_thankyou_ref";
  var STORAGE_THANKYOU_EMAIL = "direkey_shop_thankyou_email";

  var catalogById = {};
  var cartItems = [];
  var submitBound = false;

  function $(id) { return document.getElementById(id); }

  function esc(s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }

  function money(cents) {
    return (Number(cents || 0) / 100).toFixed(2);
  }

  function populateStates() {
    var sel = $("state");
    if (!sel) return;
    if (sel.options.length <= 1) {
      US_STATES.forEach(function (s) {
        var opt = document.createElement("option");
        opt.value = s[0];
        opt.textContent = s[1] + " (" + s[0] + ")";
        sel.appendChild(opt);
      });
    }
  }

  function renderOrderTable() {
    var box = $("coOrderTable");
    if (!box) return;
    if (!cartItems.length) {
      box.innerHTML = '<div class="co-order-empty"><p><strong>Your cart is empty.</strong></p><p>Add a product before you enter your address.</p><a class="btn btn-red" href="/products">Browse products</a></div>';
      var btn = $("checkoutSubmit");
      if (btn) btn.disabled = true;
      return;
    }
    var total = 0;
    var rows = cartItems.map(function (it) {
      var p = catalogById[it.id] || {};
      var name = p.name || it.name || it.id;
      var price = p.price_cents != null ? p.price_cents : (it.price_cents || 0);
      var line = price * it.qty;
      total += line;
      var sku = p.sku || String(it.id).toUpperCase();
      var img = p.image || it.image || "";
      var sub = p.kicker || p.category || "";
      return '<div class="co-order-row">' +
        '<div class="co-order-desc">' +
          (img ? '<img src="' + esc(img) + '" alt="" loading="lazy">' : "") +
          '<div><div class="co-order-name">' + esc(name) + '</div>' +
          (sub ? '<div class="co-order-sub">' + esc(sub) + '</div>' : "") +
          '<div class="co-order-meta">SKU: ' + esc(sku) + ' · Qty: ' + it.qty + '</div></div>' +
        '</div>' +
        '<span class="co-order-sku">' + esc(sku) + '</span>' +
        '<span class="co-order-qty">×' + it.qty + '</span>' +
        '<span class="co-order-amount">$' + money(line) + '</span>' +
      '</div>';
    }).join("");
    box.innerHTML =
      '<div class="co-order-head"><span>Description</span><span>SKU</span><span>Qty</span><span class="co-order-amount">Amount</span></div>' +
      rows +
      '<div class="co-order-total"><span>Total</span><strong>$' + money(total) + ' USD</strong></div>';
  }

  function loadCart() {
    return fetch("/assets/data/products.json", { cache: "no-store" })
      .then(function (r) { return r.json(); })
      .then(function (cat) {
        (cat.products || []).forEach(function (p) { catalogById[p.id] = p; });
        var cart = window.DireKeyShopCart ? window.DireKeyShopCart.current() : null;
        cartItems = (cart && cart.items) || [];
        renderOrderTable();
      })
      .catch(function () {
        cartItems = [];
        var box = $("coOrderTable");
        if (box) box.innerHTML = '<div class="co-order-empty"><p><strong>The cart could not be loaded.</strong></p><p>Refresh the page or return to your cart.</p><a class="btn btn-red" href="/cart">Back to cart</a></div>';
        var btn = $("checkoutSubmit");
        if (btn) btn.disabled = true;
      });
  }

  function setFieldError(name, message) {
    var errEl = document.querySelector('[data-error-for="' + name + '"]');
    if (errEl) errEl.textContent = message || "";
    var input = document.querySelector('[name="' + name + '"]');
    if (input && input.classList) input.classList.toggle("is-invalid", !!message);
  }

  function clearAllErrors() {
    document.querySelectorAll("[data-error-for]").forEach(function (el) { el.textContent = ""; });
    document.querySelectorAll(".co-address-form .is-invalid").forEach(function (el) { el.classList.remove("is-invalid"); });
    var box = $("coErrorSummary");
    var list = $("coErrorList");
    if (list) list.innerHTML = "";
    if (box) box.hidden = true;
  }

  function showErrors(errors) {
    var box = $("coErrorSummary");
    var list = $("coErrorList");
    if (list) {
      list.innerHTML = errors.map(function (e) { return "<li>" + esc(e) + "</li>"; }).join("");
    }
    if (box) {
      box.hidden = false;
      try { box.scrollIntoView({ behavior: "smooth", block: "center" }); } catch (e) {}
    }
    var first = document.querySelector(".co-address-form .is-invalid");
    if (first && first.focus) { try { first.focus({ preventScroll: true }); } catch (e) { first.focus(); } }
  }

  function normalizePhone(value) {
    var digits = String(value || "").replace(/\D/g, "");
    if (digits.length === 11 && digits.charAt(0) === "1") digits = digits.slice(1);
    return digits;
  }

  function formatPhone(value) {
    var d = normalizePhone(value);
    if (d.length === 10) return "+1 (" + d.slice(0, 3) + ") " + d.slice(3, 6) + "-" + d.slice(6);
    return value;
  }

  function isValidEmail(v) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
  }

  function zipMatchesState(zip5, state) {
    var ranges = ZIP_RANGES[state];
    if (!ranges) return false;
    var n = parseInt(zip5, 10);
    for (var i = 0; i < ranges.length; i++) {
      if (n >= ranges[i][0] && n <= ranges[i][1]) return true;
    }
    return false;
  }

  function val(name) {
    var el = document.querySelector('[name="' + name + '"]');
    return el ? String(el.value || "").trim() : "";
  }

  function validate() {
    clearAllErrors();
    var errors = [];
    var add = function (field, msg) {
      setFieldError(field, msg);
      if (errors.indexOf(msg) === -1) errors.push(msg);
    };

    if (!cartItems.length) {
      showErrors(["Your cart is empty. Add a product before checkout."]);
      return null;
    }

    var firstName = val("first_name");
    var lastName = val("last_name");
    var email = val("email").toLowerCase();
    var phoneRaw = val("phone");
    var phone = normalizePhone(phoneRaw);
    var country = val("country");
    var state = val("state");
    var postalRaw = val("postal_code");
    var postal = postalRaw.toUpperCase().replace(/\s+/g, "");
    var address = val("address");
    var address2 = val("address2");
    var city = val("city");
    var company = val("company");
    var addressTypeEl = document.querySelector('input[name="address_type"]:checked');
    var addressType = addressTypeEl ? addressTypeEl.value : "residential";
    var agreeTerms = $("agreeTerms") ? $("agreeTerms").checked : false;
    var agreeCustoms = $("agreeCustoms") ? $("agreeCustoms").checked : false;

    if (!firstName || firstName.length < 2) add("first_name", "First Name must have a value.");
    if (!lastName || lastName.length < 2) add("last_name", "Last Name must have a value.");

    if (!country || country !== "US") {
      add("country", COUNTRY_ERROR);
    }

    if (!address || address.length < 4) add("address", "Street Address must have a value.");
    if (!city || city.length < 2) add("city", "City must have a value.");
    if (!state || !ZIP_RANGES[state]) add("state", "Province / State / Region must have a value.");

    if (!postalRaw) {
      add("postal_code", "Postal Code must have a value.");
    } else if (!/^\d{5}(-\d{4})?$/.test(postal)) {
      add("postal_code", "Postal Code must be a valid US ZIP code, for example 98201 or 98201.");
    } else if (state && ZIP_RANGES[state] && !zipMatchesState(postal.slice(0, 5), state)) {
      add("postal_code", "Postal Code does not match the selected state. Check the ZIP code and state.");
    }

    if (!email) add("email", "Email must have a value.");
    else if (!isValidEmail(email)) add("email", "Enter a valid email address.");

    if (!phoneRaw) {
      add("phone", "Phone Number (shipping only) must have a value.");
    } else if (!/^[2-9]\d{2}[2-9]\d{6}$/.test(phone)) {
      add("phone", "Enter a valid US phone number with 10 digits, for example (206) 555-0123.");
    }

    if (!agreeTerms) errors.push("You must agree to the Terms of Sale, Returns & Refunds Policy, and Warranty Policy.");
    if (!agreeCustoms) errors.push("You must accept responsibility for customs, duties, tariffs and local taxes.");

    if (errors.length) {
      showErrors(errors);
      if (!agreeTerms) { var t = $("agreeTerms"); if (t && t.parentElement) t.parentElement.style.outline = "2px solid #c62828"; }
      if (!agreeCustoms) { var c = $("agreeCustoms"); if (c && c.parentElement) c.parentElement.style.outline = "2px solid #c62828"; }
      return null;
    }

    return {
      items: cartItems.map(function (it) { return { id: it.id, qty: it.qty }; }),
      first_name: firstName,
      last_name: lastName,
      company: company,
      address_type: addressType,
      address: address,
      address2: address2,
      city: city,
      state: state,
      postal_code: postal,
      country: "US",
      email: email,
      phone: formatPhone(phoneRaw),
      agree_terms: agreeTerms ? 1 : 0,
      agree_customs: agreeCustoms ? 1 : 0
    };
  }

  function setLoading(btn, loading) {
    if (!btn) return;
    btn.disabled = loading;
    if (loading) {
      btn._label = btn.innerHTML;
      btn.innerHTML = "Placing order…";
    } else if (btn._label) {
      btn.innerHTML = btn._label;
      btn._label = undefined;
    }
  }

  function flash(msg, isError) {
    if (window.shopToast && window.shopToast.show) window.shopToast.show(msg, isError);
  }

  function submitOrder(e) {
    if (e) e.preventDefault();
    var payload = validate();
    if (!payload) return;
    var btn = $("checkoutSubmit");
    setLoading(btn, true);
    flash("Placing your order…");

    fetch("/api/leads", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    })
      .then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (data) {
          return { res: res, data: data };
        });
      })
      .then(function (out) {
        if (out.res.status !== 201) {
          var msg = (out.data && out.data.message) || "Your order could not be placed. Check the highlighted fields and try again.";
          if (out.data && out.data.error === "country_not_supported") setFieldError("country", msg);
          showErrors([msg]);
          setLoading(btn, false);
          return;
        }
        var d = out.data || {};
        try {
          window.localStorage.setItem(STORAGE_THANKYOU_REF, d.order_ref || "");
          window.localStorage.setItem(STORAGE_THANKYOU_EMAIL, payload.email || "");
          window.localStorage.removeItem(STORAGE_LAST_ORDER);
        } catch (err) {}
        if (window.DireKeyShopCart && window.DireKeyShopCart.clear) window.DireKeyShopCart.clear();
        window.location.href = "/thank-you?ref=" + encodeURIComponent(d.order_ref || "");
      })
      .catch(function () {
        showErrors(["Your order could not be placed. Check your connection and try again."]);
        setLoading(btn, false);
      });
  }

  function bind() {
    if (submitBound) return;
    submitBound = true;
    var form = $("checkoutForm");
    if (form) form.addEventListener("submit", submitOrder);

    var phoneEl = $("phone");
    if (phoneEl) {
      phoneEl.addEventListener("blur", function () {
        var formatted = formatPhone(phoneEl.value);
        if (formatted !== phoneEl.value) phoneEl.value = formatted;
      });
    }

    var countryEl = $("country");
    if (countryEl) {
      countryEl.addEventListener("change", function () {
        if (countryEl.value !== "US") {
          setFieldError("country", COUNTRY_ERROR);
        } else {
          setFieldError("country", "");
        }
      });
    }

    var postalEl = $("postalCode");
    if (postalEl) {
      postalEl.addEventListener("input", function () {
        postalEl.value = postalEl.value.replace(/[^\d-]/g, "").slice(0, 10);
        if (countryEl && countryEl.value !== "US") {
          countryEl.value = "US";
          setFieldError("country", "");
        }
      });
    }

    var fields = form ? form.querySelectorAll("input, select") : [];
    for (var i = 0; i < fields.length; i++) {
      (function (el) {
        var evt = el.type === "checkbox" || el.tagName === "SELECT" ? "change" : "input";
        el.addEventListener(evt, function () {
          if (el.name === "address_type") return;
          if (el.name === "country" && el.value !== "US") return;
          setFieldError(el.name, "");
          if (el.type === "checkbox" && el.parentElement) el.parentElement.style.outline = "";
        });
      })(fields[i]);
    }
  }

  function init() {
    populateStates();
    bind();
    loadCart();
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init);
  else init();

  window.DireKeyShopCheckout = { validate: validate, submit: submitOrder };
})();
