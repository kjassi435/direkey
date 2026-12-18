# Dire Key Website Clone — Full Product Requirements Document (PRD)

| Field | Value |
|---|---|
| Document status | Draft v1.0 for review |
| Research date | 17 December 2026 |
| Reference website | https://coldcard.com/ |
| Proposed brand | Dire Key |
| Proposed domain | `direkey.com` (not confirmed; reserve before build) |
| Primary website language | English (US) |
| Internal document language | Hinglish decision notes with English product and technical sections |
| Main deliverable | A complete, original Dire Key website with the same page depth, structure, journeys, and trust model as the reference site |

> **Clone rule:** "Clone" means the same information architecture, page types, content depth, user flows, features, and trust-first presentation. It does **not** mean copying COLDCARD/Coinkite text, photographs, logos, code, policy wording, or trade dress. Every public page must use original Dire Key copy, original product assets, and claims that Dire Key can prove.

## Contents

- 0. One-page decisions
- 1. Deep research summary
- 2. Goals, non-goals, and success metrics
- 3. Brand, naming, and product architecture
- 4. Target users and key journeys
- 5. Information architecture and navigation
- 6. Global components and UX rules
- 7. Page-by-page requirements
- 8. Content model and editorial workflow
- 9. Technical requirements
- 10. Design system, accessibility, and content design
- 11. Content production and migration plan
- 12. Delivery phases and launch checklist
- 13. QA and acceptance matrix
- 14. Risks and mitigations
- 15. Open decisions
- Appendix A: Complete reference page inventory and Dire Key mapping (200 URLs)
- Appendix B: Research sources

---

## 0. One-page decisions

| # | Decision area | Recommendation |
|---|---|---|
| 1 | Brand | **Dire Key**. Two words in body text. Use `Dire Key` as the product-family name. |
| 2 | Core products | **D Key 7** (flagship: large screen, full keyboard, QR scanner) and **D Key 5** (compact: OLED, numeric keypad, MicroSD, NFC). |
| 3 | D-series ecosystem | D Plate, D Power, D Card, D Display, D Tag, D Stick. Only list a product when its specs, stock status, and support content are real. |
| 4 | New first-class sections | **Wallet** and **Bitcoin Loan** hubs. The reference site has no standalone page for either; wallet coverage lives inside docs/support, and loans appear only as a partner mention. Dire Key should make both easy to find. |
| 5 | Page parity | Map all 200 reference sitemap URLs. Keep, rewrite, consolidate, or explicitly drop each one. Full mapping is in Appendix A. |
| 6 | Legal/policies | Same policy coverage and clause structure, but **new legal text** written for Dire Key's real entity, jurisdiction, products, and data practices. Do not copy Coinkite's policy text word for word. Coinkite's policies are copyrighted, depend on Canadian law, and name Coinkite products and addresses. Verbatim use needs written permission and still needs factual updates. |
| 7 | Security claims | Publish only verified Dire Key facts. Never copy COLDCARD audit reports, GitHub statistics, incident history, certifications, or "most trusted" claims. |
| 8 | Store | Prefer `direkey.com/shop` (or `shop.direkey.com`) with a consistent header, footer, and legal links. Product buy buttons must open the correct product or bundle. |
| 9 | Visual direction | Keep the reference's clarity and technical confidence, but use a distinct Dire Key identity: bone-white canvas, carbon text, signal orange accent, industrial product renders, mono type for specs and version numbers. Do not reuse COLDCARD's red pill buttons, logo, or product photos. |
| 10 | Launch model | Three phases over about 16 weeks: foundation and core site, then full docs/learn/guides/support content and store, then loan, secondary products, and launch polish. |

### What "full clone" means in this PRD

- Same main navigation depth and hub-and-spoke page model.
- Same content types: product pages, comparisons, onboarding checklist, security status and migration pages, firmware downloads, docs, learn articles, guides, support pages, FAQ, legal pages, and store.
- Same trust features: status banner, "required before wallet setup" warnings, review dates, sources, evidence blocks, no-secret warnings, and official-links page.
- Same level of technical detail, rewritten for Dire Key.
- New pages for wallet choice and Bitcoin-backed loans.
- Original brand, copy, images, diagrams, UI, code, and legal documents.

---

## 1. Deep research summary

### 1.1 Site size and page inventory

The reference `sitemap.xml` returned **200 unique URLs** on 17 December 2026. Some linked pages sit outside the sitemap, including the legal page, policies on the company domain, contact, resellers, blog, newsletter, and the external store.

| Section | URLs | What it contains |
|---|---:|---|
| Home | 1 | `/` |
| About | 1 | `/about` |
| Product pages | 3 | `/q`, `/mk5`, `/mk4` |
| Feature landing pages | 4 | `/about-pushtx`, `/anti-phishing-words`, `/ccc-feature`, `/duress-pin` |
| Compare | 10 | 1 hub + 9 comparison pages |
| Start | 5 | Onboarding hub + 4 checklist pages |
| Security | 2 | `/security/status`, `/security/migrate` |
| Resources | 7 | Resources hub, security hub, 3 security pages, accessibility hub + statement |
| Downloads | 9 | Current downloads, archives, recovery files, legacy and Edge listings |
| Docs | 69 | Full product manual, advanced topics, HSM pages, references, version history |
| Learn | 57 | 1 hub + 8 category pages + 48 articles |
| Guides | 14 | 1 hub + 13 step-by-step guides |
| Support | 17 | 1 hub + 8 category hubs + 8 detail pages |
| FAQ | 1 | Single long FAQ page |
| **Sitemap subtotal** | **200** | Sum of the rows above |
| Legal (linked, not in sitemap) | 1+ | Terms of Sale on `coldcard.com/legal`; Privacy Policy and Terms of Use on `coinkite.com`; responsible disclosure, accessibility statement |
| Store (external) | Many | Product listing, categories, bundles, cart, checkout, login, gift cards |

### 1.2 Reference navigation and footer

- **Header:** logo, primary links (Home, product models, Docs, Support, Downloads, Compare, Learn, Guides), a "More" menu, search, and a shop/cart button.
- **Top banner:** security/firmware advisory with a link to current status.
- **Mega menu:** product features and resources, plus company and "more from" links.
- **Footer:** comparison links, popular Learn articles, popular Guides, other products, Support links, company/social/newsletter links.
- **Search:** site-wide search, especially strong inside Docs.
- **Store:** separate domain with its own catalog, cart, and checkout.

### 1.3 Reference page patterns worth keeping

1. **Safety before selling.** Product pages put an "Update before wallet setup" warning before feature details.
2. **Evidence over slogans.** Security pages link to source repositories, signed releases, audits, changelogs, and independent checks, and state their limits.
3. **Dated content.** Pages show a byline, "Reviewed" date, "Applies to" models, and "Verified on" date.
4. **Actionable warnings.** Critical callouts say what to do next, not only what is wrong.
5. **Layered depth.** A visitor can understand the product in one screen, then go deeper into specs, docs, security architecture, or comparisons.
6. **Self-serve support.** Support is split by task and model, with "never share secrets" reminders.
7. **Long-form technical content.** Docs, Learn, and Guides create search traffic and reduce support load.
8. **Comparison pages with method and limits.** The better comparison pages state the date, sources, and where a competitor may fit better.
9. **Status transparency.** Current firmware status, fixed releases, migration steps, and change logs are easy to find.
10. **Official links page.** The About page lists official domains and warns users about fake support requests.

### 1.4 Visual language observed

- White page background, near-black text, one strong accent color. The reference uses red.
- Large, bold sans-serif headlines; compact body text; monospaced details for versions and specs.
- Clean product photography on white, with clear-case devices and visible circuitry.
- Simple line icons; black badge labels; high-contrast CTA buttons.
- Tables for comparisons, accordions for feature and security detail, and card grids for guides and docs.
- Mobile layout stacks product image, headline, CTA, price, and details in that order.

### 1.5 Gaps in the reference that Dire Key should fix

| Gap | Dire Key improvement |
|---|---|
| No standalone Wallet hub | Add `/wallet` with a wallet finder, platform and transport filters, setup guides, and safety notes. |
| No standalone Bitcoin Loan page | Add `/bitcoin-loan` as an education and partner-referral page. Do not become a lender in v1. |
| Policies live on a different company domain | Centralize all policies under `/legal/...` and link them from the footer, checkout, and forms. |
| Downloads buried in "More" | Put Downloads in the primary navigation and link it from every product and security status page. |
| Legacy/current model mix can confuse buyers | Use a simple current lineup: D Key 7 and D Key 5. Label anything older as Legacy and keep it out of the main product path. |
| No cookie preference control | Add a consent banner and preference center if analytics or marketing tags run in regulated regions. |
| Store feels separate from the brand site | Use one domain or a subdomain with consistent brand, header, and policies. |
| Very heavy content program | Treat docs, Learn, Guides, and Support as a phased editorial program with named owners. |

### 1.6 What must not be copied

- COLDCARD or Coinkite names, logos, slogans, product names, icons, or product images.
- Any paragraph from product, security, FAQ, docs, Learn, or Guide pages.
- Coinkite's Terms of Sale, Terms of Use, Privacy Policy, or disclosure policy text.
- COLDCARD firmware, source code, diagrams, audit reports, incident data, GitHub badges, or contributor lists.
- The exact red-button/white-page trade dress in a way that could confuse buyers about who made the product.

Competitor names in comparison pages may be used factually and nominatively, with dated sources and no implied endorsement.

---

## 2. Goals, non-goals, and success metrics

### 2.1 Goals

| ID | Goal | Why it matters |
|---|---|---|
| G1 | Achieve page-type and journey parity with the reference site | The site must feel complete, not like a thin landing page. |
| G2 | Make D Key 7 and D Key 5 easy to compare and buy | Clear product choice improves conversion and reduces pre-sale questions. |
| G3 | Prove security claims with inspectable evidence | Buyers of signing devices need proof, not adjectives. |
| G4 | Guide a new owner from unopened box to tested wallet | Better setup reduces loss, support tickets, and returns. |
| G5 | Make Wallet and Bitcoin Loan easy to understand | These are required sections and can attract high-intent search traffic. |
| G6 | Publish complete, accurate policies | Trust, marketplace approval, payment provider approval, and legal compliance. |
| G7 | Build a maintainable content platform | Firmware releases, security advisories, prices, and FAQs change often. |
| G8 | Launch an accessible, fast, search-friendly site | Technical audiences, mobile users, and global buyers depend on it. |

### 2.2 Non-goals for v1

- Building new hardware, firmware, or secure-element features.
- Becoming a custodial wallet, exchange, broker, or lender.
- Managing device keys through a Dire Key account or cloud service.
- Copying reference copy, images, code, legal text, or visual identity.
- Community forum, user-generated content, or a public issue tracker.
- Full localisation. Start with English; add languages after launch data.
- Direct online loan applications or collecting financial/identity data on Dire Key.
- Rebuilding the reference's legacy Mk1/Mk2/Mk3/Edge library unless Dire Key actually supports those products.

### 2.3 Success metrics

| Metric | Launch target | How to measure |
|---|---|---|
| Page parity | 100% of reference URLs mapped; 0 unmapped groups | Appendix A checklist signed off |
| Broken links | 0 internal 404s; 0 broken download links | Crawl before launch and weekly |
| Product conversion | Baseline set in week 1, then +20% by day 90 | Store visits from product CTAs / sessions |
| Setup-guide completion | 35% of Start users reach the test-spend step | Step events or scroll/CTA events (consent-based) |
| Support deflection | 25% fewer "how do I start / which wallet" tickets by day 90 | Helpdesk tags |
| FAQ/doc helpfulness | ≥ 70% "Yes" on helpful feedback | Page feedback component |
| Wallet finder use | 15% of Wallet hub visitors use a filter or wallet link | Event tracking |
| Loan partner click-through | Tracked, no application data collected | Outbound click event |
| Security freshness | Status page and banner updated within 24 hours of a release/advisory | CMS audit log |
| Performance | LCP ≤ 2.5 s, INP ≤ 200 ms, CLS ≤ 0.1 on mobile p75 | Search Console / RUM |
| Accessibility | WCAG 2.2 AA; 0 critical axe issues | Automated + manual audit |
| Search success | ≥ 60% of site searches end in a click | Search analytics |
| Legal freshness | All policies have owner, effective date, review date | Legal register |

---

## 3. Brand, naming, and product architecture

### 3.1 Brand basics

| Item | Recommendation |
|---|---|
| Name | **Dire Key** |
| Descriptor | Bitcoin-only signing devices for self-custody |
| Tagline options | "Verify your keys." / "Bitcoin only. Built to verify." / "Your keys. Your proof." |
| Brand personality | Calm, technical, direct, evidence-first, uncompromising on user control |
| Voice | Short sentences. Active voice. Explain the risk and the next step. No hype. No fear-selling. |
| Never say | "Unhackable", "100% safe", "guaranteed", "no risk", or any superlative without dated evidence |
| Spelling | "Bitcoin" capitalised. "Dire Key" two words. Product names as one unit: "D Key 7". |

### 3.2 Product naming rules

- Every product name starts with **D**.
- Core devices use **D Key + number**: D Key 7, D Key 5.
- Accessories use **D + simple noun**: D Plate, D Power, D Card, D Display, D Tag, D Stick.
- Firmware release tracks use plain labels: **Standard** and **Edge** (only if offered). Do not use Mk, Q, or COLDCARD naming.
- Legacy devices use **Legacy** prefix: Legacy D Key 3, Legacy D Key 1. Do not put legacy devices in the main buy flow.

### 3.3 Product line-up

| Product | Role | Reference equivalent | Launch scope |
|---|---|---|---|
| **D Key 7** | Flagship signer: large LCD, full QWERTY keyboard, QR camera scanner, NFC, dual MicroSD, USB-C, AAA battery or USB power, dual secure elements, advanced seed and policy tools | COLDCARD Q | Core launch |
| **D Key 5** | Compact signer: OLED, numeric keypad, MicroSD, NFC, USB-C, Virtual Disk, dual secure elements, pocketable | COLDCARD Mk5 | Core launch |
| **D Plate** | Metal seed backup plate, 12 words per side / 24 words total, etched steel | SEEDPLATE | Launch if stock and guide exist |
| **D Power** | 9-volt battery-to-USB power adapter, 5 V / 500 mA, no data lines | COLDPOWER | Launch if stock |
| **D Card** | Industrial MicroSD card for backups, PSBT transfer, and firmware updates | Industrial MicroSD | Launch if stock |
| **D Display** | Desk display for Bitcoin network and price data | BLOCKCLOCK mini | Phase 2/roadmap; only list if real |
| **D Tag** | NFC signing card for mobile workflows | TAPSIGNER | Phase 2/roadmap; only list if real |
| **D Stick** | Physical bearer Bitcoin USB | OPENDIME | Phase 2/roadmap; only list if real |

> **Rule:** Product names and features are targets for the website. Publish only what the hardware and firmware teams confirm. If D Display, D Tag, or D Stick are not shipping, show them as "Coming soon" only when there is a dated plan; otherwise omit them.

### 3.4 Feature parity map (reference → Dire Key)

| Reference capability | Dire Key equivalent | Publish only if true |
|---|---|---|
| Dual secure elements from two vendors | Dual secure elements on D Key 7 and D Key 5 | Yes, after hardware verification |
| 3.2" LCD, full QWERTY, QR scanner, AAA battery | D Key 7 | Yes, after final spec |
| OLED, numeric keypad, compact body, Gorilla Glass, USB-C | D Key 5 | Yes, after final spec |
| MicroSD, NFC, USB-C, Virtual Disk | D Key 5 and D Key 7; QR on D Key 7 | Yes |
| Signed boot, Genuine/Caution lights, anti-phishing words | Same security model, new names | Yes, after firmware and hardware verification |
| Trick PINs: Duress PIN, Countdown to Brick, Brick Me PIN, Login Countdown | Same concepts, Dire Key labels | Yes, after firmware verification |
| BIP-39 passphrase, Seed XOR, BIP-85, Seed Vault, Temporary Seed | Same standards and features, rewritten guides | Yes, after firmware verification |
| Secure Notes and Passwords, Key Teleport | D Key 7 only, if implemented | Yes, after firmware verification |
| Co-signing and spending policies | Dire Key Co-Signing (name TBD) | Yes, after implementation |
| Open-source firmware and reproducible builds | Only if Dire Key actually publishes source and reproducible builds | Do not claim until repo and process exist |
| Audits, incident history, independent checks | Only real Dire Key evidence | Never copy COLDCARD evidence |

### 3.5 Visual identity direction

- **Canvas:** bone white `#F7F7F2`, panel gray `#ECECE5`, carbon `#0B0D0C`.
- **Accent:** signal orange `#FF4D00` for primary highlights and one CTA style; alert red `#C81E1E` only for warnings; success green `#15803D` only for verified states.
- **Type:** bold industrial sans for headlines (for example, Archivo), highly readable sans for body (for example, IBM Plex Sans), monospaced for versions, hashes, and specs (for example, IBM Plex Mono). Use licensed or open fonts; do not copy the reference font files.
- **Shape:** small 2–4 px radius, sharp 1 px borders, no glassmorphism, no soft gradient blobs, no decorative AI-style glow.
- **Imagery:** original macro product renders on white or light gray; clear case, ports, screen, keypad, secure-element area, tamper-evident bag. Show scale in hand and next to a credit card.
- **Diagrams:** simple line diagrams for air-gap flows, PSBT lifecycle, seed backup, multisig, and loan collateral flow. Use one accent color only.
- **Motion:** subtle 120–180 ms fades and focus states; no parallax or auto-playing video with sound. Respect reduced-motion.
- **Badges:** only for factual labels such as version, status, "Open source" (if true), or "Audited" (with scope and link).

---

## 4. Target users and key journeys

### 4.1 Personas

| Persona | Context | Primary need | Key pages |
|---|---|---|---|
| First-time self-custody holder | Bought or is considering a first hardware wallet; may be nervous | Plain-language setup, test amount, backup, recovery | Home, D Key 5, Start, `/start/first-run`, FAQ, Learn basics |
| Experienced Bitcoiner | Uses multisig, passphrases, coin control, own node | Specs, transport methods, docs, seed tools, policy rules | Product pages, Docs, Compare, Guides, Security |
| Security researcher / verifier | Wants source, release artifacts, disclosure process | Reproducible builds, hashes, signatures, audit scope, PGP | Security, Downloads, Disclosure, Changelog, GitHub |
| Existing owner | Needs upgrade, migration, or troubleshooting | Correct firmware, migration steps, support by model | Downloads, Security status, Migrate, Support |
| Shopper / gift buyer | Comparing models, prices, shipping | Clear choice, price, stock, shipping, returns | Compare, Products, Store, Shipping/Returns |
| Wallet seeker | Has a signer; needs coordinator software | Which wallet works on which platform, setup steps | Wallet hub, Wallet detail pages, Guides |
| Loan-curious holder | Wants liquidity without selling Bitcoin; unsure of risks | How loans work, custody, LTV, risks, eligibility | Bitcoin Loan, FAQ, partner link |
| Reseller / partner | Wants to sell or integrate | Authorized reseller terms, contact, assets | Resellers, Contact, Legal |

### 4.2 Core journeys

| Journey | Entry | Steps | Success signal |
|---|---|---|---|
| Choose and buy | Home, ad, search, comparison | Understand difference → open product → check price/stock → add to cart → pay | Order confirmed |
| First run | Product page or Start | Read warning → inspect bag → set PIN → update firmware → create seed with user entropy → back up → verify backup → export watch-only wallet → receive test amount → sign test PSBT → recovery drill | User reaches tested wallet |
| Choose wallet software | Home, Wallet hub, docs | Compare platforms/transports → open wallet detail → install from official source → follow setup guide | Watch-only wallet paired |
| Firmware update | Banner, Downloads, Support | Check current version/status → download → verify hash/signature → follow upgrade steps → confirm version | Correct firmware installed |
| Security advisory | Banner, blog, social | Read status → check affected versions → follow migration path → move funds to new seed | Old seed retired |
| Get help | Search, Support, FAQ | Pick category/model → follow steps → contact support if unresolved | Ticket resolved; no secrets shared |
| Explore loan | Nav, search, article | Learn model → read risks → check partner eligibility → leave site to partner | Outbound click (no application data on Dire Key) |
| Verify company | Footer, About | Read company info → official links → contact/security route | User reaches correct domain/contact |

---

## 5. Information architecture and navigation

### 5.1 Primary navigation (desktop)

| Item | Type | Contents |
|---|---|---|
| Products | Dropdown/mega menu | D Key 7, D Key 5, Compare models, Accessories, Bundles, "Help me choose" |
| Security | Dropdown | Security overview, Current status, Verify firmware, Migrate a seed, Audits, Disclosure history, Report an issue |
| Downloads | Link | Downloads home; current versions, recovery files, archive |
| Wallet | Link | Wallet hub; compatibility finder; wallet guides |
| Bitcoin Loan | Link | Education, how it works, risks, partner |
| Learn | Dropdown | Learn Bitcoin, Guides, Docs, FAQ |
| Support | Link | Support home; contact; order help |
| Search | Icon | Site-wide search overlay |
| Shop | Button | Store home or cart |

**Why this differs from the reference:** Downloads moves into the primary nav, and Wallet and Bitcoin Loan become top-level. The reference hides Downloads in "More". Dire Key's required sections must be easy to find.

### 5.2 Utility and mobile navigation

- **Announcement bar:** one active message at a time (security advisory, firmware release, launch offer). Dismissible. Link always goes to the relevant page, not to social media.
- **Mobile header:** logo, search icon, shop icon, menu button.
- **Mobile menu:** accordion groups; "Shop D Key 7" and "Shop D Key 5" as prominent buttons at the bottom; sticky "Buy" CTA on product pages.
- **Search:** command palette style; keyboard shortcut `/` or `Cmd/Ctrl+K`; scopes for All, Docs, Learn, Guides, Support, FAQ, Products.
- **Breadcrumbs:** on all pages deeper than level 1.
- **Skip link:** first focusable element; "Skip to main content".

### 5.3 Footer

| Column | Links |
|---|---|
| Products | D Key 7, D Key 5, Compare, Accessories, Bundles, D-series ecosystem |
| Learn | What is Bitcoin, Self-custody, How wallets work, Seed phrases, All Learn articles, Guides |
| Support | Support home, Downloads, Security status, FAQ, Docs, Contact |
| Company | About, Official links, Resellers, Careers (if real), Blog, Newsletter |
| Legal | Privacy, Terms of Use, Terms of Sale, Shipping, Returns, Warranty, Cookies, Accessibility, Loan disclosure, Responsible disclosure |
| Bottom row | Copyright, legal entity, address, social links, "Bitcoin only" mark |

### 5.4 URL rules

- Lowercase, hyphenated, descriptive slugs. No dates or version numbers in marketing URLs.
- Consistent trailing slash. Pick one and enforce it with redirects.
- Product URLs are short: `/d-key-7`, `/d-key-5`.
- Hubs use section roots: `/security`, `/downloads`, `/wallet`, `/compare`, `/learn`, `/guides`, `/docs`, `/support`, `/legal`.
- Old or alternate paths get 301 redirects. Do not publish duplicate pages for the same topic.
- Store on `/shop` or `shop.direkey.com`; never mix checkout pages into the CMS sitemap without `noindex` where appropriate.

### 5.5 Proposed sitemap overview

| Section | URLs (target) | Notes |
|---|---:|---|
| Home | 1 | `/` |
| Products | 2 | D Key 7, D Key 5 |
| Feature pages | 4 | NFC Push TX, anti-phishing words, co-signing, Trick PINs |
| Accessories / ecosystem | 6 | D Plate, D Power, D Card, D Display, D Tag, D Stick (as available) |
| Compare | 10 | Hub + D Key 7 vs D Key 5 + 8 competitor/method pages |
| Start | 6 | Hub + first run + choose model + wallet software + backup + firmware update |
| Security | 8 | Overview, status, verification, migrate, report, audits, disclosures, how to evaluate |
| Downloads | 6 | Home, D Key 5, D Key 7, recovery, legacy (if any), all files |
| Wallet | 7 | Hub + 6 wallet detail pages |
| Bitcoin Loan | 1 | Education and partner referral |
| Docs | 69 | Same topical coverage as reference; rewrite for Dire Key |
| Learn | 57 | Hub + 8 categories + 48 articles |
| Guides | 14 | Hub + 13 guides |
| Support | 17 | Hub + 8 categories + 8 detail pages |
| FAQ | 1 | Searchable, categorised |
| About / company | 5 | About, Contact, Official links, Resellers, Editorial policy |
| Legal | 12 | Hub + policies listed in section 7.17 |
| Store | 12+ | Catalog, categories, product, bundles, cart, checkout, order confirmation, order lookup |
| **Approximate total** | **~235** | Reference 200 + new wallet/loan/legal/feature/store pages − dropped legacy pages |

The full reference URL mapping is in Appendix A.

---

## 6. Global components and UX rules

| Component | Requirement |
|---|---|
| Announcement bar | CMS-managed; priority, start/end date, link, dismiss memory. Must not cause layout shift. |
| Header | Sticky on scroll with compact state; keyboard accessible; current section indicated. |
| Mega menu | Open on click and hover; Escape closes; focus returns to trigger; works on touch. |
| Search overlay | Searches title, headings, summary, and tags; shows type and URL; empty-state shows popular pages; no tracking of query text beyond aggregate analytics. |
| Hero | One H1; short subhead; primary and secondary CTA; product image with alt text; no carousel. |
| CTA block | Clear action + one-line reason + risk reducer ("Free shipping over X", "30-day returns" only if true). |
| Comparison table | Sticky first column on mobile or horizontal scroll; row headers; source and date note; no color-only meaning. |
| Accordion | Used for FAQs, feature details, security detail; all items reachable by keyboard; deep-linkable anchors where useful. |
| Step checklist | Numbered, outcome-oriented steps; progress stored locally only if helpful; printable. |
| Alert callout | Four variants: info, warning, danger, success. Danger is reserved for seed/PIN/funds risk. |
| Download card | Product, track, version, release date, status, file size, SHA-256, signature link, release notes, download button. |
| Status badge | Text label plus icon/color; never color alone. Examples: Current, Fixed release, Legacy, Advisory, Verified. |
| Byline / review date | "By Dire Key Editorial Team · Reviewed 17 Dec 2026 · Applies to: D Key 7, D Key 5". |
| Sources block | List primary sources with title, publisher, URL, and access date. Required for security, comparison, and legal claims. |
| No-secret warning | Shown on support/contact pages and any form: "Dire Key support will never ask for seed words, PIN, passphrase, private keys, or backup files." |
| Table of contents | Sticky on desktop for long docs/legal pages; inline disclosure on mobile. |
| Page feedback | "Was this page helpful?" with optional reason. No PII required. |
| Cookie banner | Consent categories, Accept all, Reject non-essential, Manage preferences, link to cookie policy. |
| 404 | Search, popular links, link to Support; no joke that hides the path back. |

### Content safety rules (site-wide)

1. Never collect seed words, PINs, passphrases, private keys, backup files, descriptors, xpubs, or funded PSBTs through any web form.
2. Do not show realistic funded seed phrases in examples. Use clearly fake test vectors or placeholders.
3. Put a "Stop" warning before any step that could destroy a seed or move funds.
4. Support messages are not a place for secrets. Add the warning near the submit button and in the auto-reply.
5. Publish an official-links page and repeat the official domain in security pages.

---

## 7. Page-by-page requirements

Each section below gives the URL, page purpose, required sections, and acceptance criteria. English headings are drafting examples, not final copy. All final copy must be original and verified.

### 7.1 Home page

- **URL:** `/`
- **Purpose:** Explain what Dire Key sells, why it is different, which model to choose, and how to start safely. Move the visitor to a product page or store in two clicks.
- **Primary CTA:** Shop D Key 7 / Shop D Key 5 (price from store data).
- **Secondary CTA:** Compare models; Start with a test amount.
- **SEO title pattern:** `Dire Key — Bitcoin-only hardware wallets built to verify`

| # | Section | Required content | Components / CTA |
|---|---|---|---|
| 1 | Announcement bar | Active security, firmware, or launch message | Link to `/security/status` or relevant page; dismiss |
| 2 | Header | Primary nav, search, shop | Sticky, accessible |
| 3 | Hero | Eyebrow: Bitcoin-only hardware wallet. H1: "Verify your Bitcoin. Skip the trust." Subcopy: offline keys, air-gapped signing, no account or required app. Product image of D Key 7 and D Key 5. Two price-aware CTAs. Link: "Compare D Key 7 vs D Key 5". | Product images with alt text; trust badges only if true (e.g. open-source stars, security status) |
| 4 | Trust strip | 3–5 short proof points: Bitcoin only, air-gapped signing, verifiable firmware, no app lock-in, advanced Trick PINs | Custom line icons; link each to its section/page |
| 5 | "More than a signer" | Explain that Dire Key is a signer, not an account or hot wallet. Point to Wallet hub. | Text + link to `/wallet` |
| 6 | Evidence block | Latest third-party audit or verification summary, scope, date, report link; or an honest "what we publish today" block if no audit exists | Link to `/security/audits`, `/security/status` |
| 7 | Start here | Four-step preview: First run, Choose D Key 7 or 5, Choose wallet software, Back up first | Cards linking to `/start/...`; "Start the checklist" |
| 8 | "Harder to fake" | Three reasons: dual secure elements, signed/verifiable firmware, air-gap workflow | Three cards with limits stated in one line each |
| 9 | Product chooser | D Key 7 and D Key 5 cards: image, starting price, 6–8 highlights, Buy Now, Learn More | Two-column; stacks on mobile; link to comparison |
| 10 | Connectivity | USB-C, MicroSD, NFC, Virtual Disk, QR scanner (D Key 7). Explain when to use each. | Five icon cards or tabs; link to docs |
| 11 | Trick PINs | Duress PIN, Countdown to Brick, BIP-39 passphrase, Brick Me PIN, Login Countdown | Accordion; clear warning that these are optional and need testing; link to docs |
| 12 | More than a transaction signer | Secure Notes & Passwords, BIP-85 child seeds, Seed Vault / Temporary Seed | Three cards; show model availability (D Key 7 vs D Key 5) |
| 13 | D-series ecosystem | D Plate, D Power, D Card, plus D Display / D Tag / D Stick only if real | Product cards with stock/roadmap label and Buy/Learn link |
| 14 | Security architecture | Dual secure elements, Genuine/Caution lights, anti-phishing words, physical security, air-gap operation, user entropy, supply-chain protection | Accordion or tabbed deep-dive; link to `/security` |
| 15 | Compare table | D Key 7, D Key 5, and 3–4 named competitors across Bitcoin-only, signing workflow, firmware, secure elements, power, coercion tools, backups, price | Horizontally scrollable table; dated source note; link to `/compare` |
| 16 | Beyond signing | Temporary Seed & Seed Vault, Notes & Passwords, Co-Signing, Key Teleport | Four cards; honest limits and model support |
| 17 | Video walkthroughs | 3 most useful videos: setup, first transaction, migration | Lazy-loaded embeds; captions; transcript link; no autoplay |
| 18 | Final CTA | "Choose your signer" with D Key 7 and D Key 5 buttons; link to Start | Black full-width band or light panel |
| 19 | Footer | Full footer with legal links | See section 5.3 |

**Home acceptance criteria**

- A visitor can reach a product page and the store in one click from the hero.
- Both prices match the store; if a price is unavailable, show "See price" instead of a stale number.
- No claim appears without a source or a link to evidence.
- Hero image is the LCP element and is compressed (AVIF/WebP, responsive sizes).
- Mobile order: headline → subhead → primary CTA → product image → secondary CTA → value props.

---

### 7.2 Product pages: D Key 7 and D Key 5

- **URLs:** `/d-key-7`, `/d-key-5`
- **Purpose:** Give a confident buying decision and enough technical detail for advanced buyers. Answer "Is this for me?", "What can it do?", "What is missing?", "How do I buy it?"
- **Template:** Shared product template with model-specific content, specs, and feature visibility.

| # | Section | Required content |
|---|---|---|
| 1 | Sticky subnav | Overview, Features, Security, Specs, Compare, Downloads, Buy |
| 2 | Breadcrumb | Home → Products → D Key 7 (or D Key 5) |
| 3 | Hero | Model label, H1, one-line promise, price, "Buy D Key 7", secondary "Compare models", product render, 4 feature chips |
| 4 | Required-before-setup alert | Firmware update before seed creation; link to `/security/status`, `/downloads`, `/docs/upgrade`. Only show for real affected versions. |
| 5 | Intro | 2–3 short paragraphs: who it is for, form factor, main trade-off vs the other model |
| 6 | Highlights | 4–6 cards: screen, keyboard/keypad, QR/NFC, battery/power, storage, size, colors |
| 7 | Security | Dual secure elements, signed boot, Genuine/Caution status, anti-phishing words, clear case, physical security, required user entropy |
| 8 | Connectivity | Table of supported signing paths: QR (D Key 7), MicroSD, NFC, USB-C, Virtual Disk. Include "best for" and limits. |
| 9 | Advanced tools | Trick PINs, BIP-39 passphrase, multisig, Seed XOR, BIP-85, Seed Vault, Temporary Seed, Co-Signing; D Key 7: Secure Notes & Passwords, Key Teleport |
| 10 | Specs | Dimensions, weight, display, input, power, ports, storage, NFC, QR, battery, case material, secure elements, firmware, certifications. Unknown values stay unpublished. |
| 11 | In the box | Device, packaging, included accessories, and what is not included (e.g. cable or MicroSD). Use real contents. |
| 12 | Compare callout | D Key 7 vs D Key 5 summary table; link to `/compare/d-key-7-vs-d-key-5` |
| 13 | Downloads | Current firmware version and link; verification guide |
| 14 | Model FAQ | 5–8 questions specific to the model: battery, keyboard, QR, size, colors, MicroSD, NFC location, compatibility |
| 15 | Buy box | Price, variants, stock, shipping note, returns link, Buy button; sticky on desktop and mobile |
| 16 | Related products | Bundles, D Plate, D Card, D Power |

**D Key 7 content focus:** flagship, full keyboard for long passphrases, large screen for transaction review, QR camera scanner, AAA battery or USB power, dual MicroSD, NFC, notes/passwords, Key Teleport, co-signing. Best for users who want the most signing options and on-device review.

**D Key 5 content focus:** pocketable, OLED, numeric keypad, Gorilla Glass, MicroSD, NFC, USB-C, Virtual Disk, same security foundation. Best for users who want portability and discreet storage.

**Product page acceptance criteria**

- Every spec matches the final hardware sheet. Mark unconfirmed specs as "TBD" internally and never publish them.
- Price, variants, and stock come from one source (store/CMS sync).
- The "required before setup" alert links to status, downloads, and verification.
- Comparison and "best for" statements are factual and dated.
- Structured data uses `Product` with price, currency, availability, and SKU.
- Mobile buy CTA stays reachable without covering content.

---

### 7.3 Feature landing pages

- **URLs:** `/features/nfc-push-tx`, `/features/anti-phishing-words`, `/features/co-signing`, `/features/trick-pins`. Add `/features/air-gapped-signing` and `/features/seed-tools` only if they have enough unique content.
- **Purpose:** Rank for feature searches and give a focused explanation that product pages can link to.
- **Template:** Hero (problem + outcome) → how it works in 3–5 steps → supported models → requirements → diagram → limits → docs link → CTA.

| Page | Must answer | Safety / limits note |
|---|---|---|
| NFC Push TX | How a phone with internet can broadcast a signed transaction from the device without a companion app | NFC does not make the signer internet-connected; review transaction on screen before signing |
| Anti-phishing words | How the two-part PIN shows words unique to the device and PIN prefix | Words are sensitive; never share them; memorise and verify every time |
| Co-Signing | How a second seed and spending policy enforce limits, destinations, timing, optional 2FA | Policy setup is advanced; test with small amounts; back up both seeds and policy |
| Trick PINs | Duress PIN, Countdown to Brick, Brick Me PIN, Login Countdown | Optional; can permanently destroy access; test the full flow before relying on it |

**Acceptance criteria:** each page names the supported models and firmware; includes a "not a substitute for a tested backup" limit; links to the relevant docs page.

---

### 7.4 Accessories and D-series ecosystem

- **URLs:** `/accessories/d-plate`, `/accessories/d-power`, `/accessories/d-card`, `/accessories/d-display`, `/accessories/d-tag`, `/accessories/d-stick`.
- **Purpose:** Sell supporting products and show how they fit the custody workflow.
- **Template:** Hero → use case → compatibility → specs → what's in the box → setup/use steps → FAQ → Buy.

| Product | Key content | Compatibility / limits |
|---|---|---|
| D Plate | Steel construction, 12 words per side / 24 total, etched and black-filled characters, 5×3 in size, storage and concealment tips | Works with any 12- or 24-word BIP-39 seed; does not store passphrases; user must verify spelling and order |
| D Power | 9V battery to USB, 5 V / 500 mA max, power-only (no data) | Powers low-power USB devices; not a charger for high-draw devices; check connector type |
| D Card | Industrial MicroSD, tested capacity and format, FAT32 ≤ 32 GB guidance | Not all cards work; list tested cards; backups are encrypted; card is not the seed itself |
| D Display | Bitcoin network and price display; requires Wi-Fi/internet; shows blocks and optionally a connected bearer device | Only launch if real; network and power requirements must be explicit |
| D Tag | NFC signing card for mobile wallet flows | Only launch if real; phone/app requirements and backup limits must be clear |
| D Stick | Physical bearer Bitcoin USB; spend by unsealing | Only launch if real; explain possession risk and unsealing consequence |

**Acceptance criteria:** no "coming soon" page without a dated plan; each accessory states what it does and does not protect; compatibility verified; Buy CTA matches stock.

---

### 7.5 Compare hub and comparison pages

- **URLs:** `/compare`, `/compare/d-key-7-vs-d-key-5`, `/compare/dire-key-vs-ledger-nano-x`, `/compare/dire-key-vs-trezor-safe-7`, `/compare/dire-key-vs-bitbox02`, `/compare/dire-key-vs-bitkey`, `/compare/dire-key-vs-keystone-3-pro`, `/compare/dire-key-vs-ledger-flex`, `/compare/dire-key-vs-tangem`, `/compare/why-dire-key-goes-beyond-signing`.
- **Purpose:** Help buyers compare without hype. Win on clear, dated, source-linked facts.
- **Hub sections:** hero; "Considering [brand]?" cards; internal comparison; competitor cards; price snapshot with date; method and limits; FAQ; CTA.
- **Detail template:** H1 "D Key 7 vs [Product]"; dated snapshot; quick summary; comparison table; where each device fits; key differences explained; source list with access dates; method; related comparisons; CTA.

**Required comparison rows (for each competitor):** Bitcoin-only or multi-asset; signing workflow and transports; required app/account; firmware transparency; secure elements; power; QR scanning; MicroSD; NFC; firmware verification; recovery/backup tools; coercion tools; multisig; seed tools; price (dated); availability.

**Comparison rules**

1. Cite the competitor's official product page or documentation, with access date.
2. State scope: "Based on official product pages checked on [date]; features can change."
3. Include a "Where [competitor] may fit better" row. This increases trust and accuracy.
4. Do not use competitor logos without permission unless legal approves nominative use.
5. Snapshots must expire. Re-check quarterly and after a competitor launch; show "Last checked" in the page header.
6. Do not copy the reference's comparison wording or table layout.

**Acceptance criteria:** every claim has a source or is flagged as Dire Key lab/verification data; price has a date; legal review completed; no "best" claim without a defined criterion.

---

### 7.6 Start hub and onboarding pages

- **URLs:** `/start`, `/start/first-run`, `/start/choose-model`, `/start/wallet-software`, `/start/backup-first`, `/start/firmware-update`.
- **Purpose:** Move a new owner from unopened box to a tested wallet with a small amount. This is the highest-trust content on the site.
- **Hub:** H1 "Start with a test amount, not your stack." Six steps with checkboxes; progress saved locally; hero CTA "Start first run"; links to quick docs; warning that this is a guide, not a backup.

| Page | Required sections | Must include |
|---|---|---|
| First run | 1. Inspect bag and device; 2. Set PIN and learn anti-phishing words; 3. Update firmware before seed; 4. Create seed with user entropy; 5. Write and verify backup; 6. Export watch-only wallet; 7. Receive and spend a small test amount; 8. Recovery drill | No seed entry into a website; test amount only; "stop if the address or fingerprint does not match" |
| Choose model | Side-by-side D Key 7 vs D Key 5: screen, input, QR, power, size, storage, advanced features, price; "choose D Key 7 if..." / "choose D Key 5 if..." | Link to compare page and both product pages |
| Wallet software | Why a signer needs coordinator software; recommended wallets; platform table; link to Wallet hub; no required app | Explain watch-only wallet; how PSBTs move; download only from official sites |
| Backup first | Seed words, passphrase backup separately, metal backup, encrypted MicroSD backup for settings, recovery drill; what to postpone (Trick PINs, Seed XOR, multisig) until basics are tested | Clear distinction: MicroSD backup is not a replacement for seed words; never store seed and passphrase together |
| Firmware update | Check status; download; verify SHA-256 and signature; copy to MicroSD or connect USB; install; confirm version; what to do if verification fails | "An update does not repair an existing weakened seed" if applicable; link to migration |

**Acceptance criteria:** steps tested on both models; every step has a visible outcome; critical warnings use the danger callout; works on mobile; printable; no account required.

---

### 7.7 Security section

- **URLs:** `/security`, `/security/status`, `/security/verification`, `/security/migrate`, `/security/report`, `/security/audits`, `/security/disclosures`, `/security/how-to-evaluate`.
- **Purpose:** Let a buyer, owner, or researcher check the exact security claim, the evidence behind it, the current release status, and what to do after an incident.
- **Tone:** Calm and precise. State what a control proves and what it does not prove.

#### 7.7.1 Security overview (`/security`)

| Section | Content |
|---|---|
| Hero | "Check the code, the firmware, and the device." Short explanation that verification means checking a specific control, not trusting a logo. |
| Current status card | Current recommended firmware for D Key 7 and D Key 5; last verified date; link to status, downloads, verification, migration. |
| Four checks | Read the source (if public), verify a firmware download, check Genuine/Caution before PIN entry, report a vulnerability privately. |
| Security model | Dual secure elements, signed boot, anti-phishing words, physical inspection, user entropy, air-gap workflow; each with a limit. |
| Evidence | Audits, reproducible builds, independent checks, disclosure history. Only real Dire Key evidence. |
| Know the limits | Air gap still parses untrusted transaction data; two chips do not protect a photographed seed; Bitcoin-only reduces scope but not all bugs; clear case does not replace source checks. |
| Start checklist | 8–10 steps from bag inspection to tested recovery; link to `/start`. |
| Found an issue? | Link to `/security/report`; private contact; do not post secrets publicly. |

#### 7.7.2 Current security status (`/security/status`)

This is the single source of truth for firmware status. The announcement bar, download cards, product alerts, and support pages should read from the same data.

| Block | Must include |
|---|---|
| Header | Status pill, "Last verified" date, H1 with current recommended versions, links to downloads and migration |
| Current recommended releases | Table: product, track, current version, release date, status, download link |
| Minimum safe releases | Table by product/track, with plain-language meaning |
| Advisory summary | What happened, what is affected, what is fixed, what users must do; no vague wording |
| "An update is not a migration" | Prominent callout if updating does not repair an existing weakened seed |
| What to do | Paths for: creating a new seed; using an existing seed; older hardware; passphrase wallets; multisig; dice-roll exception (if applicable) |
| Independent validation | Lab, scope, release versions, report link, date, and scope limits |
| Open follow-ups | Public list of unfinished remediation or compensation work, if any; owner and status |
| Timeline | Dated development and incident milestones, linked to commits/reports |
| Direct answers | 8–12 common questions in plain language |
| Change log | Dated changes to the status page itself |
| Machine-readable data | `/security/status.json` with schema, version, product, track, current, minimum safe, release date, download URL, advisory URL, last verified |

**Freshness:** a new release or advisory must update this page, the banner, and the download cards within 24 hours. Show the last verified date in the page header.

#### 7.7.3 Verify firmware (`/security/verification`)

Sections: why verify; what you need (hash tool, PGP tool, signed file); step-by-step to compare SHA-256 and verify the signature; how to confirm the installed version on the device; what each check proves; common failure reasons; official links; warning not to use random mirrors.

#### 7.7.4 Migrate a seed (`/security/migrate`)

Sections: "Does this apply to me?" decision table by model and generation path; imported vs on-device seed; passphrase wallets; multisig; BIP-85 children; prepare before moving funds; two-device path; one-device path; special wallets; final checklist; support note. Do not collect seed data. Add a "stop if fingerprint or address does not match" warning.

#### 7.7.5 Report a security issue (`/security/report`)

Sections: scope (hardware, firmware, signed boot, PIN, key handling, signing authorization); out of scope (spam, DoS, third-party sites, scanner output without proof); what to include (product, hardware revision, firmware version, preconditions, steps, proof of concept, impact, attribution); PGP-first coordination; keep it private; response process; discretionary bounty; contact `security@direkey.com`; link to canonical disclosure policy and security.txt.

#### 7.7.6 Audits, disclosures, and evaluation

- `/security/audits`: each report card shows lab, date, scope, releases covered, findings summary, remediation status, and PDF. State what was not covered.
- `/security/disclosures`: dated list of findings, status, fix, credit (if the reporter agrees). No inflated count as a score.
- `/security/how-to-evaluate`: vendor-neutral checklist for evaluating any signing device after an incident: scope, affected versions, fix, migration, evidence, and limits.

**Security acceptance criteria**

- Every claim links to evidence or is labelled as a Dire Key design statement.
- No "unhackable", "100% secure", "most secure", or "world's most trusted" without a defined method and current evidence.
- No copied COLDCARD incident data, audit conclusions, or contributor lists.
- If Dire Key has no audit or no known advisories yet, say so plainly; do not fake a trust signal.
- `status.json` validates against its schema and is covered by monitoring.

---

### 7.8 Downloads

- **URLs:** `/downloads`, `/downloads/d-key-7`, `/downloads/d-key-5`, `/downloads/recovery`, `/downloads/legacy`, `/downloads/all`. Add `/downloads/edge` only if an Edge track exists.
- **Purpose:** Safe, verifiable firmware and recovery files. No login, no email gate, no auto-install.

| Page | Required content |
|---|---|
| Downloads home | Top warning: "Update before wallet setup." Steps: inspect bag → set PIN → stop at main menu → install and verify recommended firmware before seed/restore. Current version cards for D Key 7 and D Key 5 with status, date, download, all files, release notes. Link to status and verification. |
| D Key 7 / D Key 5 pages | Latest recommended build; release notes; SHA-256; signature file; file size; release date; channel (Standard); previous versions in a collapsed table; system requirements; install steps; rollback warning. |
| Recovery files | Printable recovery cards, seed backup worksheet, passphrase backup sheet, fingerprint record sheet, tamper-evident bag log. Clearly label "not a backup by itself" where relevant. |
| Legacy downloads | Final supported version for legacy devices, migration notice to D Key 5 or D Key 7, and a clear "new hardware does not repair an old seed" warning. |
| All files | Searchable/filterable archive table: product, version, channel, release date, file, size, SHA-256, signatures, release notes. Pagination or virtualised list; downloads work without JavaScript. |

**Download rules**

1. Every binary has a SHA-256 hash and a detached or listed signature from the Dire Key release key.
2. Publish the PGP public key and fingerprint on `/security/verification`.
3. Never mix Standard and Edge builds on one card without a clear channel label.
4. The current version on this page must match `/security/status` and every product alert.
5. Release notes state security fixes first, then features, then breaking changes.
6. Serve files from Dire Key-controlled storage/CDN; no third-party file hosts.

**Acceptance criteria:** every download link returns 200; hashes match the artifacts; verification guide tested on Windows, macOS, and Linux; archive table accessible on mobile; no email capture.

---

### 7.9 Wallet hub (new, first-class section)

- **URLs:** `/wallet`, `/wallet/sparrow`, `/wallet/nunchuk`, `/wallet/electrum`, `/wallet/bluewallet`, `/wallet/cove`, `/wallet/specter`. Add more detail pages only when a tested guide exists.
- **Purpose:** Explain that a Dire Key is the signer, not the wallet app, and help the user choose compatible coordinator software without lock-in.
- **Research note:** the reference site has a compatible-wallets table inside Docs and a wallet-software support page, but no standalone Wallet hub in its sitemap. Dire Key turns this into a primary section and keeps one canonical compatibility table.

#### 7.9.1 Wallet hub sections

| Section | Content |
|---|---|
| Hero | H1: "Your signer. Your wallet software. Your choice." Explain signer vs coordinator in two sentences. CTAs: "Find a wallet" and "Read the no-lock-in explainer". |
| How it works diagram | Dire Key (keys, signing) ↔ PSBT / QR / MicroSD / NFC ↔ wallet software (watch-only, builds transactions, broadcasts) ↔ Bitcoin network. Show clearly that keys never go into the software. |
| What "no app lock-in" means | No required account or companion app for core setup; change software without changing signer; standard PSBT and BIP-39 recovery. State limits. |
| Wallet finder | Filters: platform (Windows, macOS, Linux, iOS, Android), transport (QR/BBQr, MicroSD, NFC, USB), multisig support, node support. Table updates live. Rows are not hidden without a filter; show "clear filters". |
| Recommended by user type | Beginner desktop, beginner mobile, multisig, own-node user, air-gap-only, business payments. Each card names 1–2 wallets and a guide. |
| All compatible wallets | Table with wallet, platforms, transports, multisig, node, notes, official link, guide. |
| Setup guides | Cards for Sparrow, Nunchuk, Electrum, BlueWallet, Cove, Specter. |
| Safety notes | Download from official sites; verify signatures where available; never type the seed into wallet software; keep firmware current; test with a small amount. |
| Wallet FAQ | "Do I need an app?", "Can I change wallets?", "Does the wallet hold my keys?", "Which wallet supports multisig?", "Does Dire Key work with a node?" |

#### 7.9.2 Draft compatibility table

Verify every row against current wallet versions before publishing. A check means "supported and tested by Dire Key"; a blank means "not verified", not "does not work".

| Wallet | Windows | macOS | Linux | iOS | Android | QR / BBQr | MicroSD | NFC | USB | Notes |
|---|---|---|---|---|---|---|---|---|---|---|
| Nunchuk | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | Mobile-first; single-sig and multisig |
| Sparrow | ✓ | ✓ | ✓ | — | — | ✓ | ✓ | — | ✓ | Desktop; node and private Electrum support |
| Bitcoin Core | ✓ | ✓ | ✓ | — | — | — | ✓ | — | ✓ | Full node; heavy download |
| Electrum | ✓ | ✓ | ✓ | — | ✓ | — | ✓ | — | ✓ | Long-established; plugins |
| BlueWallet | — | ✓ | — | ✓ | ✓ | ✓ | — | ✓ | — | Mobile-oriented |
| Casa | — | — | — | ✓ | ✓ | — | — | — | — | Subscription for multisig/services |
| Cove | — | — | — | ✓ | — | ✓ | — | ✓ | — | iOS wallet; verify current platform support |
| Fully Noded | — | ✓ | — | ✓ | — | — | — | — | ✓ | Apple-only; requires Bitcoin Core |
| Specter Desktop | ✓ | ✓ | ✓ | — | — | — | ✓ | — | ✓ | Desktop; Bitcoin Core; Tor options |
| Unchained | ✓ | ✓ | ✓ | — | — | — | ✓ | — | ✓ | Collaborative custody; services limited by state/country |
| Wasabi Wallet | ✓ | ✓ | ✓ | — | — | — | ✓ | — | ✓ | CoinJoin and Tor features; verify current status |
| Coldcore | — | ✓ | ✓ | — | — | — | ✓ | — | ✓ | Experimental; not for real funds |
| Theya | — | — | — | ✓ | — | — | — | — | — | iOS; subscription for multisig/services |

#### 7.9.3 Wallet detail page template

`/wallet/[slug]` sections: hero (wallet name, platform badges, "Get it from official site"); what it is best for; supported platforms and transports; what you need; step-by-step setup summary; watch-only export and first test; daily signing flow; multisig support; known limits; official link and version tested; link to full guide and support; back to Wallet hub.

**Wallet acceptance criteria**

- One canonical compatibility table. Remove duplicate tables from Docs/Support or have them point here.
- Every compatibility claim has a "tested with version" date and platform note.
- Third-party wallet names are used factually; no logos without permission; add trademark acknowledgment.
- The finder works with keyboard and screen reader; filters have text labels.
- No instruction asks for seed entry into the wallet software.

---

### 7.10 Bitcoin Loan hub (new, first-class section)

- **URL:** `/bitcoin-loan`
- **Purpose:** Explain Bitcoin-backed loans, the custody and liquidation risks, and refer qualified visitors to an independent partner. Dire Key does not lend, broker, underwrite, or hold collateral in v1.
- **Research note:** the reference site has no standalone loan page. Loans appear only in a partner description inside the compatible-wallets docs and are limited to select US states. Dire Key should own the education and referral experience, not the lending product.

| Section | Required content |
|---|---|
| Hero | H1: "Bitcoin-backed loans, explained before you borrow." Subcopy: "Dire Key does not lend money. We explain how these loans work and connect you to independent partners where available." Disclosure pill: "Not financial advice." |
| How it works | Six steps: eligibility → collateral (bitcoin) → custody or multisig arrangement → loan proceeds → interest and term → repayment or liquidation. |
| Custody models | Compare self-custody multisig with lender as co-signer vs centralized custody vs exchange credit. Who holds keys, who can move funds, what happens on default. |
| Is it for you? | Honest use cases (liquidity without selling, tax planning, business needs) and non-use cases (money you need soon, funds you cannot lose, unfamiliarity with collateral). |
| Eligibility | Partner-dependent: country/state, KYC, collateral type, loan size, credit review. Dire Key does not decide eligibility. Include "availability varies" and a partner link. |
| Costs | APR range, origination fee, custody fee, minimum/maximum term, liquidation fee. Always "varies by partner; see partner disclosure". No made-up rates. |
| Risks | Bitcoin price volatility, margin calls, liquidation, key loss, co-signer failure, partner insolvency, regulatory and tax consequences, no deposit insurance. Use a danger callout. |
| Partner block | Named partner (only after signed agreement), what they offer, jurisdictions, "Check eligibility with [partner]" external link, disclosure that Dire Key may receive compensation. |
| FAQ | Is Dire Key a lender? Do I keep my keys? What is LTV? What happens if Bitcoin falls? Can I repay early? What if the partner fails? What documents are needed? What does Dire Key collect? |
| Disclosures | Link to `/legal/loan-disclosure`; dated review; legal/partner approval; "not an offer or solicitation where prohibited". |

**Operating rules**

1. No loan application form, no SSN/tax ID, no income or bank data on Dire Key. The partner collects and controls that data under its own privacy policy.
2. No rates or approval promises unless the partner supplies approved, dated copy and legal signs off.
3. External partner links use `rel="sponsored nofollow"` where appropriate and show a clear "You are leaving direkey.com" notice.
4. Legal review is mandatory for every country where the page is available. Geo-gate or add region-specific disclosures if required.
5. If Dire Key later decides to lend directly, stop and create a separate licensed-product PRD.

**Acceptance criteria:** page does not imply Dire Key is a lender or advisor; risks are visible before the partner CTA; partner agreement and compensation disclosure are on file; page has a review date.

---

### 7.11 Docs (product manual)

- **URLs:** `/docs/...` — 69 reference URLs, mapped in Appendix A.
- **Purpose:** Be the complete official manual for D Key 7 and D Key 5: setup, seed, backup, signing, advanced features, spending policies, HSM, references, and version history.
- **Structure:** left navigation by group, search, table of contents, breadcrumbs, "Applies to" and "Last updated" at the top, previous/next links, and a feedback control.

| Docs group | Required coverage |
|---|---|
| Getting started | Quickstart, D Key 7 quickstart, beginner guide, ultra-quick, middle-ground, paranoid, PINs, master seed, ready to sign, send/receive |
| General | Firmware upgrade, settings, address explorer, verify address ownership, QR scanner, backups, NFC tools, Secure Notes & Passwords, multisig, airgap multisig |
| Seed management | BIP-39 passphrase, temporary seed, Seed Vault, Seed XOR, Codex32 and Shamir, BIP-85, seed functions |
| Advanced | Advanced/Tools menu, derivation paths, clone/migrate, migrate from another wallet, message signing, BIP-322, BIP-85 passwords, Trick PINs, descriptor export, descriptors with Bitcoin Core, dice-roll verification, paper wallets, WIF store, MicroSD 2FA, Key Teleport |
| Spending policies | Single-signer spending policy, Co-Signing, HSM mode and bunker; HSM users, rules, local codes, security, protocol, CLI |
| Developer | BSMS (BIP-129) |
| Community and video | Community guides index, how-to videos index |
| References | Specifications, hardware features, menu tree, compatible wallets (consolidate with Wallet hub), MicroSD, CLI tools, downloads, recovery cards, version history, troubleshooting, glossary |
| Advanced topics | Comparison with other wallets, D Key 5 vs legacy, D Key 7 overview |

**Docs content rules**

- Each page states which models and firmware versions it applies to.
- Screenshots show the Dire Key UI and new brand; no reference screenshots.
- Commands, menu paths, file names, and version numbers must be tested.
- Warnings for destructive actions (destroy seed, brick device, change PIN, install firmware) appear before the step.
- "Last updated" and "Reviewed by" are visible. Version history lives at `/docs/version-history`.
- Search indexes title, headings, and body; results show section and snippet.

**Acceptance criteria:** all 69 mapped docs pages exist or have an approved redirect; navigation matches the final information architecture; no orphan pages; every screenshot has alt text; all model-specific claims verified.

---

### 7.12 Learn (Bitcoin education)

- **URLs:** `/learn/...` — 57 reference URLs: 1 hub + 8 category pages + 48 articles, mapped in Appendix A.
- **Purpose:** Educate new users, rank for Bitcoin self-custody searches, and link naturally to products and guides without turning every article into an ad.
- **Hub:** eight category cards with title, description, article count, and latest update. Featured "Start here" path: What is Bitcoin → What is self-custody → What is a hardware wallet → How to store a seed phrase → How to verify a transaction.

| Category | Reference URL | Articles | Coverage |
|---|---|---:|---|
| Bitcoin Basics | `/learn/bitcoin-basics/` | 5 | What Bitcoin is, transactions, keys, wallets, what gives Bitcoin value |
| Why Self-Custody | `/learn/self-custody/` | 6 | Self-custody, exchange failures, threat models, custody options, bank risks, hardware wallets |
| How Bitcoin Works | `/learn/how-bitcoin-works/` | 7 | Wallets, private keys, public-key cryptography, addresses, hashes, seed phrases, derivation paths |
| Hardware Wallets | `/learn/hardware-wallets/` | 8 | Hardware wallets, hot vs cold, air-gapped signing, software wallets, multisig, 2-of-3, collaborative custody, PSBT |
| Seed Phrases | `/learn/seed-phrases/` | 7 | Storage, paper vs metal, metal backup, physical security, inheritance, passphrases, backup mistakes |
| Transaction Security | `/learn/transaction-security/` | 6 | Transaction security, UTXOs, address reuse, mempool, fees, verification |
| Bitcoin Privacy | `/learn/bitcoin-privacy/` | 5 | Privacy basics, CoinJoin, PayJoin, running a node, Tor |
| Advanced Concepts | `/learn/advanced-concepts/` | 4 | BIPs, key BIPs, air-gap methods, Bitcoin forks |

**Article template:** breadcrumb; category; H1; one-paragraph summary; byline and reviewed date; reading time; key takeaways; table of contents; body with original diagrams; examples; common mistakes; sources or further reading; related articles; soft CTA (guide or product) only where relevant; disclaimer that education is not financial advice.

**Editorial rules**

- Rewrite all 48 articles in original language. Do not translate or paraphrase sentence by sentence from the reference.
- No price predictions, investment advice, or "Bitcoin will" claims.
- Use neutral framing for privacy tools and forks. Explain risks and legal considerations.
- Every technical claim has a source or a note explaining it is a Dire Key explanation.
- Review dates must be real. Update articles when protocol standards or wallet behavior change.

**Acceptance criteria:** 48 original articles live; category counts match; internal links resolve; no orphan articles; sources block on technical pages; all diagrams have alt text.

---

---

### 7.13 Guides (step-by-step tutorials)

- **URLs:** `/guides` + 13 guide pages, mapped in Appendix A.
- **Purpose:** Teach a complete task with verified steps, screenshots, and checkpoints. Guides are more practical than Learn articles and more narrative than Docs.
- **Guide list:** Bitcoin self-custody; set up D Key 7; set up D Key 5; Dire Key + Sparrow; 2-of-3 multisig; QR signing; NFC signing; MicroSD signing; secure Trezor with Dire Key; secure SeedSigner with Dire Key; secure Keystone with Dire Key; secure Ledger with Dire Key; secure Tangem with Dire Key.
- **Template:** outcome (“By the end, you will have…”); time and difficulty; prerequisites; materials; before-you-start safety warning; numbered steps with screenshots and checkpoints; troubleshooting; next steps; reviewed date; feedback.

| Guide family | Must include |
|---|---|
| Getting started | What self-custody means; what to buy; how to choose wallet software; test amount; recovery drill |
| Setup | Bag inspection, PIN, anti-phishing words, firmware update, seed generation, backup quiz, first address |
| Wallet pairing | Official download source; watch-only export; address verification; first PSBT; broadcast |
| Signing | QR, NFC, and MicroSD each get a complete send-and-receive walkthrough; include fee and change review |
| Multisig | Why 2-of-3; key distribution; export xpubs; create policy; register on each device; test spend; recovery plan |
| Other devices | Honest limits: Dire Key can be an offline seed source for another wallet, but the other wallet's seed handling and phone/app risks remain |

**Acceptance criteria:** every guide tested on current firmware and wallet versions; screenshots show Dire Key branding; no realistic seed words; clear stop points; linked from Learn, Docs, Wallet, and Support.

---

### 7.14 Support

- **URLs:** `/support` plus 8 category hubs and 8 detail pages (17 URLs total).
  - Detail pages: start with Dire Key; help by model; backups and recovery; sign Bitcoin transactions; wallet software; firmware help; troubleshoot Dire Key; orders and shipping.
- **Purpose:** Resolve common issues without a ticket, and route unresolved cases to the right private channel.
- **Hub:** search, 8 category cards, "start here" shortcuts (first run, firmware, migration, orders), contact CTA, no-secret warning.
- **Category page template:** category intro; list of detail pages; top 3 FAQs; related docs/guides; contact CTA.
- **Detail page template:** "Applies to" and "Verified on"; symptom or task; step-by-step; "If it still fails"; what to send support; what never to send; related links.

**Contact and routing**

| Route | Use for | Rules |
|---|---|---|
| `support@direkey.com` / contact form | Orders, setup, compatibility, troubleshooting | Never ask for or accept seed, PIN, passphrase, private key, backup file, descriptor, xpub, or funded PSBT. Warn before submit. |
| `security@direkey.com` | Vulnerability reports | PGP-first for sensitive details; link to `/security/report`. |
| `orders@direkey.com` (if separate) | Order changes, shipping, returns | Verify order through order number and email; never post order details publicly. |
| Reseller contact | Authorized reseller applications | Link to `/resellers`; do not mix with customer support. |

- **Form fields:** name, email, order number (optional), product/model, firmware version (optional), topic, message, consent to privacy policy. Do not add fields that invite secrets.
- **Auto-reply:** confirms receipt, repeats the no-secret rule, gives expected response time, and links to status/downloads.
- **Service target:** first human response within 2 business days (adjust to real staffing). Show the target, not a fake 24/7 promise.
- **Helpdesk:** tag tickets by product, category, firmware, and resolution. Use tags for the support-deflection metric and FAQ updates.

**Acceptance criteria:** all support pages reachable from hub and footer; contact form tested; spam protection without blocking real users; no secrets stored in ticket fields; support article feedback measured.

---

### 7.15 FAQ

- **URL:** `/faq`
- **Purpose:** Answer the highest-volume questions in one searchable page with links to deeper docs. Keep answers short; link out for detail.
- **Features:** search box; category chips; accordion with deep-linkable anchors; "last reviewed" date; "Was this helpful?"; contact CTA; no-secret warning.

| Category | Required questions |
|---|---|
| Devices and models | How many seed words? Can I have multiple wallets? What is different in D Key 7 and D Key 5? Is an older model obsolete? Which blockchains are supported? Why MicroSD? Do I need MicroSD? Which colors exist? |
| Setup and PIN | Can I change my PIN? How do I connect to a computer? Where do I tap for NFC? Is there a factory reset? When does the PIN attempt counter reset? What if I forget my PIN? What are anti-phishing words? |
| Seed and backup | How do I back up? Can I use a BIP-39 passphrase? Where does entropy come from? What if I lose the passphrase? How do I test recovery? Paper or metal? |
| Signing and transactions | What is a PSBT? How do I verify a receive address? Is SegWit supported? Why are fees high? How does multisig work? How do I sign with QR, NFC, MicroSD, or USB? |
| Security and firmware | What secure element is used? Is the secure element used for Bitcoin signing? How do I update firmware? How do I verify a download? Is the firmware open source? How does Dire Key address malicious-signer risks? What is the current security status? |
| Wallet software | Do I need an app? Which wallets work? Can I change wallets later? How do I migrate from another hardware wallet? Which wallet supports multisig? |
| Orders and shipping | Where do you ship? How long does delivery take? Are shipments tracked? Who pays customs? What is the return policy? What is the warranty? How do I check an order? |
| Bitcoin loan | Does Dire Key offer loans? How does a partner loan work? Do I keep my keys? What is LTV? What happens if Bitcoin price falls? What does Dire Key collect? |

**FAQ rules**

- Current-model answers are verified; legacy behavior is labelled separately.
- Answers are 2–5 sentences plus a "Read more" link where a detailed guide exists.
- Do not include financial, legal, or tax advice. For loan questions, link to `/bitcoin-loan` and `/legal/loan-disclosure`.
- Do not duplicate long docs content. If an answer grows past one screen, move it to Docs or Support and leave a summary.
- Add `FAQPage` structured data only if policy allows; keep visible content accurate after Google's rich-result changes.

**Acceptance criteria:** all 8 categories present; search finds answers by keyword; anchors are stable; reviewed date visible; contact route does not ask for secrets.

---

### 7.16 About, company, and official links

| Page | URL | Required content |
|---|---|---|
| About | `/about` | Who we are; founding year and place (only if true); principles (Bitcoin-only, air-gapped, verifiable, self-custody); what we make; D-series ecosystem; open-source position (only if true); editorial team; official links; support warning |
| Contact | `/contact` | Support, security, orders, reseller, press routes; response target; PGP for security; no-secret warning; form or mailto links tested |
| Official links | `/official-links` | Exact domains, store URL, GitHub, security email, social accounts; “If a link is not here, verify before trusting it”; anti-phishing guidance |
| Resellers | `/resellers` | Authorized reseller policy; current reseller list/map if any; how to apply; warning that purchases from unauthorized resellers have no warranty or provenance support |
| Editorial policy | `/editorial-policy` | Bylines, review dates, source standards, corrections process, AI-use disclosure, sponsored content policy (loan partner disclosure) |
| Careers | `/careers` | Only if hiring; no fake culture content; link to open roles |

**Truth rules:** Do not claim “founded in 2012”, “made in Canada”, “Toronto”, or a specific company history unless Dire Key's real legal entity and operations match. Replace with verified facts. The reference company's history and locations are not part of the clone.

**Acceptance criteria:** legal entity name, address, and contact reachable; official links match actual accounts; no dead social icons; security page links to official-links page.

---

---

### 7.17 Legal and policies

- **URLs:** `/legal` plus the policy pages below.
- **Purpose:** Give users complete, current, easy-to-find terms in plain navigation, with the legal entity and jurisdiction clearly stated.
- **Template:** policy title; entity name; effective date and last updated; short plain-language summary box; table of contents; numbered sections; contact details; print stylesheet; version history/archive; “Previous versions” link.

#### 7.17.1 Policy set

| Policy | URL | Must cover | Launch need |
|---|---|---|---|
| Legal hub | `/legal` | All policies, effective dates, contact, version history | Must |
| Terms of Sale | `/legal/terms-of-sale` | Orders, shipping, payment, taxes, software licence, risk, warranty, liability, disputes | Must |
| Terms of Use | `/legal/terms-of-use` | Website use, acceptable use, IP, privacy, liability, disputes | Must |
| Privacy Policy | `/legal/privacy-policy` | Collection, use, sharing, cookies, retention, security, rights, transfers, contact | Must |
| Cookie Policy | `/legal/cookie-policy` | Categories, purposes, consent, how to manage, third-party tools | Must if non-essential cookies/tags run |
| Shipping Policy | `/legal/shipping-policy` | Regions, carriers, tracking, timing, customs/duties, lost/damaged parcels | Must |
| Returns and Refunds | `/legal/returns-refunds` | Eligibility, exclusions, process, timelines, refund method, defective items | Must |
| Warranty | `/legal/warranty` | Duration, coverage, exclusions, how to claim, local consumer rights | Must |
| Responsible Disclosure | `/legal/responsible-disclosure` | Scope, reporting, PGP, coordination, rewards, safe harbour where lawful | Must |
| Accessibility | `/accessibility` | Commitment, standard target, known limits, feedback route, scope | Must |
| Loan Disclosure | `/legal/loan-disclosure` | Dire Key is not lender/advisor; partner role; compensation; risks; jurisdiction limits | Must before loan page |
| Reseller Terms | `/legal/reseller-terms` | Authorized reseller rules, pricing, branding, warranty handling | If resellers exist |
| Gift Card Terms | `/legal/gift-card-terms` | Value, redemption, expiry, loss, fraud, program changes | If gift cards sold |
| Acceptable Use | `/legal/acceptable-use` | Prohibited conduct, sanctions, export, unlawful use | Recommended |
| Data Processing Addendum | `/legal/dpa` | B2B data processing terms | Only if B2B needs it |

#### 7.17.2 Policy text rule: do not copy the reference word for word

Coinkite's policy text is copyrighted and is tied to Coinkite Inc., Ontario law, Toronto arbitration, Canadian addresses, and COLDCARD/other Coinkite products. Copying it would create false legal statements and a copyright risk. **The PRD copies the coverage, clause structure, and user-facing rigor — not the sentences.**

If the business has written permission from Coinkite to reuse its text, legal must still: replace entity names, addresses, products, jurisdictions, contact details, dates, and any fact that differs; and re-review the whole document. Without written permission, do not use the text.

#### 7.17.3 Terms of Sale coverage map (reference has 28 clauses)

| # | Clause theme | Dire Key requirement |
|---:|---|---|
| 1 | Orders and shipment | Order acceptance, inventory/backorder, shipping terms, final-sale rule if used, link to Shipping Policy |
| 2 | Resellers | Reseller handles its own orders; contact reseller, not Dire Key; additional terms |
| 3 | Regional restrictions | Real restricted regions, shipping restrictions, age/capacity limits; do not copy “Quebec” unless true |
| 4 | Software licence | Limited licence; open-source licences prevail where they conflict; identify GPL/other licences accurately |
| 5 | Use of products | User responsible for transactions and legal compliance; Dire Key does not control network or transactions |
| 6 | Gift cards | Only if sold; prepayment, no cash value, secret-code responsibility, fraud, program changes |
| 7 | Transfer of products | Resale requires reseller agreement; user-to-user transfer responsibility |
| 8 | Restrictions | No misuse, reverse engineering limits, security research permitted under responsible disclosure |
| 9 | Representations and warranties | Capacity and authority to enter the agreement |
| 10 | Prices and payment | Prices at order time, prepayment, non-refundable rule if lawful, no combined offers, error correction |
| 11 | Taxes | Prices exclude taxes unless stated; buyer pays applicable taxes/duties |
| 12 | Ownership and feedback | IP remains with Dire Key/licensors; feedback licence; brand restrictions |
| 13 | Third-party products | User responsibility for computers, wallets, nodes, services; third-party terms |
| 14 | Confidentiality | Protect non-public information; legal disclosure exception |
| 15 | Privacy | Link to Privacy Policy; forms part of terms |
| 16 | Warranty disclaimer | As-is to the extent lawful; no uninterrupted/error-free promise; local rights preserved |
| 17 | Acknowledgement of risk | Key/PIN/seed loss, volatility, regulatory, tax, no insurance, physical possession risk |
| 18 | Limitation of liability | Cap at purchase price where lawful; no indirect/consequential damages; carve-outs required by law |
| 19 | Applicability | Limitations survive and apply to different claim types |
| 20 | Indemnification | User indemnifies Dire Key for misuse/breach, subject to law |
| 21 | Assignment | No assignment without consent; Dire Key may assign |
| 22 | Legal proceedings | Arbitration, venue, language, class-action waiver only where enforceable; consumer rights carve-outs |
| 23 | Choice of law | Real jurisdiction; conflict-of-law rules; CISG exclusion if desired |
| 24 | Entire agreement | Supersedes prior understandings; headings not controlling |
| 25 | Survival | Obligations that survive termination |
| 26 | Severability | Invalid clause severed; remaining terms stand |
| 27 | Amendments and waivers | Written amendment; no implied waiver |
| 28 | Notices | Real legal address, email, and method of notice |

#### 7.17.4 Terms of Use coverage map (reference has 15 clauses)

| # | Clause theme | Dire Key requirement |
|---:|---|---|
| 1 | Permitted use and restrictions | Personal/business use; no scraping, abuse, bypassing access controls, or security testing outside responsible disclosure |
| 2 | Changes | Right to change or suspend the site; notice method |
| 3 | Representations and warranties | Capacity and authority |
| 4 | Ownership | Site content, code, graphics, and feedback licence |
| 5 | Privacy | Link to Privacy Policy |
| 6 | Disclaimer and liability | As-is/available basis; liability limits |
| 7 | Indemnification | User indemnifies for misuse |
| 8 | Assignment | No transfer without consent |
| 9 | Legal proceedings | Arbitration/venue/class waiver where enforceable; carve-outs |
| 10 | Choice of law | Real jurisdiction |
| 11 | Entire agreement | Website terms vs Terms of Sale conflict rule |
| 12 | Survival | Obligations that survive |
| 13 | Severability | Invalid clause severed |
| 14 | Amendments and waivers | Written amendment; no implied waiver |
| 15 | Notices | Real contact method |

#### 7.17.5 Privacy Policy coverage map

Reference headings: what is personal information; what we collect; how we use it; how we safeguard it; how to update/correct/remove; questions. Dire Key must cover those and add the items modern privacy laws expect:

| Area | Required content |
|---|---|
| Scope and controller | Dire Key legal entity, contact, what products/sites/services the policy covers |
| Personal information collected | Account/order details, shipping, payment confirmation (not full card data), support messages, newsletter, analytics, device/browser data, cookie data |
| Sensitive data rule | Dire Key does not ask for seed, PIN, passphrase, private keys, or backup files; if a user sends them, delete/minimise per incident process |
| How collected | Forms, orders, cookies, support, newsletter, analytics, partner referrals |
| Purposes and legal bases | Fulfil orders, provide support, improve site, marketing consent, legal compliance, fraud prevention, security |
| Sharing | Processors (hosting, store, payment, shipping, email, helpdesk, analytics), professional advisers, authorities, corporate transactions; list categories and link to subprocessors |
| International transfers | Mechanism used (SCCs/adequacy) if data leaves the user's region |
| Retention | Specific periods or criteria by data type; deletion process |
| Security | Administrative, technical, physical safeguards; no absolute security claim |
| User rights | Access, correction, deletion, portability, objection, withdrawal, consent, non-discrimination; how to exercise; verification; complaint to regulator |
| Cookies | Link to Cookie Policy and preference center |
| Children | Age limit and no knowing collection |
| Changes | Versioning, effective date, material-change notice |
| Contact | Privacy email and postal address, response target |

#### 7.17.6 Other policy requirements

- **Responsible Disclosure:** scope, safe harbour where lawful, no public disclosure before coordination, PGP process, response target, discretionary bounty, out-of-scope list, contact. Mirror `/security/report`; canonical policy is the legal page.
- **Accessibility:** target WCAG 2.2 AA, scope (mostly own pages, excluding third-party store/videos/wallet apps unless stated), feedback route, response process, known limitations, review date.
- **Loan Disclosure:** Dire Key is not a lender, broker, or financial adviser; partner handles eligibility, underwriting, custody, and terms; compensation disclosure; jurisdiction limits; no offer where prohibited; links to partner terms and privacy policy; risk summary.
- **Shipping / Returns / Warranty:** consumer-friendly summaries with the legal detail. Do not hide “all sales final” only inside Terms of Sale. If returns are not accepted, say so clearly on product and checkout pages and explain local-law exceptions.
- **Cookie Policy:** necessary, functional, analytics, marketing categories; examples of tools; retention; consent withdrawal; region-specific banner.

#### 7.17.7 Policy operations

- One legal owner and one content owner per policy.
- Effective date and last-updated date; archive of previous versions.
- Footer links on every page, checkout links, and form links.
- Review annually, and whenever the entity, product, payment, shipping, privacy practice, or law changes.
- Counsel licensed in the operating jurisdiction signs off. This PRD is not legal advice.
- Do not publish “word-for-word” reference policies. Publish complete Dire Key policies with equivalent coverage.

**Acceptance criteria:** every policy page has real entity/address/contact; legal sign-off recorded; links work from footer and checkout; version archive present; no Coinkite text or Ontario-specific clause unless true; loan, cookie, shipping, and returns pages are live before their related features.

---

### 7.18 Store and commerce

- **URLs:** `/shop`, `/shop/d-key-7`, `/shop/d-key-5`, `/shop/bundles`, `/shop/accessories`, `/shop/merch`, `/cart`, `/checkout`, `/order/confirmation`, `/order/lookup`. Optional: `/shop/gift-cards`, `/account`.
- **Decision:** use a hosted commerce platform behind `/shop` or `shop.direkey.com`; keep brand, header, footer, and legal links consistent. If the platform cannot live on the main domain, keep the product pages on the main site and send Buy buttons to the matching store product.

| Page | Requirements |
|---|---|
| Shop home | Featured, bundles, D Key 7, D Key 5, accessories, merch. Clear shipping and Bitcoin payment note. Trust row: warranty, shipping, returns (only if true). |
| Category | Filters for model, price, availability; sort; product cards with price, stock, key features. |
| Store product | Gallery (3–5 images), title, price/compare-at price, stock, variants (color, bundle), quantity, Add to cart, Buy now, shipping estimate, warranty/returns summary, specs, compatibility, docs/downloads links, FAQ. |
| Bundles | Curated sets: First Wallet (device + D Card + D Plate), Multisig (2 or 3 devices + plates), Travel (device + D Power), Office (multi-device). Show exact contents and savings. |
| Cart | Line items, quantity, variant, remove, subtotal, estimated shipping/tax, promo code, trust links. Mixed pre-order/in-stock warnings. |
| Checkout | Guest checkout, email, shipping address, billing, shipping method, payment, order summary, terms/privacy checkbox, no account required. Hosted payment fields only. |
| Order confirmation | Order number, items, totals, shipping method, support link, next steps, no secrets. |
| Order lookup | Order number + email; status and tracking; rate-limited; no order details in URL. |
| Account (optional) | Order history and addresses only; no device keys, no wallet data, no seed storage. |

**Payments and pricing**

- Bitcoin on-chain (with expiry and confirmation policy) and card via a PCI-compliant hosted processor. Lightning optional.
- Optional Bitcoin discount (for example, a configured percentage) only if margin and accounting approve; never show a discount that checkout cannot apply.
- Prices, currencies, taxes, shipping, and stock are controlled by the commerce platform. Main-site product cards read from the same source or a scheduled sync.
- No price or stock claim on marketing pages without a timestamp or live sync.

**Order and post-purchase emails:** confirmation, payment received, shipped with tracking, delivered, refund/return instructions. Transactional emails must not ask for seed words or wallet details.

**Acceptance criteria:** test purchase for card and Bitcoin in sandbox; tax/shipping calculation checked for target regions; price sync verified; checkout accessible; refund path tested; order data retention matches Privacy Policy.

---

### 7.19 Blog, newsletter, and utility pages

| Item | Requirement |
|---|---|
| Blog | Use `blog.direkey.com` or `/blog`; same brand. If no editorial team, launch with release notes and security advisories only. Every post has author, date, and correction policy. |
| Newsletter | Email-only signup with clear purpose, double opt-in where required, consent record, unsubscribe in every email, link to Privacy Policy. No seed or wallet data. |
| 404 | Search, popular links (Products, Downloads, Security status, Wallet, Support), contact link. |
| 500 | Simple error page, no stack trace, link to status/social. |
| Accessibility | `/accessibility` statement and feedback form/email. |
| `security.txt` | `/.well-known/security.txt` with security email, policy URL, expiry, preferred languages. |
| `status.json` | `/security/status.json` machine-readable status feed. |
| `sitemap.xml` and `robots.txt` | Generated from the CMS; staging and checkout/account pages excluded as appropriate. |
| `llms.txt` | Optional plain-text index of key pages for AI tools; keep it accurate and link only to canonical pages. |
| RSS | Optional for blog; no broken feed links. |

---

---

## 8. Content model and editorial workflow

### 8.1 Core content types

| Entity | Key fields | Relationships |
|---|---|---|
| Product | Name, slug, model number, type, status, price reference/SKU, short description, hero, gallery, highlights, specs, in-the-box, variants, compatibility, docs, downloads, compare pages, FAQs, SEO fields, reviewedAt | Accessories, bundles, downloads, docs, comparisons |
| Accessory | Name, slug, status, price reference, gallery, use case, specs, compatibility, in-the-box, steps, FAQs, SEO fields | Products, bundles |
| DownloadRelease | Product, track, channel, version, release date, status, file name, file URL, size, SHA-256, signature URL, release notes, isCurrent, minimum safe, migration flag | Product, security status |
| SecurityStatus | Last verified, current releases, minimum safe releases, advisories, open items, timeline, change log, machine-readable JSON | Downloads, products, banners, docs |
| Advisory | Title, slug, date, severity, affected versions, fixed versions, summary, actions, migration link, updates | Security status, banner |
| ComparePage | Competitor, slug, last checked, sources, snapshot rows, fit notes, method, related | Products |
| Wallet | Name, slug, platforms, transports, multisig, node support, tested version, official URL, guide URL, notes, logo permission flag | Guides, support, products |
| FAQ | Question, slug, answer, category, applies to, reviewedAt, related URL, sort order | Products, wallet, loan, support |
| DocPage | Section, order, title, applies to, firmware versions, last updated, reviewed by, body, screenshots, previous/next | Product, downloads, support |
| LearnArticle | Category, title, slug, summary, author, reviewedAt, reading time, body, key takeaways, sources, related | Guides, products |
| Guide | Category, title, slug, outcome, time, difficulty, prerequisites, steps, screenshots, tested versions, reviewedAt | Wallet, docs, support |
| SupportPage | Category, title, applies to, verifiedOn, symptoms, steps, escalation, related | FAQ, docs, contact |
| LegalDocument | Title, entity, jurisdiction, effective date, last updated, version, summary, body, archive | Footer, checkout, forms |
| Banner | Message, severity, priority, start/end, link, dismissible | Security status, product alerts |
| Partner | Name, loan jurisdiction, disclosure, URL, compensation flag, contract reference | Loan page, legal |
| Redirect | Source path, destination, status code, reason, expiry | All |
| SiteSettings | Entity details, emails, addresses, social links, analytics IDs, consent config | Global |

### 8.2 Workflow and roles

1. **Draft** — author creates content in the CMS.
2. **Fact check** — product/engineering confirms specs, versions, menu paths, and screenshots.
3. **Security review** — security owner confirms claims, evidence links, and limits.
4. **Legal review** — legal or external counsel confirms policies, comparisons, loan copy, and required disclosures.
5. **Approved → Scheduled → Published.**
6. **Archived** — old versions stay accessible for policies and release history.

| Role | Owns |
|---|---|
| Product owner | Scope, roadmap, page parity, final sign-off |
| Content lead | Editorial calendar, voice, page quality, migration tracker |
| Product/engineering | Specs, firmware versions, screenshots, functional claims |
| Security owner | Status page, advisories, audits, disclosure, evidence |
| Legal counsel | Policies, terms, loan disclosure, comparisons, privacy |
| Design lead | Design system, prototypes, accessibility |
| Web lead | CMS, frontend, store integration, performance, analytics |
| Support lead | Support articles, FAQ input, helpdesk tags |

### 8.3 Freshness rules

| Content | Update trigger | Owner |
|---|---|---|
| Security status, banner, downloads | New release, advisory, or correction; within 24 hours | Security + web |
| Download hashes/signatures | Every release | Release engineering |
| Product specs/prices/stock | Product or price change | Product + commerce |
| Comparisons | Quarterly, and after a competitor's major release | Content + product |
| FAQ and support articles | Monthly review from ticket tags; quarterly full review | Support + content |
| Docs and Guides | Every firmware or wallet version change; reviewed date updated | Content + engineering |
| Policies | Annually, and on any legal/entity/product/practice change | Legal |
| Learn articles | Annually, and when standards or wallet behavior change | Editorial |

---

## 9. Technical requirements

### 9.1 Recommended architecture

No stack exists in the workspace yet. Pick one stack and keep the public marketing site static-first.

| Layer | Requirement | Suggested option |
|---|---|---|
| Frontend | Static-rendered or ISR pages, responsive, accessible, fast | Next.js or Astro |
| CMS | Structured content, preview, roles, schedules, version history | Sanity, Payload, or Contentful |
| Commerce | Hosted catalog, cart, checkout, tax, shipping, refunds | Shopify or equivalent |
| Search | Index docs, Learn, Guides, Support, FAQ, products; fast and typo-tolerant | Pagefind (static) or Algolia |
| Files | Firmware, PDFs, images; CDN; immutable URLs; checksums | S3/R2 + CDN |
| Forms | Support, contact, newsletter, accessibility feedback; spam protection; no secrets | Helpdesk form + double opt-in email tool |
| Analytics | Consent-gated, privacy-friendly; no PII in event names | Plausible, Fathom, or GA4 with consent |
| Error/uptime | Client error reporting, uptime checks, alerting | Sentry or equivalent + uptime monitor |
| Hosting | Global CDN, WAF, DDoS protection, automatic TLS, preview deploys | Vercel, Cloudflare, or equivalent |

### 9.2 Performance budgets

| Metric | Budget |
|---|---|
| LCP (mobile p75) | ≤ 2.5 s |
| INP (mobile p75) | ≤ 200 ms |
| CLS | ≤ 0.1 |
| Initial JS | ≤ 200 KB compressed on marketing pages |
| Fonts | WOFF2, self-hosted, subset, `font-display: swap`, max 3 families/weights |
| Images | AVIF/WebP, responsive `srcset`, explicit width/height, lazy load below fold |
| Hero image | Preload only the LCP image; no hero video on mobile |
| Third-party scripts | Load after consent; no chat widget or heatmap on legal/support pages |
| Uptime | 99.9% target for marketing and downloads |

### 9.3 Security requirements

- HTTPS everywhere, HSTS, secure cookies, CSP, X-Content-Type-Options, Referrer-Policy, Permissions-Policy.
- TLS and DNS with registrar lock, DNSSEC if supported, SPF/DKIM/DMARC for email, MTA-STS if possible.
- WAF, rate limiting on forms, search, order lookup, and login; bot protection without trapping real users.
- CMS and commerce admin protected with SSO or 2FA, least privilege, audit logs, and session expiry.
- No seed, PIN, passphrase, private key, backup file, or descriptor fields anywhere. Never log request bodies on support/contact forms.
- Firmware files stored immutably; checksums and signatures generated at release; publish only after verification.
- Backups: CMS daily, commerce per platform policy, database point-in-time recovery, quarterly restore test.
- Vulnerability management: dependency scanning, secret scanning, patching SLAs (critical 7 days, high 30 days), annual penetration test of website and forms.
- Incident response: named owner, contact tree, rollback plan, status-page update template, 72-hour breach assessment where privacy law requires.
- `security.txt` published; security email monitored; PGP key published.

### 9.4 SEO requirements

| Item | Requirement |
|---|---|
| Titles/meta | Unique per page; template patterns; no keyword stuffing |
| Canonicals | Self-referencing; strip tracking parameters; one URL per topic |
| Open Graph / Twitter | Image, title, description for every page; 1200×630; brand template |
| Structured data | `Organization`, `WebSite`, `BreadcrumbList`, `Product` (offer, price, availability), `TechArticle`/`Article`, `HowTo` for guides, `FAQPage` where eligible |
| Sitemap | XML sitemap index for pages, docs, learn, guides, products; exclude cart/checkout/account |
| Robots | Allow public content; `noindex` staging, search results, order lookup, checkout |
| Redirects | 301 map for renamed pages; 410 for removed pages; no redirect chains |
| Internal links | Every docs/learn/guide links to related pages and one clear next step; no orphan pages |
| International | English v1; `hreflang` only when translations exist |
| Content decay | Quarterly refresh of comparisons, prices, firmware references, and “best” claims |

### 9.5 Analytics events

| Event | Properties | Notes |
|---|---|---|
| `product_cta_click` | product, location, destination | Hero, product card, footer |
| `store_click` | product, price_shown, page | Buy buttons |
| `download_start` | product, version, file_type | Do not log full URL if signed |
| `verification_guide_click` | product, source_page | Security/downloads |
| `start_step_view` | step, product | Start hub |
| `faq_open` | question_id, category | No free-text query |
| `wallet_filter_use` | filter_type, value_count | No personal data |
| `wallet_outbound_click` | wallet, destination | Official site clicks |
| `loan_partner_click` | partner, page_section | No financial data |
| `support_form_submit` | topic, product, has_order_number | Never log message body |
| `search_submit` | result_count, scope, clicked_type | Aggregate only |
| `consent_update` | categories | Store consent record |

### 9.6 `status.json` example shape

```json
{
  "schemaVersion": "1.0",
  "lastVerified": "2026-12-17",
  "releases": [
    {
      "product": "D Key 7",
      "track": "standard",
      "current": "1.0.0",
      "minimumSafe": "1.0.0",
      "releaseDate": "2026-12-01",
      "status": "current",
      "downloadUrl": "/downloads/d-key-7",
      "advisoryUrl": null
    }
  ],
  "advisories": []
}
```

Replace example versions with real values. The page, banner, and download cards must all read from this source or the same CMS record.

### 9.7 Environments and CI

- Local, staging (password-protected, `noindex`), and production.
- CI on every pull request: typecheck, lint, broken-link check, build, Lighthouse budget check, axe accessibility check, and a smoke test for product CTA → store and download links.
- Preview deployment for every content release; product/legal/security sign-off recorded in the ticket.
- No secrets in client bundles; environment variables managed in the host; least-privilege API keys.
- Release notes and rollback plan for every production deploy.

---

## 10. Design system, accessibility, and content design

### 10.1 Design tokens

| Token | Value | Use |
|---|---|---|
| `color.canvas` | `#F7F7F2` | Page background |
| `color.panel` | `#ECECE5` | Section and card background |
| `color.ink` | `#0B0D0C` | Headings, primary buttons, body text |
| `color.muted` | `#5B6470` | Secondary text, captions |
| `color.accent` | `#FF4D00` | Highlights, one CTA style, active states |
| `color.danger` | `#C81E1E` | Destructive warnings only |
| `color.success` | `#15803D` | Verified/success states only |
| `color.border` | `#D4D4CC` | Dividers, table borders |
| `font.display` | Archivo (700/800) | H1/H2, CTA labels |
| `font.body` | IBM Plex Sans (400/500/600) | Body, UI |
| `font.mono` | IBM Plex Mono (400/500) | Versions, hashes, specs, code |
| `radius` | 2–4 px | Buttons, cards, inputs; no large pills except status chips |
| `space` | 4, 8, 12, 16, 24, 32, 48, 64, 96 px | Layout rhythm |
| `container` | 1200 px max, 24 px gutter | Main content |
| `focus` | 2 px accent outline + 2 px offset | All interactive elements |

**Prohibited styles:** glassmorphism, neon glow, gradient orbs, floating 3D blobs, stock smiling people, generic AI illustrations, auto-rotating carousels, scroll-jacking, and animated counters. The site should look like a precise instrument, not a generic SaaS page.

### 10.2 Layout and components

- 12-column desktop grid; 4-column tablet; single column mobile.
- Breakpoints: 360, 768, 1024, 1440 px. Test at 320 px width and 200% zoom.
- Buttons: primary black fill/white text; secondary white with black border; accent used for one high-priority action per view; destructive actions never styled as primary.
- Cards: 1 px border, no shadow by default; product cards may use a subtle hard offset shadow.
- Tables: sticky header on long tables; horizontal scroll with visible affordance; row headers; source note beneath.
- Forms: visible labels, helper text, inline errors, no placeholder-only labels, 44 px touch targets.
- Icons: original 1.5 px line set; never use a competitor's icons.

### 10.3 Accessibility requirements (WCAG 2.2 AA)

- Semantic landmarks: header, nav, main, aside, footer; one H1 per page; logical heading order.
- Skip link; visible focus; no keyboard traps; menus and accordions work with Enter/Space/Escape/Arrow keys.
- Text contrast ≥ 4.5:1; large text ≥ 3:1; non-text UI ≥ 3:1. Accent orange text on white is checked carefully; use black text on orange if needed.
- Status is never shown by color alone: add text and icon.
- Images and diagrams have meaningful alt text; decorative images are empty alt.
- Videos have captions and transcripts; no autoplay with sound.
- Forms have programmatic labels, error summaries, and accessible error messages.
- Zoom to 200% without loss of content; reflow at 320 px; no two-dimensional scrolling for body text.
- Motion respects `prefers-reduced-motion`; no flashing content.
- Target size at least 24×24 CSS px for all controls (44×44 preferred on touch).
- Accessible authentication: no puzzle that blocks password managers; none needed on marketing site.
- Accessibility statement with feedback route; test with keyboard, NVDA or VoiceOver, and 200% zoom.

### 10.4 Content design

- Write the conclusion first. Each page answers one main question in the first screen.
- Use short sentences and active voice. Define technical terms on first use.
- Put the risk and next action next to the step that creates the risk.
- Do not use fear to sell. Do not hide limits in a footnote.
- Use tables for comparisons and specs; bullets for steps; numbered lists only for sequential actions.
- Every page ends with a clear next step: buy, start, verify, read, or contact support.

---

## 11. Content production and migration plan

### 11.1 Content waves

| Wave | Scope | Approx. pages | Exit criteria |
|---|---|---:|---|
| Wave 0 — Source of truth | Brand guide, product fact sheets, legal entity, security evidence, pricing/stock, contact routes, API/CMS setup | 0 | Fact sheet signed by product, engineering, security, legal |
| Wave 1 — Core site | Home, D Key 7, D Key 5, feature pages, compare hub, start hub, security overview/status/downloads, wallet hub, FAQ, about, contact, legal core, 404 | 30 | A visitor can choose, buy, start, and verify safely; legal core live |
| Wave 2 — Depth | Docs (69), Learn (57), Guides (14), Support (17), comparison detail pages (9), remaining legal, accessibility | 170 | Parity tracker shows every reference URL mapped; all critical pages published |
| Wave 3 — Commerce and extras | Store, bundles, loan page, secondary products, blog/newsletter, launch polish | 20–30 | End-to-end purchase and referral tested; launch checklist complete |

### 11.2 Content volume and effort

The reference site is a full content property, not a brochure. A realistic estimate is **120,000–200,000 words of original English copy**, plus **200–350 original screenshots and diagrams**. This is why Wave 2 needs dedicated writers and subject-matter reviewers. Do not publish unreviewed AI drafts, especially on seed, security, legal, or financial topics.

| Content type | Original words (guide) | Screenshots/diagrams | Reviewer |
|---|---:|---|---|
| Product page | 900–1,500 | 6–12 | Product + security |
| Security status/advisory | 600–1,500 | 0–3 | Security + legal |
| Docs page | 600–2,500 | 2–10 | Engineering |
| Learn article | 1,000–2,000 | 2–6 | Editorial + technical |
| Guide | 1,200–2,500 | 8–20 | Support + engineering |
| Support article | 300–800 | 1–5 | Support |
| Comparison | 1,200–2,500 | 0–2 tables | Product + legal |
| Policy | Per counsel | 0 | Legal |

### 11.3 Page parity tracker

Create a spreadsheet from Appendix A with these columns: Reference URL, Page type, Proposed Dire Key URL, Action (Rewrite / Consolidate / Redirect / Drop), Owner, Priority, Status, Reviewer, Due date, Notes. A page is not “done” until the owner, reviewer, and legal/security sign-off (where required) are recorded.

### 11.4 Copy and asset rules

- Start from facts and user questions, not from the reference paragraph. Never paraphrase sentence by sentence.
- Reuse public standards and protocol names (BIP-39, PSBT, BIP-85, Seed XOR, NFC, etc.) accurately.
- Build original diagrams in the Dire Key design system. Do not trace reference illustrations.
- Take new screenshots and product renders. Do not crop, recolour, or edit reference images.
- For every claim, record the source in the CMS `sources` field.
- Legal policies are drafted by counsel from a questionnaire and this coverage map. Do not use machine translation or copy-paste from another company.

### 11.5 Localization

English is the source language for v1. When adding a language: translate navigation, product pages, Start, Security, Downloads, FAQ, policies, and support first; keep firmware file names, commands, and technical terms unchanged; use professional review for legal and security content; add `hreflang` and localized sitemaps.

---

---

## 12. Delivery phases and launch checklist

### 12.1 Phases

| Phase | Weeks | Scope | Exit criteria |
|---|---|---|---|
| Phase 0 — Foundation | 1–2 | Brand basics, legal entity and policy brief, product fact sheets, security evidence inventory, final IA, content model, CMS and commerce selection, page parity tracker | All four source-of-truth sign-offs: product, engineering, security, legal. Sitemap and templates approved. |
| Phase 1 — Core site | 3–7 | Design system; home; D Key 7 and D Key 5; feature pages; compare hub; Start; security overview/status/downloads/verification/migrate/report; wallet hub; FAQ; about/contact; legal core; search; analytics; staging | A user can choose, buy, start, verify, and find support. Critical pages pass accessibility and performance checks. Legal core published on staging. |
| Phase 2 — Content depth | 8–12 | All Docs, Learn, Guides, Support, comparison details, wallet detail pages, remaining legal, accessibility statement, store pages, email templates | Appendix A tracker: every reference URL is rewritten, consolidated, redirected, or approved to drop. Store sandbox purchase passes. |
| Phase 3 — Extras and launch | 13–16 | Bitcoin Loan page and partner legal, secondary products, bundles, blog/newsletter if in scope, full QA, SEO migration, UAT, production launch | Launch checklist complete; legal/security/product sign-off; rollback plan tested. |

**Dependencies:** product specs and firmware versions; legal entity and counsel; security evidence; partner agreement for loan; store/payment account; shipping and return rules; domain and email setup.

### 12.2 Launch checklist

**Content and mapping**
- [ ] Appendix A parity tracker shows 100% mapped and approved.
- [ ] No COLDCARD/Coinkite names, logos, images, copy, or claims remain.
- [ ] Product names all start with D and match the naming rules.
- [ ] Prices, stock, and variants match the store.
- [ ] Every page has title, meta description, H1, OG image, canonical.
- [ ] Review dates, bylines, “Applies to” labels, and sources are present where required.

**Security and downloads**
- [ ] Current firmware, minimum safe versions, and advisory copy verified by security.
- [ ] Download links, SHA-256 hashes, signatures, and file sizes tested.
- [ ] Verification guide tested on Windows, macOS, Linux.
- [ ] Banner reads from the same source as the status page.
- [ ] No page or form asks for seed, PIN, passphrase, private key, or backup files.

**Legal and privacy**
- [ ] Terms of Sale, Terms of Use, Privacy, Cookies, Shipping, Returns, Warranty, Responsible Disclosure, Accessibility, Loan Disclosure live with real entity and contact.
- [ ] Footer and checkout legal links work.
- [ ] Cookie consent blocks non-essential scripts until opt-in where required.
- [ ] Privacy request route tested.
- [ ] Loan page and partner disclosures approved for every target jurisdiction.

**Commerce**
- [ ] Test card purchase and test Bitcoin purchase complete.
- [ ] Tax, shipping, and currency calculations checked for target regions.
- [ ] Refund/return flow tested.
- [ ] Order emails and order lookup tested.
- [ ] Restricted regions and shipping exclusions enforced.

**Technical and SEO**
- [ ] HTTPS/HSTS/CSP/security headers verified.
- [ ] Sitemap, robots, redirects, canonical tags, structured data validated.
- [ ] Search works across products, docs, Learn, Guides, Support, FAQ.
- [ ] 404/500 pages tested.
- [ ] Staging is `noindex` and password-protected.
- [ ] Performance budgets pass on mobile.
- [ ] Backups and rollback tested.
- [ ] Uptime, error, and form monitoring live.

**Accessibility and content QA**
- [ ] Automated axe check passes with 0 critical issues.
- [ ] Keyboard-only walkthrough passes for nav, search, filters, FAQ, forms, tables.
- [ ] Screen reader spot check on home, product, Start, Downloads, Wallet.
- [ ] 200% zoom and 320 px width checks pass.
- [ ] All images have appropriate alt text; videos have captions.
- [ ] No placeholder text, lorem ipsum, broken links, or empty pages.

**Analytics and governance**
- [ ] Event tracking verified for product CTA, store click, download, FAQ, wallet filter, loan partner click, support form.
- [ ] Consent records working; no PII in analytics.
- [ ] CMS roles, 2FA, and audit log enabled.
- [ ] Content owners and review calendar assigned.

### 12.3 Post-launch cadence

| Cadence | Task |
|---|---|
| Daily first 2 weeks | Error monitoring, form deliverability, broken links, support tags, conversion |
| Weekly | Security status and downloads sync; new support questions turned into FAQ/docs; content publishing |
| Monthly | Price/stock audit, product CTA conversion, search report, accessibility issue triage |
| Quarterly | Comparison refresh, FAQ full review, link audit, performance/accessibility recheck, legal review triggers |
| Annually | Full policy review, privacy program review, penetration test, content archive cleanup |

---

## 13. QA and acceptance matrix

### 13.1 Area-level must-pass checks

| Area | Must-pass check | Evidence |
|---|---|---|
| Navigation | Every primary nav and footer link resolves; active states correct; mobile menu keyboard accessible | Crawl + manual test |
| Home | Hero CTA → product → store path works; prices match; LCP within budget | Lighthouse + E2E test |
| Product pages | Specs match fact sheet; variant/price/stock match store; Buy CTA works; alert links correct | Product sign-off + E2E |
| Compare | Every claim sourced and dated; “where competitor fits” present; legal review | Source log + legal sign-off |
| Start | Steps work on both models; warnings correct; printable; no secret collection | Device test + print check |
| Security | Status, downloads, banner, and product alerts share one source of truth; evidence links live | Security sign-off + status.json validation |
| Downloads | All files return 200; hashes and signatures match; verification guide tested | Release engineering sign-off |
| Wallet | Compatibility table dated; filters work; no seed entry instructions; official links correct | Manual test + link check |
| Loan | Not an offer; risks before CTA; partner disclosure; no application form; legal review | Legal/partner sign-off |
| Docs/Learn/Guides/Support | Original content; applies-to labels; search; internal links; alt text | Content QA + crawl |
| FAQ | Categories, search, anchors, reviewed date; answers link to correct docs | Content QA |
| Legal | Entity, jurisdiction, contact real; version archive; footer/checkout links | Legal sign-off |
| Store | Purchase, refund, order lookup, emails, tax/shipping | Sandbox E2E + finance check |
| Accessibility | WCAG 2.2 AA checks; keyboard and screen reader spot checks | Audit report |
| Performance | Mobile p75 budgets pass | Lighthouse/RUM |
| Analytics | Events fire once; consent respected; no PII | Debug view + privacy review |

### 13.2 Definition of Done for every page

1. Mapped to a reference URL or approved as a new page.
2. Original copy; no copied or closely paraphrased reference text.
3. Correct brand, product names, and model availability.
4. Mobile and desktop layouts checked.
5. Title, meta, H1, canonical, OG image, structured data where relevant.
6. Internal links, CTAs, and downloads tested.
7. Accessibility checks passed.
8. Required review recorded (product, security, legal, or editorial).
9. Review date and owner set in CMS.
10. Analytics events verified.

### 13.3 Critical end-to-end scenarios

1. New visitor lands on Home → opens D Key 7 → sees price/stock → clicks Buy → completes sandbox checkout.
2. New owner opens Start → follows first-run steps → downloads firmware → verifies hash → reaches backup guide.
3. Existing owner sees security banner → opens status → checks affected versions → follows migration guide.
4. Visitor searches for “Sparrow” → opens Wallet page → filters desktop/QR → clicks official wallet link and setup guide.
5. Visitor opens Bitcoin Loan → reads risks → clicks partner link → sees external-link notice; no financial data entered on Dire Key.
6. User with a problem opens Support → reads article → submits form; no secret fields; auto-reply includes warning.
7. User opens FAQ → searches “passphrase” → expands answer → follows “Read more” to docs.
8. User rejects non-essential cookies → analytics and marketing scripts do not load; site still works.

---

## 14. Risks and mitigations

| Risk | Impact | Likelihood | Mitigation |
|---|---|---|---|
| Copying reference content, images, or legal text | Copyright/trademark claim; takedown; loss of trust | High if unchecked | Original-content rule; legal review; asset register; no copy-paste from reference; verify claims |
| Copying security/audit claims that Dire Key cannot prove | Regulatory/consumer harm; trust damage | High | Evidence-first CMS fields; security sign-off; publish limits; no inherited stats |
| Loan page treated as a lending offer | Licensing/regulatory breach | Medium | Partner-only model; legal review; geo-disclosures; no application or financial data on site |
| Missing product facts or specs | Wrong content, returns, support load | High | Fact sheets signed before writing; TBD fields blocked from publish |
| Content volume delays launch | Partial site, stale pages | High | Phased waves; parity tracker; priority tiers; launch core first, depth after |
| Firmware/status mismatch across pages | User installs wrong file or misses migration | High | Single source `status.json`; 24-hour update rule; CI consistency check |
| Store disconnected from brand site | Trust drop, price mismatch, legal gaps | Medium | Unified domain/subdomain; price sync; shared footer/policies; test purchase |
| Privacy/consent gaps | Regulatory complaint; payment/marketplace issues | Medium | Consent manager; data map; privacy policy; cookie policy; processor list; DSR process |
| Accessibility debt | Exclusion; legal risk; poor UX | Medium | WCAG 2.2 AA in design system; CI axe; manual testing; accessible statement |
| SEO loss during migration | Traffic drop | Low/medium (new domain) | 301 map, sitemap, canonical, content parity, Search Console monitoring |
| Third-party wallet/partner changes | Stale compatibility or loan copy | Medium | Dated review; automated link checks; named owners; quarterly refresh |
| Domain/email impersonation | Phishing, user loss | Medium | Official-links page, DMARC/DKIM/SPF, monitoring, clear “we never ask for seeds” message |

---

## 15. Open decisions

| # | Decision | Needed by | Recommended default |
|---|---|---|---|
| 1 | Legal entity name, jurisdiction, address, support/privacy contacts | Phase 0 | Real operating entity; do not borrow reference details |
| 2 | Domain and store domain (`direkey.com`, `/shop` vs `shop.`) | Phase 0 | `direkey.com` + `/shop` or `shop.direkey.com` |
| 3 | Final prices, currencies, shipping countries, tax setup | Phase 1 | USD first; add regions after fulfillment is ready |
| 4 | D Key 7 and D Key 5 final specs, colors, box contents, SKUs, stock | Phase 0 | Lock before product copy |
| 5 | Firmware open-source status, license, repo, reproducible builds, PGP key | Phase 0 | Publish only if process is real; otherwise say “closed” clearly |
| 6 | Audits and evidence available at launch | Phase 0 | Publish scope and limits; do not fake |
| 7 | Edge track and legacy product support | Phase 1 | Standard D Key 7/D Key 5 only for v1; legacy archive optional |
| 8 | D Display, D Tag, D Stick roadmap | Phase 1 | Omit unless shipping or dated plan exists |
| 9 | Loan partner and permitted jurisdictions | Phase 3 | Partner-only; no direct lending; legal review first |
| 10 | Support email, helpdesk, response target, PGP key | Phase 0 | `support@` and `security@` on Dire Key domain; 2 business days |
| 11 | Payment processor, Bitcoin/Lightning support, discount | Phase 1 | Hosted card + Bitcoin on-chain; Lightning optional |
| 12 | Cookie consent regions and analytics tool | Phase 1 | Consent-gated analytics; reject-all option |
| 13 | Blog/newsletter platform and editorial owner | Phase 2 | Blog only if release notes/security posts can be maintained |
| 14 | Localization roadmap | After launch | English v1; add languages from data |
| 15 | Reseller program | Phase 2 | Publish policy and contact only if program exists |

---

## Appendix A: Complete reference page inventory and Dire Key mapping

Research source: `https://coldcard.com/sitemap.xml` (200 unique URLs) retrieved on 17 December 2026. The mapping below is the build checklist. “Legacy/decide” means the page should be dropped or redirected unless Dire Key supports the old product. All retained pages require original Dire Key content.

**Inventory check:** 200 reference URLs mapped: 74 core, 69 docs, and 57 learn URLs.

### A1. Marketing, product, security, downloads, wallet, support, and company pages (74 URLs)

| # | Reference path | Page type | Proposed Dire Key path | Action |
|---:|---|---|---|---|
| 1 | `/` | Home | `/` | Rewrite; primary conversion page |
| 2 | `/about` | About | `/about` | Rewrite in Dire Key |
| 3 | `/about-pushtx` | Feature page | `/features/nfc-push-tx` | Rewrite as feature landing page |
| 4 | `/anti-phishing-words` | Feature page | `/features/anti-phishing-words` | Rewrite as feature landing page |
| 5 | `/ccc-feature` | Feature page | `/features/co-signing` | Rewrite as feature landing page |
| 6 | `/compare/` | Compare hub | `/compare/` | Rewrite; dated and source-linked |
| 7 | `/compare/coldcard-q-vs-mk5` | Comparison | `/compare/d-key-7-vs-d-key-5` | Rewrite; dated and source-linked |
| 8 | `/compare/coldcard-vs-bitbox02` | Comparison | `/compare/dire-key-vs-bitbox02` | Rewrite; dated and source-linked |
| 9 | `/compare/coldcard-vs-bitkey` | Comparison | `/compare/dire-key-vs-bitkey` | Rewrite; dated and source-linked |
| 10 | `/compare/coldcard-vs-keystone-3-pro` | Comparison | `/compare/dire-key-vs-keystone-3-pro` | Rewrite; dated and source-linked |
| 11 | `/compare/coldcard-vs-ledger-flex` | Comparison | `/compare/dire-key-vs-ledger-flex` | Rewrite; dated and source-linked |
| 12 | `/compare/coldcard-vs-ledger-nano-x` | Comparison | `/compare/dire-key-vs-ledger-nano-x` | Rewrite; dated and source-linked |
| 13 | `/compare/coldcard-vs-tangem` | Comparison | `/compare/dire-key-vs-tangem` | Rewrite; dated and source-linked |
| 14 | `/compare/coldcard-vs-trezor-safe-7` | Comparison | `/compare/dire-key-vs-trezor-safe-7` | Rewrite; dated and source-linked |
| 15 | `/compare/why-coldcard-goes-beyond-signing` | Comparison | `/compare/why-dire-key-goes-beyond-signing` | Rewrite; dated and source-linked |
| 16 | `/downloads` | Downloads hub | `/downloads` | Publish signed build + checksum |
| 17 | `/downloads/all` | Downloads page | `/downloads/all` | Publish signed build + checksum |
| 18 | `/downloads/edge` | Downloads page | `/downloads/edge` | Only if Edge track exists |
| 19 | `/downloads/mk` | Downloads page | `/downloads/d-key-5` | Publish signed build + checksum |
| 20 | `/downloads/mk1` | Downloads page | `/downloads/legacy` | Legacy: archive/drop or 301; decide |
| 21 | `/downloads/mk3` | Downloads page | `/downloads/legacy` | Legacy: archive/drop or 301; decide |
| 22 | `/downloads/mk4` | Downloads page | `/downloads/legacy` | Legacy: archive/drop or 301; decide |
| 23 | `/downloads/q1` | Downloads page | `/downloads/d-key-7` | Publish signed build + checksum |
| 24 | `/downloads/recovery` | Downloads page | `/downloads/recovery` | Publish signed build + checksum |
| 25 | `/duress-pin` | Feature page | `/features/trick-pins` | Rewrite as feature landing page |
| 26 | `/faq` | FAQ | `/faq` | Rewrite in Dire Key |
| 27 | `/guides/` | Guides hub | `/guides/` | Rewrite and retest on devices |
| 28 | `/guides/advanced/coldcard-multisig-setup` | Guide | `/guides/advanced/dire-key-multisig-setup` | Rewrite and retest on devices |
| 29 | `/guides/getting-started/bitcoin-self-custody-guide` | Guide | `/guides/getting-started/bitcoin-self-custody-guide` | Rewrite and retest on devices |
| 30 | `/guides/secure-trezor-with-coldcard` | Guide | `/guides/secure-trezor-with-dire-key` | Rewrite and retest on devices |
| 31 | `/guides/setup/coldcard-mk5-setup` | Guide | `/guides/setup/d-key-5-setup` | Rewrite and retest on devices |
| 32 | `/guides/setup/coldcard-q-setup` | Guide | `/guides/setup/d-key-7-setup` | Rewrite and retest on devices |
| 33 | `/guides/using-coldcard/coldcard-microsd-signing` | Guide | `/guides/using-dire-key/microsd-signing` | Rewrite and retest on devices |
| 34 | `/guides/using-coldcard/coldcard-nfc-signing` | Guide | `/guides/using-dire-key/nfc-signing` | Rewrite and retest on devices |
| 35 | `/guides/using-coldcard/coldcard-qr-signing` | Guide | `/guides/using-dire-key/qr-signing` | Rewrite and retest on devices |
| 36 | `/guides/wallets/coldcard-sparrow-wallet-setup` | Guide | `/guides/wallets/dire-key-sparrow-wallet-setup` | Rewrite and retest on devices |
| 37 | `/guides/wallets/secure-keystone-with-coldcard` | Guide | `/guides/wallets/secure-keystone-with-dire-key` | Rewrite and retest on devices |
| 38 | `/guides/wallets/secure-ledger-with-coldcard` | Guide | `/guides/wallets/secure-ledger-with-dire-key` | Rewrite and retest on devices |
| 39 | `/guides/wallets/secure-seedsigner-with-coldcard` | Guide | `/guides/wallets/secure-seedsigner-with-dire-key` | Rewrite and retest on devices |
| 40 | `/guides/wallets/secure-tangem-with-coldcard` | Guide | `/guides/wallets/secure-tangem-with-dire-key` | Rewrite and retest on devices |
| 41 | `/mk4` | Product page | `/d-key-5` | Legacy: 301 to /d-key-5; decide |
| 42 | `/mk5` | Product page | `/d-key-5` | Rewrite as compact product page |
| 43 | `/q` | Product page | `/d-key-7` | Rewrite as flagship product page |
| 44 | `/resources/` | Resources hub | `/resources/` | Rewrite as small resources hub |
| 45 | `/resources/accessibility/` | Accessibility | `/accessibility/` | Consolidate into /accessibility |
| 46 | `/resources/accessibility/website-accessibility` | Accessibility | `/accessibility/` | Consolidate into /accessibility |
| 47 | `/resources/security/` | Security resource | `/security/` | Consolidate into /security pages |
| 48 | `/resources/security/coldcard-security-and-verification` | Security resource | `/security/verification` | Consolidate into /security pages |
| 49 | `/resources/security/how-to-evaluate-a-bitcoin-hardware-wallet-after-a-security-incident` | Security resource | `/security/how-to-evaluate` | Consolidate into /security pages |
| 50 | `/resources/security/report-a-security-issue` | Security resource | `/security/report` | Consolidate into /security pages |
| 51 | `/security/migrate` | Migration guide | `/security/migrate` | Rewrite migration guide |
| 52 | `/security/status` | Security status | `/security/status` | Live status; single source of truth |
| 53 | `/start/` | Start hub | `/start/` | Rewrite and test on both models |
| 54 | `/start/backup-first/` | Start page | `/start/backup-first/` | Rewrite and test on both models |
| 55 | `/start/first-run/` | Start page | `/start/first-run/` | Rewrite and test on both models |
| 56 | `/start/no-app-lock-in/` | Start page | `/start/wallet-software/` | Rewrite and test on both models |
| 57 | `/start/q-vs-mk5/` | Start page | `/start/d-key-7-vs-d-key-5/` | Rewrite and test on both models |
| 58 | `/support/` | Support hub | `/support/` | Rewrite support hub |
| 59 | `/support/backups-recovery/` | Support category | `/support/backups-recovery/` | Rewrite for Dire Key support |
| 60 | `/support/backups-recovery/backups-and-recovery` | Support article | `/support/backups-recovery/backups-and-recovery` | Rewrite for Dire Key support |
| 61 | `/support/firmware/` | Support category | `/support/firmware/` | Rewrite for Dire Key support |
| 62 | `/support/firmware/firmware-help` | Support article | `/support/firmware/firmware-help` | Rewrite for Dire Key support |
| 63 | `/support/getting-started/` | Support category | `/support/getting-started/` | Rewrite for Dire Key support |
| 64 | `/support/getting-started/start-with-coldcard` | Support article | `/support/getting-started/start-with-dire-key` | Rewrite for Dire Key support |
| 65 | `/support/models/` | Support category | `/support/models/` | Rewrite for Dire Key support |
| 66 | `/support/models/help-by-model` | Support article | `/support/models/help-by-model` | Rewrite for Dire Key support |
| 67 | `/support/orders/` | Support category | `/support/orders/` | Rewrite for Dire Key support |
| 68 | `/support/orders/orders-and-shipping` | Support article | `/support/orders/orders-and-shipping` | Rewrite for Dire Key support |
| 69 | `/support/signing/` | Support category | `/support/signing/` | Rewrite for Dire Key support |
| 70 | `/support/signing/sign-bitcoin-transactions` | Support article | `/support/signing/sign-bitcoin-transactions` | Rewrite for Dire Key support |
| 71 | `/support/software/` | Support category | `/wallet/` | Consolidate into /wallet |
| 72 | `/support/software/wallet-software` | Support article | `/wallet/` | Consolidate into /wallet |
| 73 | `/support/troubleshooting/` | Support category | `/support/troubleshooting/` | Rewrite for Dire Key support |
| 74 | `/support/troubleshooting/troubleshoot-coldcard` | Support article | `/support/troubleshooting/troubleshoot-dire-key` | Rewrite for Dire Key support |

### A2. Documentation pages (69 URLs)

| # | Reference path | Page type | Proposed Dire Key path | Action |
|---:|---|---|---|---|
| 1 | `/docs/` | Docs hub | `/docs/` | Rewrite for Dire Key |
| 2 | `/docs/address-explorer/` | Docs article | `/docs/address-explorer/` | Rewrite for Dire Key |
| 3 | `/docs/advanced-topics/` | Docs article | `/docs/advanced-topics/` | Rewrite for Dire Key |
| 4 | `/docs/advanced/` | Docs article | `/docs/advanced/` | Rewrite for Dire Key |
| 5 | `/docs/airgap-multisig/` | Docs article | `/docs/airgap-multisig/` | Rewrite for Dire Key |
| 6 | `/docs/backups/` | Docs article | `/docs/backups/` | Rewrite for Dire Key |
| 7 | `/docs/beginner/` | Docs article | `/docs/beginner/` | Rewrite for Dire Key |
| 8 | `/docs/bip322/` | Docs article | `/docs/bip322/` | Rewrite for Dire Key |
| 9 | `/docs/bip85-passwords/` | Docs article | `/docs/bip85-passwords/` | Rewrite for Dire Key |
| 10 | `/docs/bip85/` | Docs article | `/docs/bip85/` | Rewrite for Dire Key |
| 11 | `/docs/bitcoin-core-2of2desc/` | Docs article | `/docs/bitcoin-core-2of2desc/` | Rewrite for Dire Key |
| 12 | `/docs/bsms/` | Docs article | `/docs/bsms/` | Rewrite for Dire Key |
| 13 | `/docs/cli/` | Docs article | `/docs/cli/` | Rewrite for Dire Key |
| 14 | `/docs/clone-coldcard/` | Docs article | `/docs/clone-dire-key/` | Rewrite for Dire Key |
| 15 | `/docs/codex32/` | Docs article | `/docs/codex32/` | Rewrite for Dire Key |
| 16 | `/docs/coldcard-cosigning/` | Docs article | `/docs/dire-key-cosigning/` | Rewrite for Dire Key |
| 17 | `/docs/coldcard-mk4/` | Docs article | `/docs/legacy-hardware/` | Legacy: archive/drop or 301; decide |
| 18 | `/docs/coldcard-mk5/` | Docs article | `/docs/d-key-5/` | Rewrite for Dire Key |
| 19 | `/docs/coldcard-q/` | Docs article | `/docs/d-key-7/` | Rewrite for Dire Key |
| 20 | `/docs/community-guides/` | Docs article | `/docs/community-guides/` | Rewrite for Dire Key |
| 21 | `/docs/compatible-wallets/` | Docs article | `/wallet/` | Consolidate into /wallet (new hub) |
| 22 | `/docs/descriptor_export/` | Docs article | `/docs/descriptor_export/` | Rewrite for Dire Key |
| 23 | `/docs/downloads/` | Docs article | `/downloads/` | Rewrite for Dire Key |
| 24 | `/docs/glossary/` | Docs article | `/docs/glossary/` | Rewrite for Dire Key |
| 25 | `/docs/hardware/` | Docs article | `/docs/hardware/` | Rewrite for Dire Key |
| 26 | `/docs/how-to-videos/` | Docs article | `/docs/how-to-videos/` | Rewrite for Dire Key |
| 27 | `/docs/hsm/` | Docs article | `/docs/hsm/` | Rewrite for Dire Key |
| 28 | `/docs/hsm/cli/` | Docs article | `/docs/hsm/cli/` | Rewrite for Dire Key |
| 29 | `/docs/hsm/local-codes/` | Docs article | `/docs/hsm/local-codes/` | Rewrite for Dire Key |
| 30 | `/docs/hsm/protocol/` | Docs article | `/docs/hsm/protocol/` | Rewrite for Dire Key |
| 31 | `/docs/hsm/rules/` | Docs article | `/docs/hsm/rules/` | Rewrite for Dire Key |
| 32 | `/docs/hsm/security/` | Docs article | `/docs/hsm/security/` | Rewrite for Dire Key |
| 33 | `/docs/hsm/users/` | Docs article | `/docs/hsm/users/` | Rewrite for Dire Key |
| 34 | `/docs/key-teleport/` | Docs article | `/docs/key-teleport/` | Rewrite for Dire Key |
| 35 | `/docs/learn/` | Docs article | `/docs/feature-guides/` | Rewrite for Dire Key |
| 36 | `/docs/master-seed/` | Docs article | `/docs/master-seed/` | Rewrite for Dire Key |
| 37 | `/docs/menu-tree/` | Docs article | `/docs/menu-tree/` | Rewrite for Dire Key |
| 38 | `/docs/message-signing/` | Docs article | `/docs/message-signing/` | Rewrite for Dire Key |
| 39 | `/docs/microsd-2fa/` | Docs article | `/docs/microsd-2fa/` | Rewrite for Dire Key |
| 40 | `/docs/microsd/` | Docs article | `/docs/microsd/` | Rewrite for Dire Key |
| 41 | `/docs/middle-ground/` | Docs article | `/docs/middle-ground/` | Rewrite for Dire Key |
| 42 | `/docs/migrate-wallet/` | Docs article | `/docs/migrate-wallet/` | Rewrite for Dire Key |
| 43 | `/docs/multisig/` | Docs article | `/docs/multisig/` | Rewrite for Dire Key |
| 44 | `/docs/nfc-tools/` | Docs article | `/docs/nfc-tools/` | Rewrite for Dire Key |
| 45 | `/docs/paper-wallets/` | Docs article | `/docs/paper-wallets/` | Rewrite for Dire Key |
| 46 | `/docs/paranoid/` | Docs article | `/docs/paranoid/` | Rewrite for Dire Key |
| 47 | `/docs/passphrase/` | Docs article | `/docs/passphrase/` | Rewrite for Dire Key |
| 48 | `/docs/paths/` | Docs article | `/docs/paths/` | Rewrite for Dire Key |
| 49 | `/docs/physical-notes/` | Docs article | `/docs/physical-notes/` | Rewrite for Dire Key |
| 50 | `/docs/pins/` | Docs article | `/docs/pins/` | Rewrite for Dire Key |
| 51 | `/docs/q-quick/` | Docs article | `/docs/d-key-7-quick/` | Rewrite for Dire Key |
| 52 | `/docs/qr-scanner/` | Docs article | `/docs/qr-scanner/` | Rewrite for Dire Key |
| 53 | `/docs/quick/` | Docs article | `/docs/quick/` | Rewrite for Dire Key |
| 54 | `/docs/ready-to-sign/` | Docs article | `/docs/ready-to-sign/` | Rewrite for Dire Key |
| 55 | `/docs/recovery-cards/` | Docs article | `/downloads/recovery/` | Rewrite for Dire Key |
| 56 | `/docs/secure_notes/` | Docs article | `/docs/secure_notes/` | Rewrite for Dire Key |
| 57 | `/docs/seedxor/` | Docs article | `/docs/seedxor/` | Rewrite for Dire Key |
| 58 | `/docs/send-receive-btc/` | Docs article | `/docs/send-receive-btc/` | Rewrite for Dire Key |
| 59 | `/docs/settings/` | Docs article | `/docs/settings/` | Rewrite for Dire Key |
| 60 | `/docs/specs/` | Docs article | `/docs/specs/` | Rewrite for Dire Key |
| 61 | `/docs/sssp/` | Docs article | `/docs/sssp/` | Rewrite for Dire Key |
| 62 | `/docs/temporary-seeds/` | Docs article | `/docs/temporary-seeds/` | Rewrite for Dire Key |
| 63 | `/docs/trouble/` | Docs article | `/docs/trouble/` | Rewrite for Dire Key |
| 64 | `/docs/ultra-quick/` | Docs article | `/docs/ultra-quick/` | Rewrite for Dire Key |
| 65 | `/docs/upgrade/` | Docs article | `/docs/upgrade/` | Rewrite for Dire Key |
| 66 | `/docs/verify-address-ownership/` | Docs article | `/docs/verify-address-ownership/` | Rewrite for Dire Key |
| 67 | `/docs/verifying-dice-roll-math/` | Docs article | `/docs/verifying-dice-roll-math/` | Rewrite for Dire Key |
| 68 | `/docs/version-history/` | Docs article | `/docs/version-history/` | Rewrite for Dire Key |
| 69 | `/docs/wif-store/` | Docs article | `/docs/wif-store/` | Rewrite for Dire Key |

### A3. Learn pages (57 URLs)

| # | Reference path | Page type | Proposed Dire Key path | Action |
|---:|---|---|---|---|
| 1 | `/learn/` | Learn hub | `/learn/` | Rewrite hub and category navigation |
| 2 | `/learn/advanced-concepts/` | Learn category | `/learn/advanced-concepts/` | Rewrite category |
| 3 | `/learn/advanced-concepts/air-gap-signing-methods` | Learn article | `/learn/advanced-concepts/air-gap-signing-methods` | Write original article |
| 4 | `/learn/advanced-concepts/bitcoin-forks` | Learn article | `/learn/advanced-concepts/bitcoin-forks` | Write original article |
| 5 | `/learn/advanced-concepts/bitcoin-improvement-proposals` | Learn article | `/learn/advanced-concepts/bitcoin-improvement-proposals` | Write original article |
| 6 | `/learn/advanced-concepts/key-bitcoin-bips` | Learn article | `/learn/advanced-concepts/key-bitcoin-bips` | Write original article |
| 7 | `/learn/bitcoin-basics/` | Learn category | `/learn/bitcoin-basics/` | Rewrite category |
| 8 | `/learn/bitcoin-basics/how-bitcoin-transactions-work` | Learn article | `/learn/bitcoin-basics/how-bitcoin-transactions-work` | Write original article |
| 9 | `/learn/bitcoin-basics/private-keys-and-public-keys` | Learn article | `/learn/bitcoin-basics/private-keys-and-public-keys` | Write original article |
| 10 | `/learn/bitcoin-basics/what-gives-bitcoin-value` | Learn article | `/learn/bitcoin-basics/what-gives-bitcoin-value` | Write original article |
| 11 | `/learn/bitcoin-basics/what-is-a-bitcoin-wallet` | Learn article | `/learn/bitcoin-basics/what-is-a-bitcoin-wallet` | Write original article |
| 12 | `/learn/bitcoin-basics/what-is-bitcoin` | Learn article | `/learn/bitcoin-basics/what-is-bitcoin` | Write original article |
| 13 | `/learn/bitcoin-privacy/` | Learn category | `/learn/bitcoin-privacy/` | Rewrite category |
| 14 | `/learn/bitcoin-privacy/bitcoin-privacy` | Learn article | `/learn/bitcoin-privacy/bitcoin-privacy` | Write original article |
| 15 | `/learn/bitcoin-privacy/run-bitcoin-node` | Learn article | `/learn/bitcoin-privacy/run-bitcoin-node` | Write original article |
| 16 | `/learn/bitcoin-privacy/tor-bitcoin` | Learn article | `/learn/bitcoin-privacy/tor-bitcoin` | Write original article |
| 17 | `/learn/bitcoin-privacy/what-is-coinjoin` | Learn article | `/learn/bitcoin-privacy/what-is-coinjoin` | Write original article |
| 18 | `/learn/bitcoin-privacy/what-is-payjoin` | Learn article | `/learn/bitcoin-privacy/what-is-payjoin` | Write original article |
| 19 | `/learn/hardware-wallets/` | Learn category | `/learn/hardware-wallets/` | Rewrite category |
| 20 | `/learn/hardware-wallets/2-of-3-multisig` | Learn article | `/learn/hardware-wallets/2-of-3-multisig` | Write original article |
| 21 | `/learn/hardware-wallets/air-gapped-signing` | Learn article | `/learn/hardware-wallets/air-gapped-signing` | Write original article |
| 22 | `/learn/hardware-wallets/bitcoin-multisig` | Learn article | `/learn/hardware-wallets/bitcoin-multisig` | Write original article |
| 23 | `/learn/hardware-wallets/bitcoin-software-wallet` | Learn article | `/learn/hardware-wallets/bitcoin-software-wallet` | Write original article |
| 24 | `/learn/hardware-wallets/collaborative-custody-bitcoin` | Learn article | `/learn/hardware-wallets/collaborative-custody-bitcoin` | Write original article |
| 25 | `/learn/hardware-wallets/hot-wallet-vs-cold-wallet` | Learn article | `/learn/hardware-wallets/hot-wallet-vs-cold-wallet` | Write original article |
| 26 | `/learn/hardware-wallets/what-is-a-hardware-wallet` | Learn article | `/learn/hardware-wallets/what-is-a-hardware-wallet` | Write original article |
| 27 | `/learn/hardware-wallets/what-is-a-psbt` | Learn article | `/learn/hardware-wallets/what-is-a-psbt` | Write original article |
| 28 | `/learn/how-bitcoin-works/` | Learn category | `/learn/how-bitcoin-works/` | Rewrite category |
| 29 | `/learn/how-bitcoin-works/bitcoin-derivation-paths` | Learn article | `/learn/how-bitcoin-works/bitcoin-derivation-paths` | Write original article |
| 30 | `/learn/how-bitcoin-works/bitcoin-hash-functions` | Learn article | `/learn/how-bitcoin-works/bitcoin-hash-functions` | Write original article |
| 31 | `/learn/how-bitcoin-works/bitcoin-private-key` | Learn article | `/learn/how-bitcoin-works/bitcoin-private-key` | Write original article |
| 32 | `/learn/how-bitcoin-works/how-bitcoin-wallets-work` | Learn article | `/learn/how-bitcoin-works/how-bitcoin-wallets-work` | Write original article |
| 33 | `/learn/how-bitcoin-works/public-key-cryptography-bitcoin` | Learn article | `/learn/how-bitcoin-works/public-key-cryptography-bitcoin` | Write original article |
| 34 | `/learn/how-bitcoin-works/what-is-a-bitcoin-address` | Learn article | `/learn/how-bitcoin-works/what-is-a-bitcoin-address` | Write original article |
| 35 | `/learn/how-bitcoin-works/what-is-a-seed-phrase` | Learn article | `/learn/how-bitcoin-works/what-is-a-seed-phrase` | Write original article |
| 36 | `/learn/seed-phrases/` | Learn category | `/learn/seed-phrases/` | Rewrite category |
| 37 | `/learn/seed-phrases/bitcoin-backup-mistakes` | Learn article | `/learn/seed-phrases/bitcoin-backup-mistakes` | Write original article |
| 38 | `/learn/seed-phrases/bitcoin-inheritance-planning` | Learn article | `/learn/seed-phrases/bitcoin-inheritance-planning` | Write original article |
| 39 | `/learn/seed-phrases/bitcoin-passphrase` | Learn article | `/learn/seed-phrases/bitcoin-passphrase` | Write original article |
| 40 | `/learn/seed-phrases/how-to-store-seed-phrase` | Learn article | `/learn/seed-phrases/how-to-store-seed-phrase` | Write original article |
| 41 | `/learn/seed-phrases/metal-seed-backup` | Learn article | `/learn/seed-phrases/metal-seed-backup` | Write original article |
| 42 | `/learn/seed-phrases/paper-vs-metal-seed-backup` | Learn article | `/learn/seed-phrases/paper-vs-metal-seed-backup` | Write original article |
| 43 | `/learn/seed-phrases/seed-phrase-physical-security` | Learn article | `/learn/seed-phrases/seed-phrase-physical-security` | Write original article |
| 44 | `/learn/self-custody/` | Learn category | `/learn/self-custody/` | Rewrite category |
| 45 | `/learn/self-custody/bitcoin-custody-options` | Learn article | `/learn/self-custody/bitcoin-custody-options` | Write original article |
| 46 | `/learn/self-custody/bitcoin-exchange-failures` | Learn article | `/learn/self-custody/bitcoin-exchange-failures` | Write original article |
| 47 | `/learn/self-custody/bitcoin-security-threat-models` | Learn article | `/learn/self-custody/bitcoin-security-threat-models` | Write original article |
| 48 | `/learn/self-custody/risks-of-holding-cash-in-a-bank` | Learn article | `/learn/self-custody/risks-of-holding-cash-in-a-bank` | Write original article |
| 49 | `/learn/self-custody/what-is-bitcoin-self-custody` | Learn article | `/learn/self-custody/what-is-bitcoin-self-custody` | Write original article |
| 50 | `/learn/self-custody/why-use-a-hardware-wallet` | Learn article | `/learn/self-custody/why-use-a-hardware-wallet` | Write original article |
| 51 | `/learn/transaction-security/` | Learn category | `/learn/transaction-security/` | Rewrite category |
| 52 | `/learn/transaction-security/bitcoin-address-reuse` | Learn article | `/learn/transaction-security/bitcoin-address-reuse` | Write original article |
| 53 | `/learn/transaction-security/bitcoin-mempool` | Learn article | `/learn/transaction-security/bitcoin-mempool` | Write original article |
| 54 | `/learn/transaction-security/bitcoin-transaction-fees` | Learn article | `/learn/transaction-security/bitcoin-transaction-fees` | Write original article |
| 55 | `/learn/transaction-security/bitcoin-transaction-security` | Learn article | `/learn/transaction-security/bitcoin-transaction-security` | Write original article |
| 56 | `/learn/transaction-security/bitcoin-transaction-verification` | Learn article | `/learn/transaction-security/bitcoin-transaction-verification` | Write original article |
| 57 | `/learn/transaction-security/bitcoin-utxo-management` | Learn article | `/learn/transaction-security/bitcoin-utxo-management` | Write original article |

---

## Appendix B: Research sources

All sources were reviewed on 17 December 2026 for structure, features, and policy coverage only. No reference text is reused as final Dire Key copy.

| Source | Use in research |
|---|---|
| `https://coldcard.com/sitemap.xml` | Complete 200-URL inventory |
| `https://coldcard.com/` | Homepage sections, navigation, visual language, footer |
| `https://coldcard.com/q`, `/mk5` | Product page structure, spec categories, warnings, feature depth |
| `https://coldcard.com/downloads` | Version cards, channels, archive model, verification flow |
| `https://coldcard.com/faq` | FAQ topics and answer depth |
| `https://coldcard.com/security/status` | Security status page structure, advisories, change log, machine-readable status |
| `https://coldcard.com/resources/security/coldcard-security-and-verification` | Security overview, evidence, limits, checklist |
| `https://coldcard.com/security/migrate` | Migration guide structure and safety patterns |
| `https://coldcard.com/resources/security/report-a-security-issue` | Disclosure page structure and scope |
| `https://coldcard.com/compare/` | Comparison hub and detail page model |
| `https://coldcard.com/start/` | Onboarding checklist structure |
| `https://coldcard.com/support/` | Support categories and task-based help model |
| `https://coldcard.com/learn/`, `/guides/` | Learn categories, article counts, guide model |
| `https://coldcard.com/docs/` | Documentation groups, search, navigation, references |
| `https://coldcard.com/about` | About/company/editorial/official-links patterns |
| `https://coldcard.com/legal` | Terms of Sale clause coverage (28 clauses) |
| `https://coinkite.com/privacy` | Privacy Policy heading coverage |
| `https://coinkite.com/terms-of-use` | Terms of Use clause coverage (15 clauses) |
| `https://coldcard.com/resources/accessibility/website-accessibility` | Accessibility statement structure |
| `https://coldcard.com/docs/compatible-wallets/` | Wallet compatibility table columns and wallet list |
| `https://store.coinkite.com/store` | Store categories, bundles, cart/checkout model |

### Research notes that shaped this PRD

1. The reference site is a **content and trust system**, not only a shop. The docs, Learn, Guides, Support, comparisons, and security pages are part of the product experience.
2. The reference has **no standalone Wallet hub** or **Bitcoin Loan page** in its sitemap. Wallet compatibility is documented inside Docs/Support; loans are only mentioned through a partner. Dire Key adds both as first-class sections.
3. The reference's legal documents are tied to **Coinkite Inc. and Ontario, Canada**. Dire Key policies must be newly drafted for Dire Key's real entity and jurisdictions, with the same coverage.
4. The reference's security pages are unusually transparent and include dated incident information. Dire Key must build its own evidence record; it cannot inherit COLDCARD's history.
5. The reference uses a bold white/black/red visual system. Dire Key should keep the clarity and technical confidence but use its own palette, type, components, and original product assets to avoid buyer confusion and trade-dress copying.

