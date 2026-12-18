# Dire Key Shop (order requests)

Separate storefront for Dire Key, hosted at https://shop.direkey.world as its own Cloudflare Pages project.

## Structure
- `public/` — static storefront: `index.html` (home, hardware devices and accessories in separate sections), `products.html` (grouped product list + category filters), `product.html` (dynamic `?p=<id>` route with a no-JS product list), `p/<id>.html` (static product pages, generated), `cart.html`, `checkout.html`, `thank-you.html`, `admin.html`, `404.html`
- `public/assets/data/products.json` — **product catalog (edit this to change names, prices, descriptions, images, stock)**
- `scripts/build_shop_products.mjs` (repo root) — rebuild static product pages, static grids and `sitemap.xml` after editing `products.json`: `node scripts/build_shop_products.mjs`
- `public/assets/images/` — product images (webp) and favicon
- `public/assets/js/catalog.js` — enhances product grids and the dynamic product route from `products.json` (pages still render without JavaScript)
- `public/assets/js/shop.js` — cart state, cart page, drawer, toast, mobile menu
- `public/assets/js/checkout.js` — checkout validation and POST to `/api/leads`
- `public/assets/js/admin.js` — admin login, leads list, contact messages, search, CSV export, logout
- `public/_worker.js` — Cloudflare Pages Worker (advanced mode): `/api/leads`, `/api/orders`, `/api/contact` (public contact form from direkey.world + admin list), `/api/admin/login`, `/api/admin/logout`, `/api/admin/me`; redirects the legacy `direkey-shop.pages.dev` host to `shop.direkey.world`; serves static files via `env.ASSETS`
- `wrangler.toml` — Pages project config, D1 binding (`DB`), non-secret vars
- `schema.sql` — D1 `leads`, `rate_limits` and `contact_messages` tables

## Products
Edit `public/assets/data/products.json`. Each product supports:
`id, name, category, type, kicker, tagline, summary, description[], chipRow[], specs[[label,value]], price_cents, compare_at_cents, status, available, badge, image, image_alt, notes, includes[], not_included[]`.

Set `available: false` (or `price_cents: null`) to show a product under "Coming soon" and block it from checkout. The Worker recomputes every order total from this same file, so a price edit needs no backend change.

## Admin
- URL: https://shop.direkey.world/admin
- Credentials are set as Cloudflare Pages env vars on the `direkey-shop` project: `ADMIN_USERNAME`, `ADMIN_PASSWORD`, `SESSION_SECRET` (see `.freebuff/shop_creds.json` locally).
- Login sets an HMAC-signed HttpOnly cookie. Submitted order requests show in the dashboard, with search and CSV export.
- Orders are stored in D1 `direkey-shop-db` (table `leads`, binding `DB`).

## Checkout flow
- Step 1: Address. Full US shipping address (name, company, residential/business, street, line 2, city, state, ZIP, email, US phone, optional tax number). Country must be the United States; other countries get a "shipping not available in your country" error. ZIP code is matched against the selected state.
- Step 2: Done. The order is saved and the Done page shows the purchase number, items, total and address, and says the team will reply within 3–4 hours. There are no shipping or payment options.
- API: `POST /api/leads` creates the order. `GET /api/orders?ref=<purchase-number>` returns the public order details for the Done page.

## Local development
```
cd shop
npx wrangler d1 execute direkey-shop-db --local --file=schema.sql
npx wrangler pages dev --port 8799 --d1 DB=45fabf2a-0247-43e0-9727-9a4a544973bb --binding ADMIN_PASSWORD=<password>
```
Open http://127.0.0.1:8799. Local leads are stored in `.wrangler/state`.

## Deploy
```
cd shop
npx wrangler pages deploy --project-name=direkey-shop --branch=main
```
Cloudflare Pages uses clean URLs: `/p/d-key-7`, `/products`, `/cart`, `/checkout`, `/admin`. The old `/product?p=<id>` route still loads and lists the static product pages when JavaScript is off.

## Notes
- Checkout submits an order/lead request only; no payment is taken online.
- Order totals are recalculated on the server from `products.json`; client prices are display only.
