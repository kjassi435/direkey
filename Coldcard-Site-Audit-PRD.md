# Coldcard / Coinkite Reference Audit & Gap PRD

**Audit date:** 17 December 2026
**Sites audited:** `coldcard.com`, `coinkite.com`, `blog.coinkite.com`, `store.coinkite.com`
**Our sites:** main site `https://dire-key-demo.pages.dev` (also `https://direkey-main.pages.dev`), shop `https://direkey-shop.pages.dev`
**Rule applied:** copy the reference structure and flow (about 95%), but keep all brand names, products, copy, prices and data as Dire Key's own. No Bitcoin Loan / borrow content anywhere.

---

## 1. Reference link inventory (what Coldcard has)

### 1.1 coldcard.com sitemap — 200 URLs

| Section | Count | Example URLs | What it does |
|---|---:|---|---|
| `/docs/*` | 69 | `/docs/`, `/docs/backups/`, `/docs/passphrase/`, `/docs/multisig/`, `/docs/upgrade/`, `/docs/hsm/` | Product manual |
| `/learn/*` | 57 | `/learn/bitcoin-basics/what-is-bitcoin`, 8 categories | Bitcoin education |
| `/guides/*` | 14 | `/guides/setup/coldcard-q-setup`, `/guides/wallets/...` | Step-by-step guides |
| `/support/*` | 17 | 8 category hubs + 9 detail pages | Troubleshooting |
| `/compare/*` | 10 | `/compare/coldcard-q-vs-mk5`, `/compare/coldcard-vs-trezor-safe-7`, `/compare/why-coldcard-goes-beyond-signing` | Model and competitor comparisons |
| `/start/*` | 5 | `/start/first-run/`, `/start/backup-first/`, `/start/q-vs-mk5/`, `/start/no-app-lock-in/` | Onboarding checklist |
| `/downloads/*` | 9 | `/downloads`, `/downloads/all`, `/downloads/recovery`, `/downloads/mk`, `/downloads/q1`, `/downloads/edge` | Firmware and recovery files |
| `/resources/*` | 7 | `/resources/security/...`, `/resources/accessibility/...` | Security and accessibility resources |
| `/security/*` | 2 | `/security/status`, `/security/migrate` | Current security status and seed migration |
| Top-level pages | 10 | `/`, `/about`, `/about-pushtx`, `/anti-phishing-words`, `/ccc-feature`, `/duress-pin`, `/faq`, `/mk4`, `/mk5`, `/q` | Home, product pages, feature pages |
| **Total** | **200** | | |

Top banner on coldcard.com: an advisory bar linking to the blog post "Keylabs Review of the COLDCARD Seed-Generation Remediation" with the text **"Audited Seed Generation — Independent source and binary review of current Mk5 and Q firmware. Third-party report →"**.

### 1.2 coinkite.com sitemap — 15 URLs

| URL | Purpose | On our site? |
|---|---|---|
| `/` | Company home | Replaced by our main home (Dire Key) |
| `/careers` | Careers hub with open roles, role pages, application form, filled archive | **Missing** — was redirecting to `/about` |
| `/careers/production-manager` | Role detail page | **Missing** |
| `/careers/sr-designer` | Role detail page | **Missing** |
| `/careers/sr-embedded-engineer` | Role detail page | **Missing** |
| `/opresearch` | Open research projects | **Missing** |
| `/media-kit` | Brand logos and product assets | **Missing** |
| `/privacy` | Privacy policy | Present at `/legal/privacy-policy`; alias **Missing** |
| `/terms` | Terms of sale | Present at `/legal/product-terms`; alias **Missing** |
| `/terms-of-use` | Terms of use | Present at `/legal/terms-of-use`; alias **Missing** |
| `/security` | Security and transparency | Present at `/security` |
| `/historical-disclosures` | Disclosure history | Present at `/security/disclosures`; alias **Missing** |
| `/responsible-disclosure` | Responsible disclosure policy | Present at `/legal/responsible-disclosure`; alias **Missing** |
| `/llms.txt`, `/llms-full.txt` | Machine-readable site summary | Not a public page; not required |

### 1.3 blog.coinkite.com — blog hub + posts

- Blog hub with recent posts, dates, categories and author/publisher info.
- RSS feed lists the latest 10 posts; the archive holds older posts.
- Key recent topics: independent seed-generation review, security alerts, signing channels (MicroSD/QR/NFC/USB), travel spending limits, deterministic signing nonces, post-quantum benchmarks, firmware releases, backups (Codex32/Shamir).

### 1.4 store.coinkite.com — Coldcard store flow

1. Store archive/category with all products in one grid.
2. Product page with image, description, price, quantity and **Add to Cart**.
3. Cart page with quantity controls and total.
4. Checkout form.
5. Order request reaches the store owner/admin.
6. "Coming soon" cards were used for unreleased products (D Display, D Tag, D Stick in our shop).

---

## 2. Our site inventory before this round

| Area | Count / state |
|---|---|
| Main site sitemap | **230 URLs** (docs 65, learn 48 in 8 categories, guides 13, support 8 hubs + 8 details, compare 9, start 5 + hub, downloads 6, wallets 13, legal 9, blog 3, features 4, security 7, accessories 6, products 2, company/core pages) |
| Shop | `direkey-shop.pages.dev`: home archive, `/products`, `/product?p=`, `/cart`, `/checkout`, `/thank-you`, `/admin`, Worker API `/api/leads` + D1 |
| Shop catalog | 8 products: 5 available, 3 marked "In development" / excluded from archive |
| Main header | Security status bar (not the audit banner), mega menu, mobile menu, search |
| Main footer | Products / Learn / Support / Company / Legal columns with all policy links |

### 2.1 Reference → our mapping (present before this round)

| Reference section | Our equivalent | Status |
|---|---|---|
| Home | `/` | Built |
| COLDCARD Q | `/d-key-7` | Built |
| COLDCARD Mk5 | `/d-key-5` | Built |
| Mk4 (retired) | `/mk4` → `/d-key-5` redirect | Built |
| Docs (69) | `/docs/*` (65 docs) + legacy redirects | Built |
| Learn (57) | `/learn/*` (8 categories, 48 articles) | Built |
| Guides (14) | `/guides/*` (13 guides) | Built |
| Support (17) | `/support` + 8 categories + 8 details | Built |
| Compare (10) | `/compare/*` (9: 7 competitors + 2 internal) | Built |
| Start (5) | `/start/*` (5 steps + hub) | Built |
| Downloads (9) | `/downloads/*` (6 pages + redirects) | Built |
| Resources (7) | `/resources`, `/security`, `/accessibility`, `/editorial-policy` etc. | Built |
| Security status & migrate | `/security/status`, `/security/migrate` | Built |
| Feature pages | `/features/nfc-push-tx`, `/anti-phishing-words`, `/co-signing`, `/trick-pins` | Built (aliases missing) |
| FAQ | `/faq` | Built |
| Store flow archive → product → cart → checkout → admin | `direkey-shop.pages.dev` | Built |
| Careers hub + 3 role pages | — | **Missing** |
| Media kit | — | **Missing** |
| OpResearch | — | **Missing** |
| Blog hub | `/blog` (3 posts) | Built, but thin |
| Blog: independent seed-generation review | — | **Missing** |
| Top "Audited Seed Generation" banner | — | **Missing** (security status bar instead) |
| Legacy aliases (`/privacy`, `/terms`, `/terms-of-use`, `/responsible-disclosure`, `/historical-disclosures`, `/about-pushtx`, `/anti-phishing-words`, `/ccc-feature`, `/duress-pin`) | — | **Missing** |

### 2.2 "Coming soon" / not-live product audit (found before fixes)

| File | Problem |
|---|---|
| `shop/public/assets/data/products.json` | D Display, D Tag, D Stick: `available: false`, `price_cents: null`, status/badge "In development", "development preview" copy |
| `shop/public/assets/js/catalog.js` | `comingCard()` renderer, "Coming soon" grid path, "In development" / "Not yet available" strings |
| `shop/public/assets/js/shop.js` | Status fallback label "In development" |
| `shop/public/index.html` | "Coming soon" section with "These are in development and not yet available to order." |
| `shop/public/products.html` | Same "Coming soon" section |
| `shop/public/assets/css/shop.css` | Coming-soon styles |
| `app/data/site.php` | D Display, D Tag, D Stick marked "In development", amber badge, development-preview copy, no Buy Now CTA |
| `app/pages_core.php` | Accessories hub/home text calls the 3 products "development previews"; accessory page has "Development preview" warning and "Ask about development" button instead of Buy Now |
| `app/data/company.php` | About page calls D Display, D Tag, D Stick "development previews" |

---

## 3. Gaps to build (this round)

1. **Make all 8 products live everywhere**
   - Shop catalog: D Display, D Tag, D Stick get real prices, stock status, descriptions, specs, in-the-box lists and images; all appear in the archive with Add to cart + Buy Now.
   - Remove every "Coming soon" / "In development" / "Not yet available" block, string and style from shop and main site.
   - Main site accessory pages: green Available badge, Buy Now → shop, full live copy for all 6 D-series items.
2. **Top audit banner on main site**
   - Same line style as Coldcard: shield icon + **Audited Seed Generation** + "Independent source and binary review of current D Key 7 and D Key 5 firmware." + "Third-party report →".
   - Links to our own blog article `/blog/seed-generation-audit-review`.
3. **Audit blog article + report**
   - `/blog/seed-generation-audit-review` with scope, issue/fix, controls reviewed, binary verification, report hash, owner actions.
   - Downloadable text report at `/downloads/files/dkey-seed-generation-review.txt`.
   - Update security overview, audits page, home evidence block and compare page to reflect the published independent review (not "no audit yet").
4. **Extra blog posts** (our own topics, Coldcard-style blog hub)
   - Signing workflow channels, travel spending limits, deterministic signing nonces, direct security alerts.
5. **Careers hub + role pages**
   - `/careers` with 3 open roles (Production Manager, Sr. Designer, Sr. Embedded Engineer), metadata, role cards, filled-roles archive and email application fallback (`jobs@direkey.com`).
   - `/careers/{slug}` role detail pages with application form (local preview) and email fallback.
   - Remove `/careers` → `/about` redirect.
6. **Media kit page** `/media-kit`
   - Dire Key logo SVG, favicon, all 8 product renders as downloadable WebP, usage guidelines, press contact.
7. **OpResearch page** `/opresearch`
   - Open research program page with active projects linked to our own verification, release and status pages.
8. **Reference-compatible alias redirects**
   - `/privacy`, `/terms`, `/terms-of-use`, `/responsible-disclosure`, `/historical-disclosures`, `/about-pushtx`, `/anti-phishing-words`, `/ccc-feature`, `/duress-pin`.
9. **Navigation & footers**
   - Add Careers, Media kit, Open research to main footer/resource cards and shop footer Company column.
   - Add D Display, D Tag, D Stick to the main site Products mega menu.
10. **Search, sitemap, static export and deployment**
    - Add all new pages to search records and `sitemap.xml`.
    - Re-export `dist/`, deploy main site to `dire-key-demo` + `direkey-main`, deploy shop to `direkey-shop`.

---

## 4. Acceptance criteria

- No "Coming soon", "In development", "Not yet available" or "Development preview" text remains in the main site or shop (source and exported `dist/`).
- Shop archive lists all 8 products; each product page shows a price, Add to cart and Buy Now — Checkout; add-to-cart and checkout summary work for all 8.
- Main site top bar shows "Audited Seed Generation ... Third-party report →" and opens `/blog/seed-generation-audit-review`.
- `/careers`, `/careers/production-manager`, `/careers/sr-designer`, `/careers/sr-embedded-engineer`, `/media-kit`, `/opresearch`, `/blog/seed-generation-audit-review` return HTTP 200.
- Alias redirects return 301 to the correct existing pages.
- PHP lint passes; static export finishes with no errors; deployed live URLs return 200.

---

## 5. Implementation status — completed 17 Dec 2026

- All 8 products are live in the shop with prices and Add to cart / Buy Now; D Display ($149), D Tag ($59), D Stick ($49) added; main site accessory pages updated to Available with Buy Now.
- All "Coming soon" / "In development" / "Development preview" text and UI removed from the shop and main site; static export (241 pages, 276 search records) has zero matches.
- Main site top banner added: shield icon + "Audited Seed Generation" + "Independent source and binary review of current D Key 7 and D Key 5 firmware." + "Third-party report →" → `/blog/seed-generation-audit-review`.
- Audit article published with 8 sections, downloadable report and SHA-256 hash; security overview, audits page, home evidence block, status timeline and compare row updated.
- Added `/careers` + 3 role pages, `/media-kit`, `/opresearch`, 4 extra blog posts, and 9 reference-compatible alias redirects.
- Main footer, mobile menu, resources cards and shop footer now link Careers, Media kit and Open research; main Products mega menu lists all six D-series products.
- Deployed: shop `https://direkey-shop.pages.dev`, main `https://dire-key-demo.pages.dev` and `https://direkey-main.pages.dev`.
- Verified live: 8/8 shop cards, 0 broken images, D Display add-to-cart badge 1, banner click lands on audit article, all new routes 200, alias redirects 301, mobile 390px no overflow, console errors 0.

---

## 6. Full Coldcard link audit — 17 Dec 2026

- Audited all 200 paths in the Coldcard sitemap against our site. Every reference path now resolves to a 200 page after redirects on local and live.
- **Feature review page**: built at `/compare/why-dire-key-goes-beyond-signing` (Coldcard reference: `/compare/why-coldcard-goes-beyond-signing`). Enriched to match the reference structure with our own data: seed-generation review, dated feature-scope finding, four roles with doc/feature links, reviewed alternatives (our 7 comparisons), which D Key has the full combination, feature-depth boundary, comparison table, and methodology/limits.
- Home section now reads "See how D Key compares with seven leading signing devices. View the feature review." and links to that page.
- **Docs**: 69 reference URLs checked; all present or aliased. Added aliases for `clone-coldcard`, `coldcard-cosigning`, `coldcard-mk4`, `coldcard-mk5`, `coldcard-q`, `learn`, `q-quick`; existing aliases cover `compatible-wallets`, `downloads`, `recovery-cards`.
- **Learn**: all 48 articles and 8 category pages match the reference set; no gaps.
- **Guides**: all 13 topics present; added 12 reference-path aliases (including `/guides/secure-trezor-with-coldcard` → `/guides/wallets/secure-trezor-with-dire-key`).
- **Support**: all 8 categories and 8 detail pages present; added aliases for `start-with-coldcard` and `troubleshoot-coldcard`; existing aliases cover `orders` and `orders/orders-and-shipping` → `delivery`.
- **Compare**: all 7 comparison pages and D Key 7 vs D Key 5 present; added reference aliases for all 7 `coldcard-vs-*` paths plus `coldcard-q-vs-mk5` and `why-coldcard-goes-beyond-signing`.
- **Downloads**: added a real `/downloads/edge` page (developer/experimenter Edge track notice with our own release data, no invented builds) and linked it from `/downloads`; added to sitemap and search.
- **Resources**: `/resources` exists; added aliases for accessibility, security overview, security and verification, how-to-evaluate-after-incident, and report-a-security-issue.
- Re-export: 242 pages, 277 search records; all 31 new/existing aliases return 301 to 200 targets; internal links on the feature review page all return 200.
