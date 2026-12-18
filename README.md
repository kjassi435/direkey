# Dire Key — direkey.world

Source and static build for **Dire Key** (`https://direkey.world`), the Bitcoin-only
hardware-wallet brand of **MN Electronics, 3826 Smith Ave, Everett, WA 98201,
United States**, plus the order-request shop at `https://shop.direkey.world`.

This repository is kept audit-ready for the **Google Ads "Cryptocurrencies and
related products" certification (hardware wallets, United States)**. The
engineering-side compliance register is [`COMPLIANCE.md`](COMPLIANCE.md); product
and audit specifications live in [`Dire-Key-Website-PRD.md`](Dire-Key-Website-PRD.md)
and [`Coldcard-Site-Audit-PRD.md`](Coldcard-Site-Audit-PRD.md).

## What is in this repository

| Path | Contents |
| --- | --- |
| `app/` | PHP source of the main site (pages, data, templates, helpers). |
| `public/` | Development document root used by the PHP dev server. |
| `dist/` | Static build of the main site. This is what deploys to `direkey.world` (Cloudflare Pages, project `direkey-main` / `dire-key-demo`). |
| `shop/` | Order-request shop: static storefront (`shop/public`) plus a Pages Worker (`_worker.js`) with a JSON API on Cloudflare D1. Deploys to `shop.direkey.world` (project `direkey-shop`). |
| `scripts/` | Build, export, compliance-gate and helper scripts. |
| `.freebuff/` | Development-only tooling, screenshots and logs. Credentials and database backups are gitignored and never committed. |

## Build and checks

```bash
# 1. Serve the PHP source locally, then export the static build into dist/
php -S 127.0.0.1:8080 -t public public/router.php
php scripts/export_static.php

# 2. Forbidden-string compliance gate (PRD §8.2) — must print 0 hits
php scripts/check_compliance.php

# 3. Regenerate static shop product pages and the shop sitemap
node scripts/build_shop_products.mjs

# 4. Generate a new admin password hash (Cloudflare PBKDF2, 100,000 iterations)
node scripts/hash_admin_password.mjs "strong-password"
```

Deployed projects: `direkey-main` / `dire-key-demo` (main site from `dist/`) and
`direkey-shop` (shop from `shop/public`). Shop admin credentials are Cloudflare
Pages secrets (`ADMIN_USERNAME`, `ADMIN_PASSWORD_HASH`, `SESSION_SECRET`); no
credentials are stored in this repository.

## Compliance scope

- The site advertises **hardware signing devices only** (D Key 7, D Key 5, D-series
  accessories). It offers no buying, selling, exchanging or trading of
  cryptocurrencies, no custody, no lending and no software-wallet product.
- No analytics or advertising tags are loaded. Any tag must be preceded by a
  consent management platform and a Cookie Policy update (see `COMPLIANCE.md`).
- The static build in `dist/` is the deployed artifact; keep `app/` and `dist/`
  in sync for every change.

Owner-side evidence (business registration, EIN, mail DNS, Google Ads
verification) is tracked in `COMPLIANCE.md` §7 and is not part of this repository.
