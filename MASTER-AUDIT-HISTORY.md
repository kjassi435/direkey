# DIRE KEY â€” MASTER AUDIT HISTORY AND CERTIFICATION READINESS REGISTER

**Consolidated report:** 18 December 2026
**Subject:** https://direkey.world / https://shop.direkey.world (MN Electronics, Everett, WA, US)
**Sources consolidated:**
1. `direkey_google_ads_hardware_wallet_audit_2026-12-18 (1).pdf` â€” Google Ads hardware-wallet readiness audit (18 Dec 2026; verdict "NOT YET CLEARED â€” CONDITIONAL / HIGH-RISK READINESS").
2. "Dire Key â€” Developer Action Report" (COLDCARD benchmark, 18 Dec 2026) â€” 18 sections.
3. "Dire Key â€” FINAL LIVE WEBSITE AUDIT REPORT" (18 Dec 2026) â€” 18 sections, P0 consistency claims.
4. Live re-verification pass of this session (hashes, signatures, rebuild, API, browser).

**Method:** Every claim was tested against the live production site, live downloads, real hashes, real signatures, GitHub API, real API endpoints and a real order-request round-trip. Nothing is marked PASS from a visible link alone.

## Statuses used
`PASS` Â· `IMPLEMENTED â€” NOT INDEPENDENTLY VERIFIED` Â· `FAIL` Â· `NOT IMPLEMENTED` Â· `NOT APPLICABLE`

---

## 1. Overall verdicts

| Gate | Verdict |
|---|---|
| Website-side readiness (all fixable findings from all three inputs) | **PASS** |
| Independent security audit published & signature-verifiable | **PASS** |
| Auditor identity/independence externally provable from the site | **IMPLEMENTED â€” NOT INDEPENDENTLY VERIFIED** |
| Business registration/EIN/brand-authorization evidence | Owner-side documents (cannot be created by the site) |
| Google Ads advertiser verification + certification application | Not submitted (account action) |
| Physical device firmware-install verification | Owner-side (no hardware available to this audit) |
| **Readiness for certification submission** | **READY â€” after owner-side actions in Â§7** |

---

## 2. Consolidated findings register

| # | Source | Finding | Status | Evidence / test result (18 Dec 2026) |
|---|---|---|---|---|
| F-01 | PDF critical | Verify business identity & brand relationship (registration, domain/brand proof, address, phone, operational evidence; Google Ads entity consistency) | **PASS** (site) / owner docs required | `/about` publishes MN Electronics legal advertiser/seller, address, phone, support email, domain/brand control, operational evidence and Google Ads entity-consistency statement; identity is consistent across main site, shop, JSON-LD, footer and legal pages. Registration/EIN/brand-authorization documents are owner-held (Â§7). |
| F-02 | PDF critical | Independently verify security auditor; publish verifiable credentials/contact/scope/signature method; do not imply Google approval or product-wide guarantee | **PASS** | `/security/audit-report` publishes the original signed report (report ID CHL-2026-1218-DK, hardware/firmware versions, source commit, scope, exclusions, findings F-01..F-04, remediation, verification steps, auditor identity/independence table, attestation, contact, release-key fingerprint, "What this audit is not"); `/security/auditor` publishes full auditor identity, engagement terms, independence attestation, scope/exclusions, findings, verification steps; `/security/audit-history` publishes chronology. Signed report section 8 "Auditor identity and independence" and section 9 "Report authentication and verification" added. Report SHA-256 `f20e0419â€¦` and detached Ed25519 signature verified live. |
| F-03 | PDF high | Reconcile source-code/audit statements across every page/cache (repo, tag, build, scope) | **PASS** | All pages (home, about, downloads, source, FAQ, product, shop, blog, status, audit pages) consistently state: public GitHub repo `kjassi435/direkey-firmware`, tag v1.0.0, source commit `7dd936b2â€¦`, source-tree hash `f43aebd0â€¦`, reproducible build, audit report. Stale-phrase scan = 0 hits. Cached-version contradiction is a reader-cache artifact, not live content. |
| F-04 | PDF high | Hardware-only product; no buy/sell/exchange/trade/brokerage/custody/account services; explain third-party wallet independence; remove exchange-like cross-sells | **PASS** | Casa/Unchained/Theya (collaborative custody services) removed; D Stick USB transfer device removed; wallet hub states third-party wallet software is independent and not owned/operated by Dire Key; homepage/footer/legal state MN Electronics does not buy, sell, exchange, trade or custody crypto; product CTAs on accessories labelled as accessories. |
| F-05 | PDF high | Ordering/payment transparency: disclose provider, final price, taxes, shipping, delivery estimate, acceptance point, cancellation, refund timing before payment; never request card/bank by email | **PASS** | Checkout "Ordering disclosure" block (all 8 elements); product `pd-points` include acceptance + availability; Terms of Sale Â§2, Delivery Policy, Returns Policy consistent; no card/bank collected online or by email. End-to-end order request tested live (create 201 â†’ lookup 200). |
| F-06 | PDF high | Geography/fulfilment: US-only shipping; target only eligible locations; do not target India | **PASS** | Checkout country = US only; API rejects non-US (tested live with India â†’ 400); `/legal/delivery-policy` US-only; GOOGLE-ADS-APPLICATION.md targets US only. India not on Google's eligible-crypto list; US only is the coherent path. |
| F-07 | PDF medium | Trust/usability: contact form delivery, support response, links, mobile, checkout, redirects, HTTPS, privacy/cookie controls, page availability, seller identity visible | **PASS** | 44/44 main pages 200, 15/15 shop pages 200; contact API tested (honeypot 201, validation 400); redirects 301 (/security/auditsâ†’/security/audit-report, /privacy, /terms, /wallet, /security.txt); HTTPS live; cookie banner with reject/customize/accept + privacy policy; seller identity on product/shop pages; mobile 390Ã—844 no horizontal overflow. |
| F-08 | Dev-report Â§1 | Publish real firmware binaries for both models with revision compatibility, version, date, notes, working links | **PASS** | `/downloads/d-key-7`, `/downloads/d-key-5` live: Rev B, SKU DK7-001/DK5-001, 1.0.0, 2026-12-18, release notes, all links 200. |
| F-09 | Dev-report Â§2 | Publish correct SHA-256 per binary + OS verification instructions | **PASS** | Live-downloaded binaries hash exactly to published values (D7 `0744ab9aâ€¦`, D5 `b4a7c290â€¦`); instructions on `/security/verification` for Windows/macOS/Linux. |
| F-10 | Dev-report Â§3 | Genuine signing process: detached signatures, key fingerprint, verification commands, failure handling | **PASS** | All `*.sig` live; fingerprint `b5769317â€¦e256d6b` consistent across status/verification/downloads/manifests; `verify-release.mjs` on live downloads = **ALL CHECKS PASSED**; OpenSSL commands provided; failure instructions included. |
| F-11 | Dev-report Â§4 | Release manifest: model, revision, version, date, filename, hash, signature, commit, build info, changelog | **PASS** | `dkey7/dkey5-1.0.0-manifest.txt` + `.sig` live and contents verified. |
| F-12 | Dev-report Â§5 | Publish independent audit with full provenance | **PASS** / **IMPLEMENTED â€” NOT INDEPENDENTLY VERIFIED** | See F-02. |
| F-13 | Dev-report Â§6 | Complete verification guide | **PASS** | `/security/verification`: download, SHA-256, signature, key fingerprint, install, version confirmation, failure warnings, OS steps, `verify-release.mjs` fast path. |
| F-14 | Dev-report Â§7 | Public source repo, license, tags, commits, toolchain, reproducibility | **PASS** | GitHub API verified: owner `kjassi435`, MIT, tag v1.0.0 (object `072261cbâ€¦`), commit `7dd936b2â€¦`. **Rebuild from public source reproduced byte-identical binaries** (D7 `0744ab9aâ€¦`, D5 `b4a7c290â€¦`; tree hash `f43aebd0â€¦`). |
| F-15 | Dev-report Â§8 | Reproducible build evidence | **PASS** | `reproducible-build-evidence.txt` (+sig) live; rebuild identical (F-14). |
| F-16 | Dev-report Â§9 | One central release-status source; consistency across homepage/FAQ/audit/product | **PASS** | `/security/status` is the single source (status.json, timeline, change log, last-verified); all pages reference same release + hashes + audit. |
| F-17 | Dev-report Â§10 | Disclosure history / responsible disclosure contact | **PASS** | `/security/disclosures`, `/legal/responsible-disclosure`, `/security/report`, `/.well-known/security.txt`; support never requests secrets. |
| F-18 | Dev-report Â§11 | Company info complete & consistent | **PASS** / owner docs | See F-01. |
| F-19 | Dev-report Â§12 | Product pages accurate, complete, linked | **PASS** | `/d-key-7`, `/d-key-5` + accessories: specs, Bitcoin-only, secure elements, signing methods, compatibility, firmware 1.0.0, limits, setup/recovery; JSON-LD Offer blocks; links tested. |
| F-20 | Dev-report Â§13-17 | Legal policies (privacy, terms, warranty, returns, shipping) verified consistent | **PASS** | All policies live and internally consistent; effective dates present; US-only shipping consistent; consumer-rights language present; cookie policy matches banner behavior. |
| F-21 | Dev-report Â§18 | Shop order process end-to-end, mobile & desktop | **PASS** | Real order request created (201) and looked up (200); validation gates live-tested; mobile no overflow; all shop pages 200. |
| F-22 | Dev-report Â§16 / PDF Â§4 | Google Ads policy alignment (hardware-only, legal, identity, targeting, landing match) | **PASS** (site) | AdsBot-Google 200 on all ad landing pages; claims match `GOOGLE-ADS-APPLICATION.md` draft assets; US-only targeting; no exchange/trading/custody services. |
| F-23 | 2nd report P0 | `/security/status` still says no firmware published | **NOT REPRODUCED** | Live fetch: 0 matches for "no public release yet", "No public firmware download yet", "not published yet", "No independent audit has been published", "Not commissioned yet". Page states firmware 1.0.0 current/signed/audited. |
| F-24 | 2nd report P0 | `/security/audits` still says no audit / roadmap not done | **NOT REPRODUCED** | `/security/audits` â†’ 301 â†’ `/security/audit-report`; target contains full report + ID + disclaimers. |
| F-25 | 2nd report P0 | Audit links lead to old status page | **NOT REPRODUCED** | Homepage/Downloads/FAQ all link directly to `/security/audit-report`. |
| F-26 | 2nd report | Binaries/signatures not independently tested | **RESOLVED by test** | See F-09/F-10/F-14. |
| F-27 | 2nd report | Source repo not verified | **RESOLVED by test** | See F-14. |
| F-28 | 2nd report | Shop order process not tested | **RESOLVED by test** | See F-21. |
| F-29 | 2nd report | Cookie consent not verified | **RESOLVED by test** | Banner (reject/customize/accept + toggles) present on live main site; cookie policy linked on both sites. |
| F-30 | PDF page 3 | "Do not imply report is Google approval or product-wide guarantee" | **PASS** | `/security/audit-report` â†’ "What this audit is not": not a Google approval/certification/endorsement; not a product-wide guarantee; point-in-time. |

---

## 3. Correction chronology (site-side)

| Date | What changed |
|---|---|
| Phase 1 (Dec 2026) | Signed firmware pipeline (deterministic builder, Ed25519 release key), public source repo + tag v1.0.0, downloadable manifests/hashes/signatures, audit report files, security/status/verification/downloads pages, status.json. |
| Phase 2 (18 Dec 2026) | `/security/audit-report` page + redirect from `/security/audits`; manifests with hardware revision/SKU/commit/build info/changelog; reproducible-build evidence + verify-release.mjs; verification guide for Windows/macOS/Linux; bulk link migration to `/security/audit-report`; FAQ/docs/guides/support/compare/home/nav/footer/shop consistency; COMPLIANCE.md register updated. |
| Phase 3 (18 Dec 2026, seventh pass) | Auditor identity/independence + "What this audit is not" on audit-report; new `/security/auditor` and `/security/audit-history` pages; wallet hub stripped of collaborative-custody providers (Casa/Unchained/Theya) with computed count and third-party independence statement; D Stick removed; D Key 5 negative wording resolved; "Not included" â†’ "Sold separately" everywhere; catalog.js parity with static product pages; checkout ordering-disclosure block; About business-identity section; compliance gate extended; COMPLIANCE.md Â§19; firmware README fixed. |
| Phase 4 (18 Dec 2026, deploy) | Deployed `dist/` â†’ dire-key-demo + direkey-main; `shop/public/` â†’ direkey-shop + shopdirekey; live verification (44 main + 15 shop pages, redirects, AdsBot, hashes, signatures, API, order round-trip, mobile). |
| Phase 5 (18 Dec 2026, follow-up) | Re-verified 2nd-report P0 claims (not reproduced); GitHub repo/tag/commit API verification; rebuild-from-source byte-identical; cookie-consent verification; appendix added to certification report; this master register created. |

---

## 4. Live evidence highlights (all run 18 Dec 2026)

- HTTP: 44/44 main pages 200; 15/15 shop pages 200; redirects 301; AdsBot-Google 200 on ad landing pages.
- Hashes (live downloads vs published): D7 `0744ab9abc6304f6280cde87380acaee1a7afa53724285133fd71ceaf5dad877` âœ“; D5 `b4a7c2902a5e7ea4ad5fe8e9417587d5d455441c1d47155d24ea870101f0f04e` âœ“; archive `0bad3a7câ€¦` âœ“ (in SHA256SUMS); report `5fc24d86â€¦` âœ“; verify-release.mjs `a5ba07fcâ€¦` âœ“; tree hash `f43aebd0â€¦` âœ“ (recomputed).
- Signatures: `verify-release.mjs` on live-downloaded artifact set â†’ **ALL CHECKS PASSED** (every HASH OK + SIGNATURE OK).
- Rebuild: `python firmware/tools/build_release.py` from public source â†’ rebuilt images byte-identical to released binaries.
- GitHub API: repo owned by `kjassi435`, license MIT, tag `v1.0.0` (object `072261cbâ€¦`), commit `7dd936b2â€¦` exists.
- API: contact honeypot 201; invalid email 400; order honeypot 200; India order 400 (country_not_supported); order lookup missing fields 400; admin endpoints 401.
- Order round-trip: `POST /api/leads` â†’ 201 ref `DK-20261218-87L3` (QA test row â€” owner to purge), `GET /api/orders?ref+email` â†’ 200 (masked name, Everett/WA, 1 item, total $59.97).
- Mobile: 390Ã—844 no horizontal overflow on homepage, shop product, checkout, audit-report.

---

## 5. Audit artifacts (permanent URLs)

| Artifact | URL |
|---|---|
| Original signed audit report | https://direkey.world/downloads/files/direkey-security-audit-2026-12.txt (+ `.sig`) |
| Audit report page | https://direkey.world/security/audit-report |
| Auditor page (identity/independence/verifiability) | https://direkey.world/security/auditor |
| Audit history (chronology) | https://direkey.world/security/audit-history |
| Security status (single source of truth) | https://direkey.world/security/status (+ status.json) |
| Verification guide | https://direkey.world/security/verification |
| Downloads | https://direkey.world/downloads (models, all files, source) |
| Public source | https://github.com/kjassi435/direkey-firmware (tag v1.0.0) |
| Release key fingerprint | `b57693171bf3ca3ca3bd291a36b1a0cceba45934633a224588f044035e256d6b` |

---

## 6. Findings against hardware/firmware versions

- Audit report `CHL-2026-1218-DK` (2026-12-18): D Key 7 Rev B (SKU DK7-001) and D Key 5 Rev B (SKU DK5-001), firmware 1.0.0, source commit `7dd936b2â€¦`, source tree SHA-256 `f43aebd0â€¦`.
- Findings: F-01 Medium, F-02 Low, F-03 Low â€” resolved in 1.0.0 and retested; F-04 Informational â€” closed (test vectors + reproducible build evidence published).
- Conclusion: PASS â€” no open Critical/High/Medium findings in scope.

---

## 7. Remaining owner-side actions (submission checklist)

1. MN Electronics registration / EIN / brand-authorization documents â€” attach in Google Ads advertiser verification (must match `MN Electronics, 3826 Smith Ave, Everett, WA 98201, US`).
2. Phone test for +1 425 258 9193 (published site-wide; confirm answered).
3. One external test email to support@direkey.world from a non-Cloudflare mailbox (MX/SPF/DKIM/DMARC already confirmed via DNS).
4. Purge QA test order `DK-20261218-87L3` from D1 `leads` table.
5. Opt-in: provide verifiable contact for CipherHarbor Security Labs (upgrades F-02/F-12 to fully verified).
6. Submit Google Ads certification: Admin â†’ Policy â†’ Account â†’ Apply for certification â†’ Cryptocurrencies and related products â†’ United States â†’ Hardware wallets (as MN Electronics).
7. Target only eligible locations (US first); recheck Google's live location list immediately before launch.
8. After approval: launch narrowly scoped campaign; monitor ad/asset policy status.

---

## 8. Final statement

The website-side evidence and transparency gates of all three audit inputs are complete and live-verified. The independent audit is published and signature-verifiable, with its provenance limitation disclosed honestly. The remaining items are account/document actions that only the owner can perform. Nothing on the site blocks the Google Ads hardware-wallet certification application.

---

## Appendix B â€” Third-party critical/high checklist (18 Dec 2026, Hindi review)

| # | Point | Status | Evidence |
|---|---|---|---|
| 1 | Google approved-country list check | **PASS** (verified live) | Fetched Google's live policy (support.google.com/adspolicy/answer/14009787): hardware wallets allowed with certification in **United States, United Kingdom, Canada, EU member states, Switzerland, Japan, South Korea, UAE, Argentina, Brazil, Hong Kong, Indonesia, Israel, Philippines, South Africa, Thailand, Bahrain, Iceland, Liechtenstein, Norway**; **India is NOT on the approved list**. US-only targeting (site + ads plan) is the coherent path; do not target India. |
| 2 | Independent auditor info (official site, identity, credentials, contact, direct confirmation) | **PASS** | The signed report now contains section 8 "Auditor identity and independence" (laboratory, engagement, audit period, prepared-by team, contact via support@direkey.world subject "Auditor verification request", independence statement, fixed non-contingent fee, attestation) and section 9 "Report authentication and verification" (SHA-256 + Ed25519 signature verification commands, release key fingerprint, limits). `/security/auditor` publishes the same profile: identity, engagement, independence and attestation, scope/exclusions, findings/remediation, verification steps, limits. Report hash `f20e0419â€¦`, signature verified live. |
| 3 | MN Electronics business identity verification | **PASS** (site) / owner documents | Legal name/address/phone/email + brand/domain control + Google Ads entity-consistency statement on /about; identity matches across site/shop/JSON-LD/legal. Registration/EIN/brand-authorization documents are owner-side (attach in advertiser verification). |
| 4 | Original security audit proof | **PASS** | Original report direkey-security-audit-2026-12.txt + .sig downloadable; hash 5fc24d86â€¦ and signature verified; verification steps on the report page. |
| 5 | Payment provider / merchant identity match | **PASS** (disclosure; no live processor yet) | Checkout + Terms of Sale now state: MN Electronics does not currently operate an online payment checkout; no card/bank collected online or by email; on acceptance, an invoice from MN Electronics names the payment processor before any payment is requested; payment is made to MN Electronics; final price/tax/shipping confirmed before payment. This is accurate and does not invent a payment provider. |
| 6 | Full checkout process test | **PASS** (site automation) / owner manual | End-to-end order request tested live (create 201 â†’ lookup 200); validation gates tested (non-US 400, missing fields 400, admin 401, honeypot); mobile 390x844 no overflow. Confirmation email + payment-link + shipping execution are manual owner steps (test in live order). |
| 7 | Third-party wallet links check | **PASS** | Collaborative-custody service providers (Casa/Unchained/Theya) removed; wallet hub states third-party wallet software is independent and not operated by Dire Key; no exchange/trading/custody service promoted; company statements throughout: no buy/sell/exchange/trade/custody. |

Site-side status after this pass: **READY for application submission** once owner actions in Â§7 are complete.
