# Three Hardware-Wallet Sites — Full Comparison

**Sites:** `direkey.world` (with `shop.direkey.world`) · `keynox.live` · `bitkey.world`
**Date of check:** 18 December 2026
**Method:** public pages only. No checkout was tested. No order was placed. No visual or speed check was done.

> How to read the graphics: tables and diagrams use plain text. Mermaid diagrams render on GitHub, GitLab, Obsidian and most Markdown viewers. Bars made of `█` and `░` are **our view from public pages**, not a measured score.

---

## 1. At a glance

| | **Dire Key** | **Keynox** | **Bitkey** |
|---|---|---|---|
| Site | `direkey.world` + `shop.direkey.world` | `keynox.live` | `bitkey.world` |
| Company named | MN Electronics (Everett, WA) | MN Electronics (Everett, WA) | Block, Inc. (Square / Cash App) |
| Product price | $219 – $319 (7 items, $24.99 – $319) | $249 (one device, taxes included) | $250 (app is free) |
| Online card checkout | No. Order request, then invoice link | Yes | Yes |
| Where to buy | Own shop only (US only) | Own site, ships worldwide | Own site, Amazon, Best Buy |
| Phone app | No | Yes | Yes (App Store, Google Play) |
| Keys / backup | Seed phrase, 2 secure elements | Seed phrase (12/24 words) | 2-of-3 keys, no seed phrase |
| Public source / firmware proof | Not published yet. No open-source claim | Promised. Not published yet | Public GitHub (MIT), security update log |
| Returns | 30 days | 14 days (unopened) | See Bitkey terms |
| Warranty | 12 months | 12 months | See Bitkey terms |
| Pages found | 174 | Many, one linked page returns 404 | Large site + Learning Hub + blog |
| Main strength | Careful, honest claims | Low price, nice hardware specs | Real proof, real sales channels |
| Main risk | Few third-party signals | Claims clash with its own pages | Third-party supply-chain email leak (Dec 2026) |

---

## 2. Who stands behind each site

```mermaid
flowchart LR
    subgraph DK["Dire Key"]
        A1["MN Electronics<br/>Everett, WA"] --> A2["direkey.world<br/>+ shop.direkey.world"]
    end
    subgraph KX["Keynox"]
        B1["MN Electronics<br/>Everett, WA"] --> B2["keynox.live"]
        B3["keynox.io<br/>different company, Türkiye"] -.->|"name clash"| B2
    end
    subgraph BK["Bitkey"]
        C1["Block, Inc.<br/>New York Stock Exchange listed"] --> C2["bitkey.world<br/>+ bitkey.build blog"]
        C3["Amazon, Best Buy"] --> C4["Bitkey buyer"]
        C2 --> C4
    end
```

| Question | Dire Key | Keynox | Bitkey |
|---|---|---|---|
| Legal name shown | Yes | Yes | Yes |
| Address shown | Yes | Yes | Via terms |
| Phone shown | Yes, +1 425 258 9193 | Yes, +1 (425) 258-9193 | Not on main pages |
| Working email | `support@direkey.world` (delivery setup still open) | Uses `@keynox.world`, not `@keynox.live` | Yes |
| Terms or privacy date | Published | Effective 12 Dec 2026 | Published |
| Legal law named | Yes | Yes | California (US) or Netherlands (Global) |

> Note (18 Dec 2026): `direkey.world` was updated to name MN Electronics (3826 Smith Ave, Everett, WA 98201; +1 425 258 9193) as its operator. This is the same company and phone published on `keynox.live`. Other comparison facts remain as observed on that date.

---

## 3. Price and what you get

```mermaid
xychart-beta
    title "Price in USD (one device)"
    x-axis ["D Key 5", "Keynox", "Bitkey", "D Key 7"]
    y-axis "USD" 0 --> 350
    bar [219, 249, 250, 319]
```

*Dire Key also sells low-cost items: D Power $24.99, D Card $39.94, D Tag $59, D Plate $59.97, D Display $149.*

| Item | Dire Key | Keynox | Bitkey |
|---|---|---|---|
| Entry device | D Key 5 — $219 | $249 | $250 |
| Top device | D Key 7 — $319 | Same device | Same device |
| Tax | Not stated on card | Included in $249 | Added at checkout |
| Shipping | US only | Free, worldwide | See site |
| Price gap from lowest | — | +$30 vs D Key 5 | +$31 vs D Key 5 |

**Plain point:** Dire Key and Bitkey cost about the same. Keynox is $30–$70 less than the top models and includes tax and free shipping.

---

## 4. Hardware at a glance

| Feature | D Key 7 | D Key 5 | Keynox | Bitkey |
|---|---|---|---|---|
| Screen | 3.2" LCD | Compact OLED | 2.1" colour touchscreen | OLED touchscreen |
| Input | Full QWERTY | Numeric keypad | Touch | Touch |
| Fingerprint | No | No | Yes | Yes |
| NFC | Yes | Yes | Yes | Yes |
| USB-C | Yes | Yes | Yes | Yes (charging) |
| Air-gap / QR | QR camera, MicroSD | MicroSD, NFC, USB-C | Not stated | NFC |
| Battery | 3x AAA or USB-C | Compact | 3-week battery | Up to 1 year |
| Weight | — | Pocket size | Under 80 g | 65–79 g |
| Body | Clear case, visible board | Pocket format | Aluminium, Reuleaux triangle, 62 mm | Corian shell |
| Secure element | Two, different vendors | Two, different vendors | One secure chip | Not stated on main pages |
| Backup | Seed phrase | Seed phrase | 12/24-word seed phrase | 2-of-3 keys, no seed phrase |
| Price | $319 | $219 | $249 | $250 |
| Firmware proof | None yet | None yet | None yet | Public code + update log |

---

## 5. How buying works on each site

```mermaid
sequenceDiagram
    autonumber
    actor U as Buyer
    participant S as Site
    participant T as Team / Maker
    participant P as Payment
    U->>S: Pick device
    alt Dire Key
        U->>S: Send order request (US only)
        T-->>U: Email + invoice link, 1 business day
        U->>P: Pay by link
        T-->>U: Ship device
    else Keynox
        U->>S: Add to cart, pay online
        S-->>U: Ship (free, worldwide)
    else Bitkey
        U->>S: Buy on site, Amazon or Best Buy
        S-->>U: Ship device
        U->>U: Install app, pair device
    end
```

| Step | Dire Key | Keynox | Bitkey |
|---|---|---|---|
| Self-serve checkout | No | Yes | Yes |
| Wait for a person | Yes, reply in 1 business day | No | No |
| Market limit | United States only | Worldwide | Many markets |
| Other stores | No | No | Amazon, Best Buy |
| Email needed after order | Yes | No | No |
| Risk to buyer | Invoice link arrives by email only | Card payment on site | None extra |

---

## 6. Claims vs proof

This is the most important part. A buyer cannot test firmware. A buyer can only read what the site shows about it.

```mermaid
flowchart TD
    C["Claim on site"] --> P{"Is proof public?"}
    P -->|"Yes"| V["Source code, hash, audit,<br/>release log, reviews"]
    P -->|"No"| Q{"Does the site say<br/>it is coming?"}
    Q -->|"Yes"| W["Promise only"]
    Q -->|"No"| X["Claim with no proof"]
    V --> GOOD["Buyer can verify"]
    W --> MID["Buyer must trust"]
    X --> BAD["Buyer cannot verify"]
```

| Proof type | Dire Key | Keynox | Bitkey |
|---|---|---|---|
| Public source code | No claim | Promised at launch | Yes, GitHub (MIT) |
| Firmware download | No | No | Yes, with updates |
| Checksum / hash | None yet | Shown in 5 groups (20 bytes), not a full 256-bit hash | Published with releases |
| Signature | None yet | Not found | Published |
| Independent audit | None yet | Promised | Security update log |
| Independent rebuild | — | — | Not yet possible, per a third-party review |
| Independent reviews | None found | None found | Many, plus retail listings |
| App stores | No app | App release notes found | App Store + Google Play |
| Retail presence | No | No | Amazon, Best Buy |
| Site claims match site pages | Yes | **No. See section 7** | Yes |

---

## 7. Keynox: claims that clash with its own pages

```mermaid
flowchart TB
    H["Homepage says:<br/>2-of-3 keys, Keynox key on our server,<br/>recovery service, built-in inheritance"]
    H -->|"clash"| P["Product, Security, Inheritance, Terms say:<br/>Keynox holds no key, runs no signing server,<br/>no recovery service"]
    H -->|"clash"| T["Terms say:<br/>inheritance is a self-run guide, not a will"]
    H -->|"clash"| R["Recovery page says:<br/>recovery is only the written phrase"]
    H -->|"clash"| A["App page says:<br/>app holds no keys"]
    S["Pages say @keynox.live"] -->|"clash"| E["Contact emails use @keynox.world"]
    N["Nav links use http://"] -->|"not secure"| Z["Should be https://"]
    L["Homepage links<br/>/learn/how-keynox-works/three-keys"] -->|"dead"| F["Returns 404"]
    G["Security page promises<br/>audits, source code, checksums"] -->|"wait"| J["GitHub says: opens with public launch"]
    K["Release notes show sha256<br/>as 5 groups"] -->|"short"| M["20 bytes, not 32"]
```

**Why this matters:** these are the same kind of problems that were already removed from `direkey.world`. Under Google Ads review for crypto products, a site must not promise custody, recovery or returns that its own terms deny.

| Issue | Detail |
|---|---|
| Key custody | Homepage says a Keynox key sits on its server. Other pages say the opposite |
| Recovery | Homepage says recovery service. Recovery page says the written phrase is the only recovery |
| Inheritance | Homepage says built-in. Inheritance page says self-run guide, "not a will" |
| Email domain | Site is `.live`. Emails are `.world` |
| Insecure links | Top navigation links start with `http://` |
| Dead page | `three-keys` page linked from homepage returns HTTP 404 |
| Hash format | SHA-256 is 32 bytes. The shown value is about 20 bytes |
| Name clash | `keynox.io` is a different company in Türkiye with a recovery protocol |
| Legal freshness | Terms take effect 12 Dec 2026. A draft from 20 Nov 2026 is also archived |

---

## 8. What each site does well

Bars are **our view from public pages**, not a measured score.

```
Maturity (company + channel + age)
Bitkey     ██████████  5/5   Block, Inc., live since 2023–2024, retail stores
Keynox     ████░░░░░░  2/5   Small US company, new legal pages, one device
Dire Key   ████░░░░░░  2/5   Small US company, careful site, own shop only

Proof a buyer can check
Bitkey     █████████░  5/5   Source, firmware, hashes, app stores, reviews
Keynox     ██░░░░░░░░  1/5   Only promises; one hash shown too short
Dire Key   █░░░░░░░░░  1/5   Honest that nothing is published yet

Honesty of claims on the site
Dire Key   █████████░  5/5   No custody, no recovery, no open-source claim, limits stated
Bitkey     █████████░  5/5   Claims match public code and stores
Keynox     ███░░░░░░░  2/5   Homepage claims clash with product and terms pages

Ease of buying
Bitkey     █████████░  5/5   Online checkout, Amazon, Best Buy
Keynox     ████████░░  4/5   Online checkout, free worldwide shipping
Dire Key   ████░░░░░░  2/5   Order request + invoice link, US only, email needed

Price for the buyer
Keynox     █████████░  4/5   $249 with tax and shipping included
Bitkey     ████████░░  4/5   $250 device, free app
Dire Key   ██████░░░░  3/5   $219–$319 plus tax/shipping terms not on card
```

### What to take from Bitkey

1. **Public proof.** Source code, firmware files, hashes, signatures and a security update log.
2. **Clear key model.** "2-of-3, no seed phrase" is easy to repeat and easy to check.
3. **Many ways to buy.** Own site, Amazon, Best Buy, app stores.
4. **Content that answers real questions.** Learning Hub and a blog on a separate domain.
5. **Words for limits.** What it does not protect against is written next to what it does.

### What to take from Keynox

1. **Simple price story.** One device, one price, tax and shipping included.
2. **Nice spec sheet.** Size, weight, materials, battery life, screen, chip.
3. **One-page answers.** Shipping, returns, orders and warranty each have a short page.
4. **Do not copy its claims.** Keep every claim the same on every page.

### What to fix on Dire Key

```mermaid
flowchart LR
    NOW["Dire Key today"] --> G1["Gain third-party proof<br/>firmware hash, signature,<br/>independent review"]
    NOW --> G2["Make buying easy<br/>card checkout or clear<br/>invoice timing"]
    NOW --> G3["Fix email delivery<br/>MX, SPF, DKIM, DMARC"]
    NOW --> G4["Clear the LLC name clash<br/>on outside sites"]
    NOW --> G5["Flat price story<br/>tax + shipping on the product card"]
    G1 --> NEXT["Next: Google Ads certification"]
    G2 --> NEXT
    G3 --> NEXT
    G4 --> NEXT
    G5 --> NEXT
```

| Gap | Why it costs sales | Smallest first step |
|---|---|---|
| No firmware file, hash, signature or audit | Buyer cannot check the device | Publish one signed release with SHA-256 |
| No independent review | Buyer hears only the seller | Send one unit to a known reviewer |
| Order request + invoice link, US only | Buyer waits, some leave | Add card checkout, or show invoice + ship time on the product card |
| Email delivery not set up | Contact email bounces | Set up MX, SPF, DKIM, DMARC and send a test mail |
| LLC named on other crypto sites | Google Ads blocker | Remove or separate those sites |
| Price shown without tax and shipping | Buyer sees a surprise at the end | Show tax and shipping terms on the product card |
| No app or retail listing | Less reach | Optional. Do not add before proof is public |

---

## 9. Final view

```mermaid
quadrantChart
    title Maturity vs honesty of claims
    x-axis "Weak proof" --> "Strong proof"
    y-axis "Weak claims" --> "Careful claims"
    quadrant-1 "Trusted"
    quadrant-2 "Careful but unproven"
    quadrant-3 "Risky"
    quadrant-4 "Proven, loose words"
    "Bitkey": [0.88, 0.86]
    "Dire Key": [0.24, 0.86]
    "Keynox": [0.20, 0.30]
```

| Site | One-line verdict |
|---|---|
| **Bitkey** | The mature, checkable site. Strong proof, strong channels. Watch its supply-chain email incident. |
| **Keynox** | Good price and specs, but the homepage says things its own legal pages deny. Fix claims before spending on ads. |
| **Dire Key** | The most careful words of the three. Now it needs proof, email delivery, and an easier way to buy. |

**The edge for Dire Key:** keep the honest limits. Then earn the proof Bitkey already has, and the simple price story Keynox uses. Honest words plus public proof beat both.

---

## 10. Limits of this comparison

- Public pages only. No login, no cart, no payment, no order.
- No speed test, no mobile view test, no accessibility audit.
- No claim about device security or build quality. Only what each site says was compared.
- Prices and terms can change. Check again before you use these numbers in ads or legal text.
- Source pages for Dire Key live in this project. Keynox and Bitkey facts come from their public sites on 18 Dec 2026.
