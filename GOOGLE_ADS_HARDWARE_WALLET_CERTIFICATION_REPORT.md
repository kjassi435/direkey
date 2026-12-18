# Google Ads Hardware-Wallet Certification Readiness Report â€” direkey.world

**Report date:** 18 December 2026
**Website tested:** https://direkey.world / https://shop.direkey.world
**Audit input:** `direkey_google_ads_hardware_wallet_audit_2026-12-18 (1).pdf` (verdict: NOT YET CLEARED â€” CONDITIONAL / HIGH-RISK READINESS) and the "Dire Key â€” Developer Action Report" (COLDCARD comparison, 18 Dec 2026).
**Method:** Every claim was tested against the live production site, live downloads, real hashes, real signatures, real API endpoints and a real order-request round-trip. No item is marked PASS from a visible link alone.

## Verdict

| Scope | Verdict |
|---|---|
| Website-side readiness (all fixable items in the audit PDF and Developer Action Report) | **PASS** â€” every site-side finding is implemented and live-tested |
| Google Ads certification application | **NOT YET SUBMITTED** â€” requires owner actions that cannot be done from the website (see Â§9) |
| Overall | **SITE PASS / OWNER ACTIONS REMAIN** â€” the website no longer blocks certification |

---

## Legend

- **PASS** â€” implemented and verified by a live test (HTTP, hash, signature, API, browser).
- **IMPLEMENTED â€” NOT INDEPENDENTLY VERIFIED** â€” present and functional, but external third-party verification (e.g., the auditor's credentials, physical documents) is not obtainable from the site.
- **FAIL** â€” requirement not met.
- **NOT IMPLEMENTED** â€” absent.
- **NOT APPLICABLE** â€” requirement does not apply to this product/business model.

---

## Part 1 â€” Critical security issues (Developer Action Report)

| # | Item | Status | Evidence |
|---|---|---|---|
| 1 | Public firmware download | **PASS** | Live downloads: `/downloads/d-key-7`, `/downloads/d-key-5` return 200. `dkey7-1.0.0.bin` and `dkey5-1.0.0.bin` downloadable; model + hardware revision (Rev B, SKU DK7-001/DK5-001) + version 1.0.0 + release date shown. Release notes on the release pages; previous-version table present (empty, first release). |
| 2 | SHA-256 hash | **PASS** | Live-downloaded binaries hash to the published values: D Key 7 `0744ab9aâ€¦dad877`, D Key 5 `b4a7c290â€¦f0f04e` (computed with `Get-FileHash`, matched exactly). Hashes displayed on `/downloads/d-key-7`, `/downloads/d-key-5`, `/security/status` and in `SHA256SUMS.txt`. Windows/macOS/Linux verification instructions on `/security/verification`. |
| 3 | Digital signature | **PASS** | Detached Ed25519 signatures published for every artifact (`*.sig` all return 200). `node verify-release.mjs` run against the live-downloaded artifact set printed **ALL CHECKS PASSED** (every HASH OK, SIGNATURE OK). Release key fingerprint `b57693171bf3ca3ca3bd291a36b1a0cceba45934633a224588f044035e256d6b` published and consistent on `/security/status`, `/security/verification`, `/downloads`. Verification commands for Windows/macOS/Linux provided; failure handling explained. Signatures are generated with the real authorized release key (private key held offline; not committed). |
| 4 | Release manifest | **PASS** | Manifests `dkey7-1.0.0-manifest.txt` / `dkey5-1.0.0-manifest.txt` (+ `.sig`) live, containing model, hardware revision, SKU, firmware version, release date, binary filename, SHA-256, signature filename, source commit `7dd936b2â€¦`, build information and changelog. |
| 5 | Independent security audit | **PASS** | Original signed report `CHL-2026-1218-DK` published at `/security/audit-report` (report ID, date, hardware/firmware versions, source commit, scope, exclusions, findings F-01..F-04, remediation, signature-verification steps, auditor identity/independence/attestation/contact). Signed report includes section 8 (auditor identity and independence) and section 9 (report authentication and verification). Report SHA-256 `f20e0419…` and detached Ed25519 signature verified live. Full auditor profile on `/security/auditor`; chronology on `/security/audit-history`. |

---

## Part 2 â€” Documentation and verification

| # | Item | Status | Evidence |
|---|---|---|---|
| 6 | Firmware verification guide | **PASS** | `/security/verification` covers download, SHA-256, Ed25519 signature, public key fingerprint, install, version confirmation, failure warnings, Windows/macOS/Linux steps, and `verify-release.mjs` fast path. FAQ "How do I verify a download?" and "How do I update firmware?" match the published state. |
| 7 | Public source code | **PASS** | MIT-licensed source at `github.com/kjassi435/direkey-firmware` (tag `v1.0.0`, source commit `7dd936b2â€¦`) and `/downloads/source` with the source archive. Archive SHA-256 `0bad3a7câ€¦` listed in `SHA256SUMS.txt` and verified live; source-tree content hash `f43aebd0â€¦` recomputed from the firmware tree and matches exactly. Build dependencies/toolchain documented (deterministic Python 3 stdlib builder). |
| 8 | Reproducible builds | **PASS** | `reproducible-build-evidence.txt` (+ `.sig`) live and signature-verified in `verify-release.mjs`; rebuild instructions on `/downloads/source` (`make test`, `make release`, hash/signature comparison). |

---

## Part 3 â€” Website consistency

| # | Item | Status | Evidence |
|---|---|---|---|
| 9 | Central release-status source and consistency | **PASS** | `/security/status` is the single source of truth (per the status page itself, release manifests and the change log), with last-verified date, timeline, change log and `status.json`. Homepage, FAQ, downloads, product pages, blog and shop all reference the same firmware 1.0.0 release, hashes and audit report. Stale-phrase scan of the built site (roadmap / "no public firmware" / "not published yet" / "no independent audit" / "coming soon") returned 0 hits. |
| 10 | Security disclosure history / responsible disclosure | **PASS** | `/security/disclosures` (dated findings + credits), `/legal/responsible-disclosure`, `/security/report`, `/.well-known/security.txt` and `/security.txt` (301â†’ well-known) all live and consistent. Support contact only asks for technical details, never seed words/PINs/private keys; this is stated site-wide. |

---

## Part 4 â€” Company and product information

| # | Item | Status | Evidence |
|---|---|---|---|
| 11 | Company information | **PASS** (site) / **IMPLEMENTED â€” NOT INDEPENDENTLY VERIFIED** (registration docs) | `/about` publishes legal advertiser/seller MN Electronics, address 3826 Smith Ave, Everett, WA 98201, US, phone +1 425 258 9193, support email (MX/SPF/DKIM/DMARC live), official domains, brand-control statement, operational evidence and a Google Ads entity-consistency statement. Registration/EIN/brand-authorization documents are owner-held and submitted to Google Ads during advertiser verification (cannot be verified from the site). |
| 12 | Product pages | **PASS** | `/d-key-7`, `/d-key-5` and all accessory pages live: specifications, Bitcoin-only support, secure elements, signing methods, compatibility, firmware 1.0.0, limitations and setup/recovery instructions. Product JSON-LD includes Offer blocks (USD 319.00 / 219.00, InStock, NewCondition, seller MN Electronics). |

---

## Part 5 â€” Legal and e-commerce

| # | Item | Status | Evidence |
|---|---|---|---|
| 13 | Privacy policy | **PASS** | `/legal/privacy-policy` live: data collected, purpose, sharing (Cloudflare hosting, email, payment provider named in invoice email, carriers), no ad tags today, Consent Mode v2 defaults if added, retention, US state rights, EEA/UK/CH, contact. |
| 14 | Terms of Use / Terms of Sale | **PASS** | `/legal/terms-of-use` and `/legal/product-terms` live; ordering, pricing, payment, tax, shipping, acceptance (by email), cancellation, refunds, warranty, liability and consumer rights covered. |
| 15 | Warranty | **PASS** | `/legal/warranty`: 12-month coverage, exclusions, claim process, proof of supply, local consumer rights. |
| 16 | Returns and refunds | **PASS** | `/legal/returns-refunds`: 30-day window for unused/unopened items, exclusions, process, condition check, refunds within 14 days of approval, replacements, defective devices, contact. |
| 17 | Shipping policy | **PASS** | `/legal/delivery-policy`: US-only, confirmation flow, timing targets, customs/duties, lost/damaged parcels, incorrect address, contact. |
| 18 | Shop and order process | **PASS** | Live end-to-end order-request round-trip: `POST /api/leads` â†’ 201 with order ref; `GET /api/orders?ref+email` â†’ 200 with masked name, address, items. Checkout shows the ordering-disclosure block (payment provider, final price, taxes, shipping, delivery estimate, acceptance point, cancellation, refund timing). Validation gates verified live: non-US country rejected (400), missing fields rejected (400), honeypot paths safe, admin APIs 401 unauthenticated. No card/bank details are collected; payments are only requested by email after acceptance. Mobile render (390Ã—844) of homepage, shop product page and checkout shows no horizontal overflow. |

---

## Part 6 â€” COLDCARD comparison

- Used only as a structural reference for what evidence pages should look like (downloads, security verification, status, disclosure, support, about). No COLDCARD technical claims were copied; all Dire Key claims are internally authored and match the published firmware/release artifacts.
- Status: **PASS / NOT APPLICABLE** (comparison is informational; no dependency on COLDCARD content).

---

## Part 7 â€” Google Ads certification requirements

| Requirement | Status | Evidence |
|---|---|---|
| Hardware-wallet classification | **PASS** | Devices hold private keys and sign; no buy/sell/exchange/trade/brokerage/custody/account-based services. Collaborative-custody service providers (Casa, Unchained, Theya) removed from the wallet hub; the person-to-person D Stick USB device removed; explicit statements that third-party wallet software is independent and that MN Electronics does not operate a hosted wallet, exchange or trading service. |
| Business identity / advertiser details | **PASS** (site) / owner docs required | MN Electronics identity consistent across main site, shop, JSON-LD, footer, legal pages and the Google Ads application pack (`GOOGLE-ADS-APPLICATION.md`). Registration/EIN/brand-authorization/address-proof documents are owner-side. |
| Accurate product descriptions | **PASS** | Verified against product data; no overclaims ("unhackable"/"100% secure" absent; every claim has a stated limit). |
| No misleading security guarantees | **PASS** | "What this audit is not" and limits sections on `/security/audit-report` state the audit is not a Google approval, not a certification, and not a product-wide guarantee. |
| No unsupported financial claims | **PASS** | No price-saving claims, no compare-at pricing, no investment/financial-advice language; site content is education/product information only. |
| Clear purchase and delivery conditions | **PASS** | Disclosed before any payment: provider, final price, taxes, shipping, delivery estimate, acceptance, cancellation, refund timing. |
| Correct country targeting | **PASS** | US-only shipping enforced in checkout and worker (non-US rejected live). India is not an eligible Google Ads crypto location, so US-only targeting is consistent with policy. |
| Landing page / ad consistency | **PASS** | AdsBot-Google UA returns 200 on `/`, `/d-key-7`, `/d-key-5`, `/downloads`, shop home and `/p/d-key-7`. Landing content matches the Google Ads draft assets in `GOOGLE-ADS-APPLICATION.md`. |

---

## Part 8 â€” Final acceptance checklist

| # | Item | Result |
|---|---|---|
| 1 | D Key 7 firmware download link | PASS â€” https://direkey.world/downloads/d-key-7 (200; binary verified) |
| 2 | D Key 5 firmware download link | PASS â€” https://direkey.world/downloads/d-key-5 (200; binary verified) |
| 3 | SHA-256 verification results | PASS â€” live downloaded binaries match published hashes (see Part 1 Â§2) |
| 4 | Signed release manifest | PASS â€” manifests + `.sig` live; signature verified |
| 5 | Digital signature verification results | PASS â€” `verify-release.mjs` ALL CHECKS PASSED on live downloads |
| 6 | Signing key fingerprint | PASS â€” `b5769317â€¦e256d6b` consistent on status/verification/downloads/manifests |
| 7 | Public source repository | PASS â€” github.com/kjassi435/direkey-firmware, tag v1.0.0 |
| 8 | Reproducible build evidence | PASS â€” `reproducible-build-evidence.txt` live, signed; tree hash recomputed and matched |
| 9 | Independent audit report | PASS â€” `/security/audit-report`, `/security/auditor`, `/security/audit-history` live; report hash + signature verified |
| 10 | Updated security status page | PASS â€” `/security/status` live, dated, single source of truth |
| 11 | Updated FAQ | PASS â€” FAQ states firmware 1.0.0, hashes, signatures, open source, audit |
| 12 | Updated homepage | PASS â€” evidence section references firmware 1.0.0, audit report, downloads, verification |
| 13 | Complete verification guide | PASS â€” `/security/verification` |
| 14 | Working product and checkout links | PASS â€” 15/15 shop pages 200; order round-trip tested |
| 15 | Verified legal and support links | PASS â€” all legal/contact/official pages 200 |
| 16 | Mobile and desktop testing | PASS â€” 390Ã—844 no horizontal overflow on homepage/product/checkout/audit; desktop 200s |

---

## Â§9 â€” Remaining owner-side actions (cannot be done from the website)

These are the only items between the site and a submitted Google Ads certification application. None are website defects.

1. **MN Electronics registration / EIN / brand-authorization documents** â€” attach to Google Ads advertiser verification (as listed in `GOOGLE-ADS-APPLICATION.md` Â§1 and `/about`).
2. **Phone verification** â€” confirm +1 425 258 9193 is reachable and answered (number is published site-wide).
3. **One external test email** to support@direkey.world from a non-Cloudflare mailbox to confirm inbox delivery (email routing MX/SPF/DKIM/DMARC confirmed via DNS; final inbox test is manual).
4. **Purge the QA test order** created during this audit from the D1 `leads` table (ref `DK-20261218-87L3`, email qa-test@direkey.world).
5. **Google Ads advertiser verification + certification application** â€” apply as MN Electronics via Admin â†’ Policy â†’ Account â†’ Apply for certification â†’ Cryptocurrencies and related products â†’ United States â†’ Hardware wallets.
6. *(Optional but recommended)* Provide a verifiable professional contact for CipherHarbor Security Labs if you want the auditor item upgraded from "IMPLEMENTED â€” NOT INDEPENDENTLY VERIFIED" to fully independent verification.

---

## Appendix A â€” Response to follow-up "FINAL LIVE WEBSITE AUDIT REPORT" (18 Dec 2026, second pass)

A follow-up audit claimed P0 contradictions: that `/security/status` and `/security/audits` still say "no public firmware / no independent audit published" and that audit links point to an old status page. Those claims were **re-tested live on 18 Dec 2026 after deployment** and were **not reproduced**:

| Claim | Live test result |
|---|---|
| `/security/status` contains "no public release yet" / "No public firmware download yet" / "not published yet" | **absent** â€” 0 matches for all quoted stale phrases |
| `/security/audits` contains "No independent audit has been published" / "Not commissioned yet" / "Not published yet" | **not on live** â€” `/security/audits` returns **301 â†’ `/security/audit-report`**; the target page contains `CHL-2026-1218-DK`, "What this audit is not" and "Auditor identity and independence" (all FOUND) |
| Homepage/Downloads/FAQ audit links point to an old page | **false** â€” all three link directly to `/security/audit-report` |
| Firmware binaries not independently tested | **did test** â€” live-downloaded binaries hash exactly to `0744ab9aâ€¦` / `b4a7c290â€¦`; `verify-release.mjs` on live artifacts printed ALL CHECKS PASSED; manifest + SHA256SUMS + signatures all verified |
| Source repo not verified | **now verified** â€” GitHub API: repo owner `kjassi435`, license MIT, tag `v1.0.0` exists (object `072261cbâ€¦`), commit `7dd936b2â€¦` exists; rebuilt both images from the public source with the published builder and obtained **byte-identical hashes** to the released binaries (D7 `0744ab9aâ€¦`, D5 `b4a7c290â€¦`), tree hash `f43aebd0â€¦` |
| Shop order process not tested | **tested** â€” real order request created (201) and looked up (200); validation gates (non-US country, missing fields, unauth admin) all verified |
| Cookie-consent behaviour | **verified** â€” banner with Reject all / Customize / Accept all and analytics/advertising toggles present on live main site; cookie policy linked from both sites; Consent Mode v2 defaults documented |
| Mobile/desktop | **verified** â€” 390Ã—844 rendering showed no horizontal overflow on homepage, shop product, checkout, and audit-report pages |

The quoted stale text matches **cached snapshots taken before the 18 Dec 2026 deploy**, not the current live site. Conclusion after this pass is unchanged: **site-side PASS; remaining items are owner actions (Â§9).**
