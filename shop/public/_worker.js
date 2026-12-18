/**
 * Dire Key shop — Pages Worker (_worker.js, advanced mode).
 * Handles the JSON API under /api/* and serves the static storefront through env.ASSETS.
 * Data: Cloudflare D1 (binding DB). Admin auth: signed cookie, credentials from env.
 */

const SESSION_VERSION = 1;
const COOKIE_NAME = "dk_admin";
const MAX_BODY_BYTES = 16 * 1024;
const LOGIN_MAX_FAILURES = 8;
const LOGIN_WINDOW_MS = 15 * 60 * 1000;
const ORDER_LOOKUP_MAX = 40;
const ORDER_LOOKUP_WINDOW_MS = 10 * 60 * 1000;
const loginAttempts = new Map();
const orderLookups = new Map();
const contactRequests = new Map();

const US_STATES = {
  AL: "Alabama", AK: "Alaska", AZ: "Arizona", AR: "Arkansas", CA: "California", CO: "Colorado",
  CT: "Connecticut", DE: "Delaware", DC: "District of Columbia", FL: "Florida", GA: "Georgia",
  HI: "Hawaii", ID: "Idaho", IL: "Illinois", IN: "Indiana", IA: "Iowa", KS: "Kansas", KY: "Kentucky",
  LA: "Louisiana", ME: "Maine", MD: "Maryland", MA: "Massachusetts", MI: "Michigan", MN: "Minnesota",
  MS: "Mississippi", MO: "Missouri", MT: "Montana", NE: "Nebraska", NV: "Nevada", NH: "New Hampshire",
  NJ: "New Jersey", NM: "New Mexico", NY: "New York", NC: "North Carolina", ND: "North Dakota",
  OH: "Ohio", OK: "Oklahoma", OR: "Oregon", PA: "Pennsylvania", RI: "Rhode Island",
  SC: "South Carolina", SD: "South Dakota", TN: "Tennessee", TX: "Texas", UT: "Utah", VT: "Vermont",
  VA: "Virginia", WA: "Washington", WV: "West Virginia", WI: "Wisconsin", WY: "Wyoming"
};

const ZIP_RANGES = {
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

const COUNTRY_ERROR = "We are sorry. Shipping is not available in your country right now. We currently ship only within the United States.";

function jsonResponse(code, body, extraHeaders) {
  const h = new Headers(extraHeaders || {});
  h.set("Content-Type", "application/json");
  h.set("Cache-Control", "no-store");
  h.set("X-Content-Type-Options", "nosniff");
  h.set("Referrer-Policy", "no-referrer");
  h.set("X-Frame-Options", "DENY");
  h.set("Content-Security-Policy", "default-src 'none'; frame-ancestors 'none'");
  return new Response(JSON.stringify(body), { status: code, headers: h });
}

function bytesToB64(bytes) {
  let s = "";
  for (let i = 0; i < bytes.length; i++) s += String.fromCharCode(bytes[i]);
  return btoa(s);
}

function hexToBytes(hex) {
  const value = String(hex || "").trim();
  if (!/^[0-9a-f]+$/i.test(value) || value.length % 2 !== 0) return null;
  const out = new Uint8Array(value.length / 2);
  for (let i = 0; i < out.length; i++) out[i] = parseInt(value.slice(i * 2, i * 2 + 2), 16);
  return out;
}

function timingSafeEqualBytes(a, b) {
  if (!a || !b || a.length !== b.length) return false;
  let diff = 0;
  for (let i = 0; i < a.length; i++) diff |= a[i] ^ b[i];
  return diff === 0;
}

function timingSafeEqualStr(a, b) {
  const ae = new TextEncoder().encode(String(a == null ? "" : a));
  const be = new TextEncoder().encode(String(b == null ? "" : b));
  return timingSafeEqualBytes(ae, be);
}

async function verifyPassword(password, storedHash) {
  const parts = String(storedHash || "").trim().split(":");
  if (parts.length !== 4 || parts[0] !== "pbkdf2_sha256") return false;
  const iterations = parseInt(parts[1], 10);
  if (!Number.isFinite(iterations) || iterations < 100000 || iterations > 2000000) return false;
  const salt = hexToBytes(parts[2]);
  const expected = hexToBytes(parts[3]);
  if (!salt || !expected || expected.length !== 32) return false;
  try {
    const keyMaterial = await crypto.subtle.importKey("raw", new TextEncoder().encode(String(password)), "PBKDF2", false, ["deriveBits"]);
    const bits = await crypto.subtle.deriveBits({ name: "PBKDF2", salt, iterations, hash: "SHA-256" }, keyMaterial, 256);
    return timingSafeEqualBytes(new Uint8Array(bits), expected);
  } catch (e) {
    return false;
  }
}

function envReady(env) {
  return !!(env && env.ADMIN_USERNAME && env.ADMIN_PASSWORD_HASH && env.SESSION_SECRET);
}

function clientIp(request) {
  return request.headers.get("CF-Connecting-IP") || request.headers.get("X-Forwarded-For") || "unknown";
}

function originAllowed(request, url) {
  const origin = request.headers.get("Origin");
  if (!origin) return true;
  try {
    return new URL(origin).host === url.host;
  } catch (e) {
    return false;
  }
}

// The main site (direkey.world) may post to the public contact endpoint only.
function isContactOrigin(origin) {
  return /^https:\/\/(www\.)?direkey\.world$/i.test(String(origin || ""));
}

function contactCorsHeaders(request, url, crossAllowed) {
  if (!crossAllowed) return {};
  const origin = request.headers.get("Origin") || "";
  return {
    "Access-Control-Allow-Origin": origin,
    "Vary": "Origin"
  };
}

function overLimit(map, key, max, windowMs) {
  const now = Date.now();
  const rec = map.get(key);
  if (!rec || now - rec.first > windowMs) {
    map.set(key, { count: 1, first: now });
    return false;
  }
  rec.count++;
  if (map.size > 5000) {
    for (const [k, v] of map) {
      if (now - v.first > windowMs) map.delete(k);
    }
  }
  return rec.count > max;
}

async function hitRateLimit(env, map, bucket, max, windowMs) {
  let limited = overLimit(map, bucket, max, windowMs);
  if (env && env.DB) {
    const now = Date.now();
    try {
      const row = await env.DB.prepare("SELECT hits, first_at FROM rate_limits WHERE bucket = ?").bind(bucket).first();
      if (row && now - row.first_at <= windowMs) {
        if (row.hits >= max) {
          limited = true;
        } else {
          await env.DB.prepare("UPDATE rate_limits SET hits = hits + 1 WHERE bucket = ?").bind(bucket).run();
        }
      } else {
        await env.DB.prepare(
          "INSERT INTO rate_limits (bucket, hits, first_at) VALUES (?, 1, ?) ON CONFLICT(bucket) DO UPDATE SET hits = 1, first_at = excluded.first_at"
        ).bind(bucket, now).run();
      }
    } catch (e) {
      // D1 unavailable: the in-memory limit still applies for this isolate.
    }
  }
  return limited;
}

async function resetRateLimit(env, map, bucket) {
  map.delete(bucket);
  if (env && env.DB) {
    try {
      await env.DB.prepare("DELETE FROM rate_limits WHERE bucket = ?").bind(bucket).run();
    } catch (e) {
      // ignore
    }
  }
}

async function hmacKey(secret) {
  return crypto.subtle.importKey("raw", new TextEncoder().encode(secret), { name: "HMAC", hash: "SHA-256" }, false, ["sign", "verify"]);
}

async function signSession(env, username) {
  const secret = env.SESSION_SECRET;
  const payload = {
    v: SESSION_VERSION,
    sub: username || "admin",
    iat: Math.floor(Date.now() / 1000),
    exp: Math.floor(Date.now() / 1000) + 43200
  };
  const encoded = btoa(JSON.stringify(payload));
  const key = await hmacKey(secret);
  const sig = await crypto.subtle.sign("HMAC", key, new TextEncoder().encode(encoded));
  const sigB64 = btoa(String.fromCharCode(...new Uint8Array(sig)));
  return `${encoded}.${sigB64}`;
}

async function verifySession(env, token) {
  if (!token || !envReady(env)) return null;
  const parts = token.split(".");
  if (parts.length !== 2) return null;
  const [encoded, sigB64] = parts;
  try {
    const key = await hmacKey(env.SESSION_SECRET);
    const sigBytes = Uint8Array.from(atob(sigB64), (c) => c.charCodeAt(0));
    const verified = await crypto.subtle.verify("HMAC", key, sigBytes, new TextEncoder().encode(encoded));
    if (!verified) return null;
    const payload = JSON.parse(atob(encoded));
    if (payload.v !== SESSION_VERSION) return null;
    if (payload.exp < Math.floor(Date.now() / 1000)) return null;
    if (payload.sub !== env.ADMIN_USERNAME) return null;
    return payload.sub;
  } catch (e) {
    return null;
  }
}

function readCookie(request, name) {
  const header = (request.headers.get("Cookie") || "").trim();
  const match = header.match(new RegExp("(^|;\\s*)" + name + "=([^;]+)"));
  return match ? match[2] : null;
}

function isSecureRequest(url) {
  return url.protocol === "https:" && url.hostname !== "localhost" && url.hostname !== "127.0.0.1";
}

function cookieString(url, value, maxAge) {
  const parts = [
    `${COOKIE_NAME}=${value}`,
    "Path=/",
    "HttpOnly",
    "SameSite=Strict",
    `Max-Age=${maxAge}`
  ];
  if (isSecureRequest(url)) parts.push("Secure");
  return parts.join("; ");
}

async function validateSession(request, env) {
  const token = readCookie(request, COOKIE_NAME);
  const username = await verifySession(env, token);
  if (!username) return { ok: false, username: null };
  return { ok: true, username };
}

function productById(catalog, id) {
  if (!catalog || !Array.isArray(catalog.products)) return null;
  return catalog.products.find((p) => p && p.id === id) || null;
}

function validateItems(items, catalog) {
  if (!Array.isArray(items) || items.length === 0) {
    return { error: "Your cart is empty. Add a product before checkout." };
  }
  const seen = new Set();
  const out = [];
  let totalCents = 0;
  for (const it of items) {
    if (!it || typeof it.id !== "string" || !it.id) return { error: "Each item needs an id." };
    if (seen.has(it.id)) return { error: `Duplicate item id: ${it.id}.` };
    seen.add(it.id);
    const p = productById(catalog, it.id);
    if (!p || !p.available || p.price_cents == null) {
      return { error: `Item not available for purchase: ${it.id}.` };
    }
    const qty = Math.max(1, Math.min(99, Math.floor(Number(it.qty)) || 1));
    totalCents += p.price_cents * qty;
    out.push({
      id: it.id,
      name: p.name || it.name || it.id,
      sku: p.sku || it.id.toUpperCase(),
      qty,
      price_cents: p.price_cents,
      line_total_cents: p.price_cents * qty,
      image: p.image || ""
    });
  }
  if (totalCents <= 0) return { error: "Order total must be greater than zero." };
  return { items: out, totalCents };
}

function generateOrderRef() {
  const day = new Date().toISOString().slice(0, 10).replace(/-/g, "");
  const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
  const random = new Uint32Array(4);
  crypto.getRandomValues(random);
  let suffix = "";
  for (let i = 0; i < 4; i++) suffix += chars[random[i] % chars.length];
  return `DK-${day}-${suffix}`;
}

async function readJsonBody(request) {
  const declared = Number(request.headers.get("content-length") || 0);
  if (Number.isFinite(declared) && declared > MAX_BODY_BYTES) return { error: "too_large" };
  let text;
  try {
    text = await request.text();
  } catch (e) {
    return { error: "bad_request" };
  }
  if (new TextEncoder().encode(text).length > MAX_BODY_BYTES) return { error: "too_large" };
  if (!text) return { data: {} };
  try {
    const data = JSON.parse(text);
    if (!data || typeof data !== "object" || Array.isArray(data)) return { error: "bad_request" };
    return { data };
  } catch (e) {
    return { error: "bad_request" };
  }
}

async function getCatalog(env, origin) {
  try {
    if (env.ASSETS) {
      const resp = await env.ASSETS.fetch(new Request(new URL("/assets/data/products.json", origin), { method: "GET" }));
      if (resp.ok) return await resp.json();
    }
  } catch (e) {
    // fall through
  }
  return { currency: "USD", products: [] };
}

function normalizePhone(value) {
  let digits = String(value || "").replace(/\D/g, "");
  if (digits.length === 11 && digits.charAt(0) === "1") digits = digits.slice(1);
  return digits;
}

function formatUsPhone(digits) {
  return `+1 (${digits.slice(0, 3)}) ${digits.slice(3, 6)}-${digits.slice(6)}`;
}

function zipMatchesState(zip5, state) {
  const ranges = ZIP_RANGES[state];
  if (!ranges) return false;
  const n = parseInt(zip5, 10);
  return ranges.some(([lo, hi]) => n >= lo && n <= hi);
}

function mapLead(row) {
  return {
    id: row.id,
    order_ref: row.order_ref,
    created_at: row.created_at,
    first_name: row.first_name || "",
    last_name: row.last_name || "",
    name: row.name,
    company: row.company || "",
    address_type: row.address_type || "residential",
    email: row.email,
    phone: row.phone || "",
    country: row.country || "",
    state: row.state || "",
    city: row.city || "",
    address: row.address || "",
    address2: row.address2 || "",
    postal_code: row.postal_code || "",
    tax_number: row.tax_number || "",
    notes: row.notes || "",
    items_json: row.items_json || "[]",
    subtotal_cents: row.subtotal_cents,
    currency: row.currency || "USD",
    status: row.status || "new",
    source: row.source || "shop",
    agree_terms: row.agree_terms || 0,
    agree_customs: row.agree_customs || 0,
    ip_country: row.ip_country || "",
    user_agent: row.user_agent || ""
  };
}

function maskEmail(email) {
  const value = String(email || "").trim();
  const at = value.indexOf("@");
  if (at < 1) return "***";
  return value.slice(0, 1) + "***@" + value.slice(at + 1);
}

function maskName(row) {
  const first = String(row.first_name || "").trim();
  const last = String(row.last_name || "").trim();
  if (first || last) return (first + (last ? " " + last.slice(0, 1) + "." : "")).trim();
  return "***";
}

function publicOrder(row) {
  let items = [];
  try { items = JSON.parse(row.items_json || "[]"); } catch (e) { items = []; }
  return {
    order_ref: row.order_ref,
    created_at: row.created_at,
    name: maskName(row),
    email: maskEmail(row.email),
    country: row.country || "United States",
    state: row.state || "",
    city: row.city || "",
    postal_code: row.postal_code || "",
    items,
    total_cents: row.subtotal_cents,
    currency: row.currency || "USD",
    status: row.status || "new"
  };
}

async function handleApi(request, env, url) {
  const path = url.pathname;
  const method = request.method;

  if (method === "OPTIONS") {
    const origin = request.headers.get("Origin") || "";
    const crossAllowed = path === "/api/contact" && isContactOrigin(origin);
    return new Response(null, {
      status: 204,
      headers: {
        "Access-Control-Allow-Origin": crossAllowed ? origin : url.origin,
        "Access-Control-Allow-Methods": "GET, POST, OPTIONS",
        "Access-Control-Allow-Headers": "Content-Type",
        "Vary": "Origin",
        "Cache-Control": "no-store"
      }
    });
  }

  // ---- Public contact form (main site) ----
  if (path === "/api/contact" && method === "POST") {
    const crossAllowed = isContactOrigin(request.headers.get("Origin") || "");
    const cors = contactCorsHeaders(request, url, crossAllowed);
    const origin = request.headers.get("Origin") || "";
    if (origin && !originAllowed(request, url) && !crossAllowed) {
      return jsonResponse(403, { error: "forbidden_origin", message: "Request origin was not accepted." }, cors);
    }
    const parsed = await readJsonBody(request);
    if (parsed.error === "too_large") return jsonResponse(413, { error: "too_large", message: "Message is too long." }, cors);
    if (parsed.error) return jsonResponse(400, { error: "bad_request", message: "Message must be JSON." }, cors);
    if (await hitRateLimit(env, contactRequests, "contact:" + clientIp(request), 10, 10 * 60 * 1000)) {
      return jsonResponse(429, { error: "rate_limited", message: "Too many messages. Try again later." }, cors);
    }
    const body = parsed.data || {};
    if (body.website && String(body.website).trim()) {
      return jsonResponse(201, { ok: true, message_ref: "MSG-DUMMY" }, cors);
    }
    const clean = (v, max) => String(v == null ? "" : v).trim().slice(0, max);
    const name = clean(body.name, 100);
    const email = clean(body.email, 254).toLowerCase();
    const topics = ["support", "orders", "privacy", "security", "press", "other"];
    const topicRaw = clean(body.topic, 20).toLowerCase();
    const topic = topics.includes(topicRaw) ? topicRaw : "other";
    const message = clean(body.message, 4000);
    if (name.length < 2) return jsonResponse(400, { error: "invalid_name", message: "Please enter your name." }, cors);
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
      return jsonResponse(400, { error: "invalid_email", message: "Please enter a valid email address." }, cors);
    }
    if (message.length < 10) return jsonResponse(400, { error: "invalid_message", message: "Please write a message of at least 10 characters." }, cors);
    if (!env.DB) return jsonResponse(503, { error: "db_unavailable", message: "The message database is not connected yet." }, cors);
    const created_at = new Date().toISOString();
    const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    const rnd = new Uint32Array(4);
    crypto.getRandomValues(rnd);
    let suffix = "";
    for (let i = 0; i < 4; i++) suffix += chars[rnd[i] % chars.length];
    const message_ref = "MSG-" + created_at.slice(0, 10).replace(/-/g, "") + "-" + suffix;
    try {
      await env.DB.prepare(
        "INSERT INTO contact_messages (message_ref, created_at, name, email, topic, message, status) VALUES (?, ?, ?, ?, ?, ?, 'new')"
      ).bind(message_ref, created_at, name, email, topic, message).run();
      return jsonResponse(201, { ok: true, message_ref }, cors);
    } catch (e) {
      return jsonResponse(500, { error: "save_failed", message: "We could not save your message. Please try again." }, cors);
    }
  }

  // ---- List contact messages (admin only) ----
  if (path === "/api/contact" && method === "GET") {
    const session = await validateSession(request, env);
    if (!session.ok) return jsonResponse(401, { error: "unauthorized" }, { "Set-Cookie": cookieString(url, "", 0) });
    if (!env.DB) return jsonResponse(503, { error: "db_unavailable", message: "The message database is not connected yet." });
    try {
      const rows = await env.DB.prepare("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 500").all();
      const messages = (rows && rows.results) ? rows.results : [];
      return jsonResponse(200, { messages, count: messages.length });
    } catch (e) {
      return jsonResponse(500, { error: "db_error", message: "Could not load contact messages." });
    }
  }

  // ---- Create order request (address step) ----
  if (path === "/api/leads" && method === "POST") {
    if (!originAllowed(request, url)) return jsonResponse(403, { error: "forbidden_origin", message: "Request origin was not accepted." });
    const parsed = await readJsonBody(request);
    if (parsed.error === "too_large") return jsonResponse(413, { error: "too_large", message: "Request body is too large." });
    if (parsed.error) return jsonResponse(400, { error: "bad_request", message: "Request body must be JSON." });
    const body = parsed.data;
    if (await hitRateLimit(env, orderLookups, "lead:" + clientIp(request), 20, ORDER_LOOKUP_WINDOW_MS)) {
      return jsonResponse(429, { error: "rate_limited", message: "Too many order requests. Try again later." });
    }

    if (body && body.website && String(body.website).trim()) {
      return jsonResponse(200, { ok: true, order_ref: "DK-DUMMY" });
    }

    const clean = (v, max) => String(v == null ? "" : v).trim().slice(0, max);
    const first_name = clean(body.first_name, 60);
    const last_name = clean(body.last_name, 60);
    const company = clean(body.company, 120);
    const address_type = clean(body.address_type, 20) === "business" ? "business" : "residential";
    const address = clean(body.address, 200);
    const address2 = clean(body.address2, 200);
    const city = clean(body.city, 100);
    const state = clean(body.state, 2).toUpperCase();
    const postal_code = clean(body.postal_code, 10).toUpperCase().replace(/\s+/g, "");
    const countryRaw = clean(body.country, 40);
    const country = (countryRaw === "US" || countryRaw.toUpperCase() === "UNITED STATES" || countryRaw.toUpperCase() === "USA") ? "United States" : countryRaw;
    const email = clean(body.email, 254).toLowerCase();
    const phoneRaw = clean(body.phone, 30);
    const phoneDigits = normalizePhone(phoneRaw);
    const tax_number = "";
    const notes = "";
    const agree_terms = body.agree_terms ? 1 : 0;
    const agree_customs = body.agree_customs ? 1 : 0;
    const items = Array.isArray(body.items) ? body.items : [];

    // Country check first: only the United States is supported.
    if (country !== "United States") {
      return jsonResponse(400, { error: "country_not_supported", message: COUNTRY_ERROR });
    }

    if (!first_name || first_name.length < 2 || first_name.length > 60) {
      return jsonResponse(400, { error: "invalid_first_name", message: "Please enter your first name (2 to 60 characters)." });
    }
    if (!last_name || last_name.length < 2 || last_name.length > 60) {
      return jsonResponse(400, { error: "invalid_last_name", message: "Please enter your last name (2 to 60 characters)." });
    }
    if (!address || address.length < 4 || address.length > 200) {
      return jsonResponse(400, { error: "invalid_address", message: "Please enter a valid street address." });
    }
    if (!city || city.length < 2 || city.length > 100) {
      return jsonResponse(400, { error: "invalid_city", message: "Please enter your city." });
    }
    if (!state || !US_STATES[state]) {
      return jsonResponse(400, { error: "invalid_state", message: "Please select a valid US state." });
    }
    if (!/^\d{5}(-\d{4})?$/.test(postal_code)) {
      return jsonResponse(400, { error: "invalid_postal_code", message: "Please enter a valid US ZIP code, for example 98201 or 98201." });
    }
    if (!zipMatchesState(postal_code.slice(0, 5), state)) {
      return jsonResponse(400, { error: "postal_state_mismatch", message: "Postal Code does not match the selected state. Check the ZIP code and state." });
    }
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
      return jsonResponse(400, { error: "invalid_email", message: "Please enter a valid email address." });
    }
    if (!phoneRaw || !/^[2-9]\d{2}[2-9]\d{6}$/.test(phoneDigits)) {
      return jsonResponse(400, { error: "invalid_phone", message: "Please enter a valid US phone number with 10 digits, for example (206) 555-0123." });
    }
    if (!agree_terms) {
      return jsonResponse(400, { error: "terms_not_accepted", message: "You must agree to the Terms of Sale, Returns & Refunds Policy, and Warranty Policy." });
    }
    if (!agree_customs) {
      return jsonResponse(400, { error: "customs_not_accepted", message: "You must accept responsibility for customs, duties, tariffs and local taxes." });
    }
    if (items.length > 50) {
      return jsonResponse(400, { error: "too_many_items", message: "Too many items in one request." });
    }

    const catalog = await getCatalog(env, url.origin);
    const validation = validateItems(items, catalog);
    if (validation.error) return jsonResponse(400, { error: "invalid_items", message: validation.error });

    if (!env.DB) {
      return jsonResponse(503, { error: "db_unavailable", message: "The order database is not connected yet." });
    }

    const created_at = new Date().toISOString();
    const ip_country = "";
    const user_agent = "";
    const items_json = JSON.stringify(validation.items);
    const currency = (catalog && catalog.currency) ? catalog.currency : "USD";
    const name = `${first_name} ${last_name}`;
    const phone = formatUsPhone(phoneDigits);

    const insert = `
      INSERT INTO leads
        (order_ref, created_at, name, first_name, last_name, company, address_type, email, phone, country, state, city, address, address2, postal_code, tax_number, notes, items_json, subtotal_cents, currency, status, source, ip_country, user_agent, agree_terms, agree_customs)
      VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'new', 'shop', ?, ?, ?, ?)
    `;

    for (let attempt = 0; attempt < 2; attempt++) {
      const order_ref = generateOrderRef();
      try {
        await env.DB.prepare(insert).bind(
          order_ref, created_at, name, first_name, last_name, company, address_type, email, phone,
          country, state, city, address, address2, postal_code, tax_number, notes,
          items_json, validation.totalCents, currency, ip_country, user_agent, agree_terms, agree_customs
        ).run();
        const row = {
          order_ref, created_at, name, first_name, last_name, company, address_type, email, phone,
          country, state, city, address, address2, postal_code, tax_number,
          items_json, subtotal_cents: validation.totalCents, currency, status: "new"
        };
        return jsonResponse(201, {
          ok: true,
          order_ref,
          created_at,
          total_cents: validation.totalCents,
          currency,
          item_count: validation.items.length,
          order: publicOrder(row)
        });
      } catch (dbErr) {
        const msg = (dbErr && dbErr.message) ? dbErr.message : String(dbErr);
        const isUnique = msg.toLowerCase().includes("unique") || msg.toLowerCase().includes("order_ref");
        if (!isUnique || attempt === 1) {
          return jsonResponse(500, { error: "save_failed", message: "We could not save your order. Please try again in a moment." });
        }
      }
    }
    return jsonResponse(500, { error: "save_failed", message: "We could not save your order. Please try again in a moment." });
  }

  // ---- Order lookup for the Done page (requires purchase number and email) ----
  if (path === "/api/orders" && method === "GET") {
    const ref = String(url.searchParams.get("ref") || "").trim().toUpperCase().slice(0, 40);
    const email = String(url.searchParams.get("email") || "").trim().toLowerCase().slice(0, 254);
    if (!ref || !email) return jsonResponse(400, { error: "missing_fields", message: "Order reference and email are required." });
    if (await hitRateLimit(env, orderLookups, "order:" + clientIp(request), ORDER_LOOKUP_MAX, ORDER_LOOKUP_WINDOW_MS)) {
      return jsonResponse(429, { error: "rate_limited", message: "Too many lookup attempts. Try again later." });
    }
    if (!env.DB) return jsonResponse(503, { error: "db_unavailable", message: "The order database is not connected yet." });
    try {
      const row = await env.DB.prepare("SELECT * FROM leads WHERE order_ref = ?").bind(ref).first();
      const rowEmail = row ? String(row.email || "").trim().toLowerCase() : "";
      if (!row || !timingSafeEqualStr(rowEmail, email)) {
        return jsonResponse(404, { error: "not_found", message: "Order not found. Check the purchase number and email." });
      }
      return jsonResponse(200, { ok: true, order: publicOrder(row) });
    } catch (e) {
      return jsonResponse(500, { error: "db_error", message: "Could not load the order." });
    }
  }

  // ---- List leads (admin only) ----
  if (path === "/api/leads" && method === "GET") {
    const session = await validateSession(request, env);
    if (!session.ok) {
      return jsonResponse(401, { error: "unauthorized" }, { "Set-Cookie": cookieString(url, "", 0) });
    }
    if (!env.DB) return jsonResponse(503, { error: "db_unavailable", message: "The order database is not connected yet." });
    try {
      const rows = await env.DB.prepare("SELECT * FROM leads ORDER BY created_at DESC LIMIT 500").all();
      const leads = (rows && rows.results) ? rows.results.map(mapLead) : [];
      return jsonResponse(200, { leads, count: leads.length });
    } catch (e) {
      return jsonResponse(500, { error: "db_error", message: "Could not load order requests." });
    }
  }

  // ---- Admin login ----
  if (path === "/api/admin/login" && method === "POST") {
    if (!envReady(env)) {
      return jsonResponse(503, { error: "admin_unavailable", message: "Admin authentication is not configured." });
    }
    if (!originAllowed(request, url)) return jsonResponse(403, { error: "forbidden_origin", message: "Request origin was not accepted." });
    const ipKey = "login:" + clientIp(request);
    if (await hitRateLimit(env, loginAttempts, ipKey, LOGIN_MAX_FAILURES, LOGIN_WINDOW_MS)) {
      return jsonResponse(429, { error: "rate_limited", message: "Too many sign-in attempts. Try again later." }, { "Retry-After": "900" });
    }
    const parsed = await readJsonBody(request);
    if (parsed.error === "too_large") return jsonResponse(413, { error: "too_large", message: "Request body is too large." });
    if (parsed.error) return jsonResponse(400, { error: "bad_request", message: "Request body must be JSON." });
    const body = parsed.data;
    const username = body && body.username ? String(body.username).trim() : "";
    const password = body && body.password ? String(body.password) : "";
    if (!username || !password) {
      return jsonResponse(401, { error: "invalid_credentials", message: "Username and password are required." });
    }
    const userOk = timingSafeEqualStr(username, env.ADMIN_USERNAME);
    const passOk = await verifyPassword(password, env.ADMIN_PASSWORD_HASH);
    if (!userOk || !passOk) {
      return jsonResponse(401, { error: "invalid_credentials", message: "Username or password was not accepted." });
    }
    await resetRateLimit(env, loginAttempts, ipKey);
    const token = await signSession(env, username);
    return jsonResponse(200, { ok: true, username }, { "Set-Cookie": cookieString(url, token, 43200) });
  }

  // ---- Admin logout ----
  if (path === "/api/admin/logout" && method === "POST") {
    if (!originAllowed(request, url)) return jsonResponse(403, { error: "forbidden_origin" });
    return jsonResponse(200, { ok: true }, { "Set-Cookie": cookieString(url, "", 0) });
  }

  // ---- Admin session check ----
  if (path === "/api/admin/me" && method === "GET") {
    const session = await validateSession(request, env);
    if (!session.ok) return jsonResponse(200, { authenticated: false });
    return jsonResponse(200, { authenticated: true, username: session.username });
  }

  return jsonResponse(404, { error: "not_found", message: "No API route at " + path });
}

export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    // Legacy Pages.dev host: permanently move visitors and bots to the official shop domain.
    if (url.hostname === "direkey-shop.pages.dev" || url.hostname.endsWith(".direkey-shop.pages.dev")) {
      return Response.redirect("https://shop.direkey.world" + url.pathname + url.search, 301);
    }
    if (url.pathname.startsWith("/api/")) {
      try {
        return await handleApi(request, env, url);
      } catch (e) {
        return jsonResponse(500, { error: "server_error", message: "Unexpected server error. Please try again." });
      }
    }
    return env.ASSETS.fetch(request);
  }
};
