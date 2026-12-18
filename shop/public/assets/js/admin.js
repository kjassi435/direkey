(function () {
  "use strict";

  var STORAGE_KEY = "direkey_shop_admin_v1";
  var state = { user: null, leads: [], messages: [] };

  function api(path, opts) {
    opts = opts || {};
    var body = opts.body;
    if (body && typeof body === "object" && body !== null) body = JSON.stringify(body);
    return fetch(path, {
      method: opts.method || "GET",
      headers: { "Content-Type": "application/json" },
      body: body,
      credentials: "same-origin"
    });
  }

  function esc(s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }
  function money(cents) {
    if (cents == null || isNaN(cents)) return "0.00";
    return (cents / 100).toFixed(2);
  }
  function flash(msg, isError) {
    var toast = document.getElementById("shopToast");
    if (!toast) return;
    toast.classList.remove("error");
    if (isError) toast.classList.add("error");
    toast.textContent = msg || "";
    toast.classList.add("show");
    clearTimeout(toast._t);
    toast._t = setTimeout(function () { toast.classList.remove("show"); }, 3000);
  }
  function fmtDateShort(iso) {
    if (!iso) return "—";
    var d = new Date(iso);
    if (isNaN(d.getTime())) return String(iso);
    return d.toLocaleDateString(undefined, { year: "numeric", month: "short", day: "numeric" }) + " " + d.toLocaleTimeString(undefined, { hour: "2-digit", minute: "2-digit" });
  }

  function setView() {
    var login = document.getElementById("adminLogin");
    var dash = document.getElementById("adminDashboard");
    var logout = document.getElementById("adminLogout");
    var user = document.getElementById("adminUser");
    if (state.user) {
      if (login) login.hidden = true;
      if (dash) dash.hidden = false;
      if (logout) logout.hidden = false;
      if (user) user.textContent = state.user;
    } else {
      if (login) login.hidden = false;
      if (dash) dash.hidden = true;
      if (logout) logout.hidden = true;
      if (user) user.textContent = "";
    }
  }

  function saveUser(username) {
    state.user = username || null;
    try {
      if (state.user) localStorage.setItem(STORAGE_KEY, JSON.stringify({ username: state.user }));
      else localStorage.removeItem(STORAGE_KEY);
    } catch (e) {}
    setView();
  }

  function parseItems(l) {
    try {
      var items = JSON.parse(l.items_json || "[]");
      if (!items.length) return "—";
      return items.map(function (it) { return (it.qty || 1) + "x " + (it.name || it.id || "item"); }).join(", ");
    } catch (e) {
      return "—";
    }
  }

  function renderLeads() {
    var q = (document.getElementById("adminSearch") && document.getElementById("adminSearch").value || "").trim().toLowerCase();
    var leads = state.leads.filter(function (l) {
      if (!q) return true;
      var hay = [l.order_ref, l.name, l.first_name, l.last_name, l.company, l.email, l.phone, l.country, l.state, l.city, l.address, l.address2, l.postal_code, l.tax_number, l.address_type, l.notes, parseItems(l)].join(" ").toLowerCase();
      return hay.indexOf(q) !== -1;
    });

    var tbody = document.getElementById("adminTableBody");
    var list = document.getElementById("adminList");
    var empty = document.getElementById("adminEmpty");
    var tableWrap = document.getElementById("adminTableWrap");
    var listWrap = document.getElementById("adminListWrap");

    var total = state.leads.length;
    var newCount = 0;
    var value = 0;
    state.leads.forEach(function (l) {
      if ((l.status || "new") === "new") newCount++;
      value += Number(l.subtotal_cents) || 0;
    });
    var sTotal = document.getElementById("adminStatTotal");
    var sNew = document.getElementById("adminStatNew");
    var sValue = document.getElementById("adminStatValue");
    if (sTotal) sTotal.textContent = String(total);
    if (sNew) sNew.textContent = String(newCount);
    if (sValue) sValue.textContent = money(value) + " USD";

    if (!leads.length) {
      if (tbody) tbody.innerHTML = "";
      if (list) list.innerHTML = "";
      if (empty) {
        empty.hidden = false;
        empty.querySelector("h3").textContent = total ? "No matching requests" : "No order requests yet";
      }
      if (tableWrap) tableWrap.hidden = true;
      if (listWrap) listWrap.hidden = true;
      return;
    }
    if (empty) empty.hidden = true;

    if (tbody) {
      tbody.innerHTML = leads.map(function (l) {
        var fullName = l.name || ((l.first_name || "") + " " + (l.last_name || "")).trim();
        var addr = l.address || "";
        if (l.address2) addr += ", " + l.address2;
        if (l.address_type === "business") addr += " (Business)";
        return "<tr>" +
          '<td class="mono"><span class="ref">' + esc(l.order_ref) + '</span></td>' +
          "<td>" + esc(fmtDateShort(l.created_at)) + "</td>" +
          "<td>" + esc(fullName) + "</td>" +
          "<td>" + esc(l.company || "—") + "</td>" +
          "<td>" + esc(l.email) + "</td>" +
          "<td>" + esc(l.phone || "") + "</td>" +
          "<td>" + esc(addr) + "</td>" +
          "<td>" + esc(l.city || "") + "</td>" +
          "<td>" + esc(l.state || "") + "</td>" +
          "<td class=\"mono\">" + esc(l.postal_code || "") + "</td>" +
          "<td>" + esc(l.country || "") + "</td>" +
          '<td class="mono">' + money(l.subtotal_cents) + " USD</td>" +
          '<td><span class="admin-status ' + esc(l.status || "new") + '">' + esc(l.status || "new") + "</span></td>" +
        "</tr>";
      }).join("");
      if (tableWrap) tableWrap.hidden = false;
    }

    if (list) {
      list.innerHTML = leads.map(function (l) {
        return '<div class="admin-lead-card">' +
          '<div class="lead-head"><span class="lead-customer">' + esc(l.name) + '</span><span class="lead-ref">' + esc(l.order_ref) + "</span></div>" +
          '<div class="lead-email">' + esc(l.email) + (l.phone ? " · " + esc(l.phone) : "") + "</div>" +
          '<div class="lead-email">' + esc([l.company, l.address, l.address2, l.city, l.state, l.postal_code, l.country].filter(Boolean).join(", ")) + "</div>" +
          '<div class="lead-items">' + esc(parseItems(l)) + "</div>" +
          (l.notes ? '<div class="lead-notes">' + esc(l.notes) + "</div>" : "") +
          '<div class="lead-footer"><span class="lead-total">' + money(l.subtotal_cents) + ' USD</span><span class="lead-date">' + esc(fmtDateShort(l.created_at)) + "</span></div>" +
        "</div>";
      }).join("");
      if (listWrap) listWrap.hidden = false;
    }
  }

  function renderMessages() {
    var list = document.getElementById("adminMessageList");
    var wrap = document.getElementById("adminMessagesWrap");
    var empty = document.getElementById("adminMessagesEmpty");
    if (!list) return;
    if (!state.messages.length) {
      list.innerHTML = "";
      if (wrap) wrap.hidden = true;
      if (empty) empty.hidden = false;
      return;
    }
    if (empty) empty.hidden = true;
    if (wrap) wrap.hidden = false;
    list.innerHTML = state.messages.map(function (m) {
      return '<div class="admin-lead-card">' +
        '<div class="lead-head"><span class="lead-customer">' + esc(m.name || "") + '</span><span class="lead-ref">' + esc(m.message_ref || "") + " · " + esc(m.topic || "other") + '</span></div>' +
        '<div class="lead-email">' + esc(m.email || "") + '</div>' +
        '<div class="lead-notes">' + esc(m.message || "") + '</div>' +
        '<div class="lead-footer"><span class="lead-ref">' + esc(m.status || "new") + '</span><span class="lead-date">' + esc(fmtDateShort(m.created_at)) + '</span></div>' +
      "</div>";
    }).join("");
  }

  function loadMessages() {
    return api("/api/contact").then(function (res) {
      if (!res.ok) return null;
      return res.json();
    }).then(function (data) {
      if (!data) return;
      state.messages = data.messages || [];
      renderMessages();
      var fresh = document.getElementById("adminMessagesFreshness");
      if (fresh) fresh.textContent = state.messages.length + " messages";
    }).catch(function () {});
  }

  function loadLeads() {
    var fresh = document.getElementById("adminFreshness");
    return api("/api/leads").then(function (res) {
      if (res.status === 401) {
        saveUser(null);
        flash("Session expired. Sign in again.", true);
        return null;
      }
      if (!res.ok) throw new Error(res.status + " " + (res.statusText || ""));
      return res.json();
    }).then(function (data) {
      if (!data) return;
      state.leads = data.leads || [];
      renderLeads();
      loadMessages();
      if (fresh) fresh.textContent = "Loaded " + fmtDateShort(new Date().toISOString()) + " · " + state.leads.length + " entries";
    }).catch(function (err) {
      flash("Could not load order requests: " + err.message, true);
    });
  }

  function login() {
    var userEl = document.getElementById("adminUsername");
    var passEl = document.getElementById("adminPassword");
    var errEl = document.getElementById("adminLoginError");
    var user = userEl ? userEl.value.trim() : "";
    var pass = passEl ? passEl.value : "";
    if (errEl) errEl.textContent = "";
    if (!user) { if (errEl) errEl.textContent = "Enter the admin username."; return; }
    if (!pass) { if (errEl) errEl.textContent = "Enter the admin password."; return; }
    var btn = document.getElementById("adminLoginSubmit");
    if (btn) btn.disabled = true;
    api("/api/admin/login", { method: "POST", body: { username: user, password: pass } })
      .then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (data) {
          if (!res.ok) {
            var msg = (data && data.message) || "Username or password was not accepted.";
            throw new Error(msg);
          }
          return data;
        });
      })
      .then(function (data) {
        if (passEl) passEl.value = "";
        saveUser((data && data.username) || user);
        state.leads = [];
        state.messages = [];
        renderLeads();
        renderMessages();
        flash("Signed in.");
        return loadLeads();
      })
      .catch(function (err) {
        if (errEl) errEl.textContent = err.message || "Could not sign in.";
        flash("Sign-in failed.", true);
      })
      .then(function () { if (btn) btn.disabled = false; });
  }

  function logout() {
    api("/api/admin/logout", { method: "POST" }).then(function () {
      state.leads = [];
      saveUser(null);
      renderLeads();
      flash("Signed out.");
    }).catch(function () {
      state.leads = [];
      saveUser(null);
      renderLeads();
    });
  }

  function downloadCsv() {
    if (!state.leads.length) { flash("No order requests to export.", true); return; }
    var rows = [["Order ref", "Date", "First name", "Last name", "Company", "Address type", "Email", "Phone", "Address", "Address line 2", "City", "State", "ZIP", "Country", "Tax number", "Items", "Total", "Terms accepted", "Customs accepted", "Status"]];
    state.leads.forEach(function (l) {
      rows.push([l.order_ref, l.created_at, l.first_name || "", l.last_name || "", l.company || "", l.address_type || "", l.email, l.phone || "", l.address || "", l.address2 || "", l.city || "", l.state || "", l.postal_code || "", l.country || "", l.tax_number || "", parseItems(l), money(l.subtotal_cents), l.agree_terms ? "yes" : "no", l.agree_customs ? "yes" : "no", l.status || ""]);
    });
    var csv = rows.map(function (r) {
      return r.map(function (c) { return '"' + String(c == null ? "" : c).replace(/"/g, '""') + '"'; }).join(",");
    }).join("\n");
    var blob = new Blob([csv], { type: "text/csv;charset=utf-8" });
    var url = URL.createObjectURL(blob);
    var a = document.createElement("a");
    a.href = url;
    a.download = "direkey-shop-leads-" + new Date().toISOString().slice(0, 10) + ".csv";
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
    flash("CSV export ready.");
  }

  function init() {
    setView();

    var loginBtn = document.getElementById("adminLoginSubmit");
    if (loginBtn) loginBtn.addEventListener("click", login);
    var passEl = document.getElementById("adminPassword");
    if (passEl) passEl.addEventListener("keydown", function (e) { if (e.key === "Enter") login(); });

    var logoutBtn = document.getElementById("adminLogout");
    if (logoutBtn) logoutBtn.addEventListener("click", logout);

    var reloadBtn = document.getElementById("adminReload");
    if (reloadBtn) reloadBtn.addEventListener("click", function () { loadLeads(); loadMessages(); });

    var csvBtn = document.getElementById("adminDownloadCSV");
    if (csvBtn) csvBtn.addEventListener("click", downloadCsv);

    var search = document.getElementById("adminSearch");
    if (search) search.addEventListener("input", renderLeads);

    var clearBtn = document.getElementById("adminClear");
    if (clearBtn) clearBtn.addEventListener("click", function () {
      if (!confirm("Clear the on-screen list? Records stay in the database and appear again after Reload.")) return;
      state.leads = [];
      renderLeads();
      flash("View cleared. Press Reload to fetch again.");
    });

    // Ask the server who we are (cookie session).
    api("/api/admin/me").then(function (res) { return res.json(); }).then(function (data) {
      if (data && data.authenticated) {
        saveUser(data.username || "admin");
        loadLeads();
      } else {
        saveUser(null);
      }
    }).catch(function () {
      saveUser(null);
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
