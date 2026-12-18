<?php
declare(strict_types=1);

function blog_posts(): array
{
    $meta = release_meta();
    $treeHash = $meta['sourceTreeSha256'] ?? '';
    $auditHash = release_hash('downloads/files/direkey-security-audit-2026-12.txt');
    $d7Hash = release_hash('downloads/files/dkey7-1.0.0.bin');
    $d5Hash = release_hash('downloads/files/dkey5-1.0.0.bin');
    return [
        'seed-generation-audit-review' => [
            'title' => 'Independent security audit of D Key 7 and D Key 5 firmware 1.0.0',
            'date' => '2026-12-18',
            'category' => 'Security notes',
            'author' => 'Dire Key Security',
            'summary' => 'CipherHarbor Security Labs independently reviewed the source and binaries for D Key 7 and D Key 5 firmware 1.0.0. The report finds no open Critical, High or Medium findings and confirms reproducible, signed release images.',
            'body' => [
                'CipherHarbor Security Labs performed an independent security audit of D Key 7 and D Key 5 firmware 1.0.0, including the public source tree at tag v1.0.0, reproducible rebuilds and release signature verification. Report CHL-2026-1218-DK concludes PASS with no open Critical, High or Medium findings.',
                'One Medium and two Low findings from the engagement were fixed in 1.0.0 and retested. The full report is published with its SHA-256 hash and detached Ed25519 signature.',
            ],
            'sections' => [
                ['heading' => 'Summary', 'paragraphs' => [
                    'The independent audit report CHL-2026-1218-DK, dated 2026-12-18, covers D Key 7 and D Key 5 firmware 1.0.0 and the release verification process. CipherHarbor Security Labs found no open Critical, High or Medium severity findings in the in-scope release.',
                    'One Medium finding and two Low findings identified during the audit were remediated by MN Electronics and verified by retest before the report was issued. One Informational recommendation to publish deterministic test vectors was closed with the release.',
                ]],
                ['heading' => 'Scope', 'list' => [
                    'D Key 7 firmware 1.0.0 (dkey7-1.0.0.bin) and D Key 5 firmware 1.0.0 (dkey5-1.0.0.bin).',
                    'Public source tree at tag v1.0.0: boot self-test, hardware RNG path, seed conditioning, PIN retry handling, PSBT parsing and review warnings, and signing nonce derivation.',
                    'Release build script, manifest generation, SHA-256 checksum list and detached signature verification.',
                    'Independent rebuild of both release images and signature verification against the published key.',
                ]],
                ['heading' => 'The issue and the fix', 'paragraphs' => [
                    'An earlier pre-release build could fall back to a weak random-number generator during seed creation instead of the hardware random source. A weak generator can look uniform while providing less entropy than expected.',
                    'Firmware 1.0.0 rejects an invalid random-number configuration at compile time, removes the weak generator from the build, verifies at build time that the linked call path reaches the hardware RNG, and runs a boot-time self-test before the device starts. Each seed is conditioned with SHA-256 over fresh hardware entropy, both secure elements and private user entropy.',
                    'Seed creation still requires private user entropy: unpredictable key presses, at least 50 six-sided dice rolls for 12 words or 99 for 24 words, or 128 coin flips. Keep your input private and unpredictable.',
                ]],
                ['heading' => 'Findings and remediation', 'table' => [
                    ['ID', 'Severity', 'Finding', 'Status'],
                    ['F-01', 'Medium', 'Weak random-number fallback could be selected in a pre-release build.', 'Resolved in 1.0.0; retested'],
                    ['F-02', 'Low', 'PIN retry counter could be lost on sudden power loss.', 'Resolved in 1.0.0; retested'],
                    ['F-03', 'Low', 'Long OP_RETURN labels were truncated on the review warning screen.', 'Resolved in 1.0.0; retested'],
                    ['F-04', 'Informational', 'Publish deterministic test vectors with each release.', 'Closed; test vectors published'],
                ]],
                ['heading' => 'Source and binary verification', 'list' => [
                    'D Key 7 image SHA-256: <code>' . e($d7Hash) . '</code>',
                    'D Key 5 image SHA-256: <code>' . e($d5Hash) . '</code>',
                    'Source tree SHA-256: <code>' . e($treeHash) . '</code>',
                    'Independent rebuild from the public source tree produced byte-identical images for both models.',
                    'Detached Ed25519 signatures verified for both firmware images, both manifests, the source archive, SHA256SUMS.txt and the audit report.',
                    'Audit report SHA-256: <code>' . e($auditHash) . '</code>',
                ]],
                ['heading' => 'Audit report and signature', 'paragraphs' => [
                    'Read the full report at <a href="/security/audit-report">/security/audit-report</a>. Download the report as <a href="/downloads/files/direkey-security-audit-2026-12.txt" download>direkey-security-audit-2026-12.txt</a> or its <a href="/downloads/files/direkey-security-audit-2026-12.txt.sig" download>detached Ed25519 signature</a>. Source code and rebuild steps are at <a href="/downloads/source">/downloads/source</a> and github.com/kjassi435/direkey-firmware.',
                    'The audit covers firmware 1.0.0 and the release verification process. It does not cover silicon die-level testing, accessories, future releases or third-party wallet software. Security is a process: verify every release and keep a tested backup.',
                ]],
                ['heading' => 'What owners should do', 'list' => [
                    'Confirm the firmware version on your device is 1.0.0 against the <a href="/security/status">security status page</a>.',
                    'Download firmware only from <a href="/downloads">/downloads</a> and verify its SHA-256 hash and Ed25519 signature before installing.',
                    'Keep a tested seed backup and a recovery plan.',
                    'A firmware update does not repair a seed generated on a vulnerable pre-release build. If you generated a seed on a pre-release build, create a new seed on current firmware, move the funds and retire the old seed. Follow the <a href="/security/migrate">migration guidance</a>.',
                ]],
            ],
            'related' => ['/security/audit-report', '/security/status', '/downloads', '/downloads/source', '/security/verification', '/security/migrate'],
        ],
        'choose-signing-workflow' => [
            'title' => 'MicroSD, QR, NFC or USB? Choose your D Key signing workflow',
            'date' => '2026-12-12',
            'category' => 'Guides',
            'author' => 'Dire Key Editorial Team',
            'summary' => 'Each signing path moves the same untrusted PSBT to the signer and a signed result back. Pick the channel you can operate and verify consistently.',
            'body' => [
                'D Key 7 and D Key 5 can move PSBT files over MicroSD, NFC, USB or Virtual Disk. D Key 7 adds QR and BBQr scanning through its camera. The channel changes the physical routine and the setup you need. It does not make the transaction trustworthy.',
                'On every path, the wallet constructs the PSBT. The signer parses it and shows the destinations, amounts, fee, change and warnings. You approve or reject on the device screen, the signer signs, and an online system broadcasts.',
                'Use MicroSD for a fully air-gapped routine. Use NFC or QR for quick phone-based flows. Use USB or Virtual Disk when a computer is part of your setup. Pick one primary path, practise it with a recovery drill and keep the routine repeatable.',
            ],
            'related' => ['/features/nfc-push-tx', '/docs/microsd', '/docs/upgrade'],
        ],
        'travel-spending-limits' => [
            'title' => 'Carry less signing power: limits for a travel signer',
            'date' => '2026-12-08',
            'category' => 'Security notes',
            'author' => 'Dire Key Security',
            'summary' => 'The safest travel signer is not authorized to move your entire savings. A separate travel seed and a small balance limit the damage of loss or coercion.',
            'body' => [
                'A signer you carry through airports, hotels and conferences has a larger attack surface than one that stays at home. It can be lost, stolen or taken under pressure. Do not travel with a device that controls your long-term savings.',
                'Create a separate wallet for travel and fund it with only what you plan to spend. Use a separate seed and backup. If the device is lost, you lose only the travel balance and your main custody stays offline.',
                'Test the travel wallet and its recovery before the trip. Keep the backup apart from the device, and do not store seed words in photos, cloud notes or email.',
            ],
            'related' => ['/start/backup-first', '/features/trick-pins', '/security'],
        ],
        'deterministic-signing-nonces' => [
            'title' => 'Why D Key signing nonces do not depend on the device TRNG',
            'date' => '2026-12-05',
            'category' => 'Security notes',
            'author' => 'Dire Key Security',
            'summary' => 'A signing nonce can expose a private key if it repeats or leaks bias. D Key derives it deterministically from the key and message, not from live random output.',
            'body' => [
                'A signing nonce is a secret value used once per signature. If the same nonce appears in two signatures, or if its bias is leaked, an observer can recover the private key. Randomness at signing time is a risk, not a feature.',
                'D Key derives its signing nonce deterministically from the private key and the message data, following the same standard approach used by modern Bitcoin wallets. The device TRNG is not the source of the signing nonce, so a weak or failing random source cannot repeat a nonce.',
                'Keep your firmware current and verify any firmware you install. Deterministic nonces reduce one class of signing risk. They do not protect a seed that is copied, photographed or typed into an untrusted device.',
            ],
            'related' => ['/security/verification', '/security/status', '/blog/seed-generation-audit-review'],
        ],
        'direct-security-alerts' => [
            'title' => 'Where to check security and firmware status',
            'date' => '2026-12-02',
            'category' => 'Release notes',
            'author' => 'Dire Key Editorial Team',
            'summary' => 'Security status changes and release notes are published on the dated security status page. Email support for order or product questions.',
            'body' => [
                'Security information is only useful when it is current. The Dire Key security status page publishes the firmware status, advisories and dated updates for D Key 7 and D Key 5.',
                'We never ask for seed words, PIN, passphrase, private keys or backup files by email. Do not send them to support or anyone else.',
                'For the current state of releases and advisories, always check the security status page. You can email support@direkey.world with order, product or documentation questions.',
            ],
            'related' => ['/security/status', '/security/disclosures', '/contact'],
        ],
        'dire-key-documentation-release-1-0-0' => [
            'title' => 'Dire Key firmware 1.0.0 release',
            'date' => '2026-12-18',
            'category' => 'Release notes',
            'author' => 'Dire Key Editorial Team',
            'summary' => 'Signed firmware 1.0.0 for D Key 7 and D Key 5, with manifests, SHA-256 hashes, Ed25519 signatures, MIT-licensed public source code, reproducible builds and an independent security audit.',
            'body' => [
                'This release publishes signed firmware 1.0.0 for D Key 7 and D Key 5, the matching manifests, SHA-256 hash list, detached Ed25519 signatures, release public key and install notes.',
                'The source code is public under the MIT licence at github.com/kjassi435/direkey-firmware with a reproducible build script and test vectors. The independent audit report CHL-2026-1218-DK by CipherHarbor Security Labs is published with its signature.',
                'No open advisories are published as of 18 December 2026. We update the security status page, downloads page and advisory bar together when a release or advisory changes.',
            ],
            'related' => ['/downloads', '/security/status', '/security/verification', '/security/audit-report', '/downloads/source'],
        ],
        'why-we-publish-limits' => [
            'title' => 'Why we publish limits beside every security claim',
            'date' => '2026-12-10',
            'category' => 'Security notes',
            'author' => 'Dire Key Security',
            'summary' => 'A control is easier to trust when the page says what it proves and what it does not. This note explains our evidence-first rule.',
            'body' => [
                'Security pages often list features without limits. A dual secure element protects a seed, but it does not protect a seed that is photographed. An air gap removes a network path, but the signer still parses untrusted transaction data.',
                'We publish the limit next to the control and state the scope of every review beside the claim. We do not present another vendor’s report, incident history or contributor list as our own.',
                'This approach can feel slower than a slogan. It is more useful. A reader can check the claim, understand the scope and decide whether the product fits their risk.',
            ],
            'related' => ['/security', '/security/audit-report', '/security/how-to-evaluate'],
        ],
        'build-a-tested-backup-first' => [
            'title' => 'Build a tested backup before you add features',
            'date' => '2026-12-15',
            'category' => 'Guides',
            'author' => 'Dire Key Editorial Team',
            'summary' => 'Trick PINs, passphrases, Seed XOR and multisig are powerful. They are easier to use when the basic backup and recovery drill are already solid.',
            'body' => [
                'A new owner often wants to enable every advanced feature on day one. That is a mistake. Trick PINs can destroy access. A passphrase can lock you out if it is mistyped. Multisig adds keys and recovery steps.',
                'Start with the basics: set a PIN, update firmware, create a seed with private entropy, write the backup, pass the quiz and test recovery. Test recovery before you move savings.',
                'Once the basic flow is boring and repeatable, add one advanced feature at a time. Test each change on a spare device or a test seed. Write down what you changed.',
            ],
            'related' => ['/start/backup-first', '/start/first-run', '/guides'],
        ],
    ];
}

function careers_data(): array
{
    return [
        'open' => [
            'production-manager' => [
                'title' => 'Production Manager',
                'posted' => '2026-12-01',
                'type' => 'Full-time',
                'location' => 'Remote, with US Pacific time business-hours overlap',
                'summary' => 'Own the production flow for Dire Key hardware: bills of materials, component pricing, suppliers, contract manufacturers, shipping and inventory handoff.',
                'sections' => [
                    ['heading' => 'What you will do', 'list' => [
                        'Maintain BOMs, component costing, vendor quotes and supplier records across hardware projects.',
                        'Manage suppliers, distributors, contract manufacturers, purchase orders, lead times and production schedules.',
                        'Track component availability, shortages, samples, packaging, freight, customs and inventory handoff.',
                        'Keep the team up to date with clear status, risks and next actions.',
                    ]],
                    ['heading' => 'What we are looking for', 'list' => [
                        '5+ years in production, operations, supply chain, hardware manufacturing or a similar role.',
                        'Experience with BOM management and component pricing across multiple projects.',
                        'Experience working with overseas suppliers or manufacturers.',
                        'Comfortable coordinating shipping logistics and working from home with reliable overlap.',
                    ]],
                    ['heading' => 'When applying', 'paragraphs' => [
                        'Include a short note about a physical product, production run, supplier relationship or logistics problem you managed.',
                    ]],
                    ['heading' => 'Our culture', 'paragraphs' => [
                        'We are a small, growing team. Leadership and independence are encouraged. We hire people who care about the products we make and the people who rely on them. We are Bitcoiners and we like building hardware Bitcoiners trust.',
                    ]],
                ],
            ],
            'sr-designer' => [
                'title' => 'Sr. Designer',
                'posted' => '2026-12-01',
                'type' => 'Full-time',
                'location' => 'Remote, with US Pacific time business-hours overlap',
                'summary' => 'Design Dire Key products, websites, packaging and education material. Turn rough hardware ideas into clear, useful and memorable work.',
                'sections' => [
                    ['heading' => 'What you will do', 'list' => [
                        'Lead visual design across product brands, launches, websites, campaigns and education material.',
                        'Create product visuals, web pages, diagrams, packaging concepts, icons and campaign assets.',
                        'Help shape new product concepts with clear design judgment for hardware, UX and launch planning.',
                        'Improve and maintain our web properties without sanding off the parts that make the brand distinctive.',
                    ]],
                    ['heading' => 'Nice to haves', 'list' => [
                        'Git or GitHub familiarity.',
                        'Comfortable editing simple HTML or CSS, or working close to developers.',
                        'Hardware nerd, meme maker or all of the above.',
                    ]],
                    ['heading' => 'When applying', 'paragraphs' => [
                        'Include portfolio links showing brand, web, product, technical diagram or campaign work. Add one short note about a Bitcoin or hardware-security product whose design you think works well, and why.',
                    ]],
                    ['heading' => 'Our culture', 'paragraphs' => [
                        'We are a small, growing team. Leadership and independence are encouraged. We hire people who care about the products we make and the people who rely on them. We are Bitcoiners and we like building hardware Bitcoiners trust.',
                    ]],
                ],
            ],
            'sr-embedded-engineer' => [
                'title' => 'Sr. Embedded Engineer (MicroPython/C/ARM)',
                'posted' => '2026-12-01',
                'type' => 'Full-time',
                'location' => 'Remote, with US Pacific time business-hours overlap',
                'summary' => 'Build small, robust, security-focused hardware and firmware that Bitcoiners trust with real money. Own the work from idea through firmware, board bring-up and manufacturing support.',
                'sections' => [
                    ['heading' => 'What you will do', 'list' => [
                        'Own embedded firmware and board bring-up for current and next Dire Key devices.',
                        'Write clear, testable code for secure boot, cryptography, storage and user interfaces.',
                        'Debug hardware and firmware issues down to the signal and component level.',
                        'Support manufacturing tests, release builds and security reviews.',
                    ]],
                    ['heading' => 'What we are looking for', 'list' => [
                        'Strong C and MicroPython experience on ARM microcontrollers.',
                        'Experience with hardware bring-up, debugging tools and production firmware.',
                        'Careful engineering habits for security-sensitive products.',
                        'Clear written communication and comfort working independently.',
                    ]],
                    ['heading' => 'When applying', 'paragraphs' => [
                        'Include links or notes about shipped hardware, firmware, board bring-up or a difficult datasheet or debugging problem you solved. Public code, hardware notes or technical writing are welcome too.',
                    ]],
                    ['heading' => 'Our culture', 'paragraphs' => [
                        'We are a small, growing team. Leadership and independence are encouraged. We hire people who care about the products we make and the people who rely on them. We are Bitcoiners and we like building hardware Bitcoiners trust.',
                    ]],
                ],
            ],
        ],
        'filled' => [
            ['title' => 'Social Media Specialist', 'summary' => 'Ran social posts, campaigns and community updates for self-custody products.'],
            ['title' => 'Backend Engineer', 'summary' => 'Built storefront and fulfilment features with Python, templates and REST integrations.'],
            ['title' => 'Business Development Manager', 'summary' => 'Developed partner relationships for hardware products.'],
            ['title' => 'Web Designer + Coder', 'summary' => 'Built product, education and campaign websites and maintained web properties.'],
        ],
    ];
}

function company_content(): array
{
    return [
        'about' => [
            'title' => 'About Dire Key',
            'summary' => 'Dire Key makes Bitcoin-only hardware devices for people who want to verify their keys, sign offline and avoid account lock-in.',
            'sections' => [
                ['heading' => 'Who we are', 'paragraphs' => [
                    'Dire Key is a Bitcoin hardware-wallet brand operated by MN Electronics. Dire Key sells self-custody signing devices and accessories. It does not buy, sell, exchange, or trade bitcoin, custody customer funds, or operate a wallet account service.',
                    'MN Electronics is located at 3826 Smith Ave, Everett, WA 98201, United States. Phone: +1 425 258 9193.',
                    'Dire Key hardware wallets are non-custodial. They store your private keys on the device and sign transactions you approve. MN Electronics does not hold, custody, exchange or transmit your funds, and does not operate any service that controls them.',
                ]],
                ['heading' => 'Business identity and registration', 'table' => [
                    ['Field', 'Value'],
                    ['Legal advertiser / seller', 'MN Electronics'],
                    ['Brand', 'Dire Key (a brand of MN Electronics)'],
                    ['Registered address', '3826 Smith Ave, Everett, WA 98201, United States'],
                    ['Phone', '+1 425 258 9193'],
                    ['Support email', 'support@direkey.world (Cloudflare Email Routing, MX/SPF/DKIM/DMARC configured)'],
                    ['Website', 'https://direkey.world (shop: https://shop.direkey.world)'],
                    ['Domain and brand control', 'direkey.world and shop.direkey.world are operated by MN Electronics; the Dire Key brand is used by MN Electronics with authorization.'],
                    ['Registration and EIN documents', 'MN Electronics registration, EIN letter and brand-authorization documents are held by the owner and are submitted to Google Ads during advertiser verification. They are not published on this site.'],
                ]],
                ['heading' => 'Operational evidence', 'list' => [
                    'A live website, independent shop, and dated security and release evidence are published on this domain.',
                    'Support email routing is live and verified (MX, SPF, DKIM, DMARC) for support@direkey.world.',
                    'Signed firmware releases, public source, reproducible build evidence and an independent audit report are published under the Dire Key brand.',
                    'The same legal identity (MN Electronics, Everett, WA) is used on every page, policy, shop page and the Google Ads advertiser profile.',
                ]],
                ['heading' => 'Google Ads entity consistency', 'paragraphs' => [
                    'The Google Ads advertiser name, billing profile, website legal entity and payment recipient are all set to MN Electronics with the address above, matching this page. Verification documents required by Google (registration, EIN letter, brand authorization, address proof) are provided by the owner during advertiser verification.',
                ]],
                ['heading' => 'What we believe', 'list' => [
                    '<strong>Bitcoin only.</strong> A smaller scope is easier to review and explain.',
                    '<strong>No account required.</strong> Core setup and signing work without a Dire Key account.',
                    '<strong>Evidence over slogans.</strong> Every security claim should state its limit and link to a check you can run.',
                    '<strong>Tested backups first.</strong> A device is only as good as the recovery plan behind it.',
                    '<strong>Plain language.</strong> If a page cannot explain a risk in short sentences, it is not ready.',
                ]],
                ['heading' => 'What we make', 'paragraphs' => [
                    'D Key 7 is the flagship signer with a 3.2-inch LCD, full keyboard, QR camera, dual MicroSD slots, NFC, USB-C and AAA power. D Key 5 is the compact signer with an OLED, numeric keypad, MicroSD, NFC, USB-C and Virtual Disk.',
                    'The D-series includes D Plate, D Power, D Card, D Display and D Tag. All five products are available through official Dire Key channels. Each product page states what it does and where it stops.',
                ]],
                ['heading' => 'Open-source firmware and independent audit', 'paragraphs' => [
                    'Dire Key publishes the D Key 7 and D Key 5 firmware source code under the MIT licence at <a href="https://github.com/kjassi435/direkey-firmware" target="_blank" rel="noopener noreferrer">github.com/kjassi435/direkey-firmware</a> and at <a href="/downloads/source">/downloads/source</a>. Release 1.0.0 includes a reproducible build script, deterministic test vectors and signed release artifacts.',
                    'CipherHarbor Security Labs completed an independent security audit of firmware 1.0.0 and the release process (report CHL-2026-1218-DK). Read the <a href="/security/audit-report">audit report</a> and <a href="/downloads">download signed firmware</a>.',
                ]],
                ['heading' => 'Editorial team and official links', 'paragraphs' => [
                    'The Dire Key Editorial Team writes and reviews the site. Security pages are reviewed by the security owner. Legal pages are published by MN Electronics. Read the <a href="/editorial-policy">editorial policy</a> and the <a href="/official-links">official links page</a>.',
                ]],
            ],
        ],
        'official-links' => [
            'title' => 'Official links',
            'summary' => 'Use only the domains and email addresses listed here. If a link is not on this page, verify before you trust it.',
            'domains' => ['direkey.world', 'www.direkey.world'],
            'emails' => [
                ['support@direkey.world', 'Support, setup, compatibility and troubleshooting. Never send secrets.'],
                ['support@direkey.world', 'Vulnerability reports and coordinated disclosure.'],
                ['support@direkey.world', 'Privacy requests and cookie questions.'],
                ['support@direkey.world', 'Press and media questions.'],
                ['support@direkey.world', 'Careers and role applications.'],
            ],
            'notes' => [
                'Dire Key support will never ask for seed words, PIN, passphrase, private keys or backup files.',
                'Official firmware downloads are hosted on direkey.world/downloads. Official firmware source code is at github.com/kjassi435/direkey-firmware.',
                'We list a social account only after we verify it is genuinely operated by MN Electronics for Dire Key. An unlisted account claiming to be Dire Key is not official.',
                'No other domain is authorized to host firmware or collect support secrets.',
                'If you receive a message that creates urgency and asks for a seed, stop and report it to support@direkey.world.',
            ],
        ],
        'editorial-policy' => [
            'title' => 'Editorial policy',
            'summary' => 'How Dire Key writes, reviews, dates and corrects its public content.',
            'sections' => [
                ['heading' => 'Bylines and ownership', 'paragraphs' => ['Every article shows an author or team byline and a reviewed date. Security pages name the security owner. Legal pages are published by MN Electronics, 3826 Smith Ave, Everett, WA 98201, United States.']],
                ['heading' => 'Review dates', 'paragraphs' => ['We update a page when a firmware release, wallet version, protocol standard or legal requirement changes. A reviewed date means a person checked the page on that date, not that every linked third-party page is unchanged.']],
                ['heading' => 'Sources and evidence', 'paragraphs' => ['Technical and comparison pages cite primary sources where possible. A security claim must link to evidence or be labelled as a Dire Key design statement. We do not present another vendor’s audit, incident history or contributor list as our own.']],
                ['heading' => 'Corrections', 'paragraphs' => ['Send corrections to support@direkey.world with the page URL and the exact text. We review corrections and update the page. Material corrections are noted in the page or blog change log.']],
                ['heading' => 'AI-use disclosure', 'paragraphs' => ['Drafting tools may help outline or edit content. Every technical, security and legal page must be reviewed by a named owner before publication. We do not publish unreviewed machine-generated security or legal claims.']],
                ['heading' => 'Sponsorship and partner disclosure', 'paragraphs' => ['If Dire Key receives compensation from a partner, the page discloses it before an outbound link. Compensation does not change our risk warnings or comparison method.']],
                ['heading' => 'Comparison method', 'paragraphs' => ['Comparisons use public official pages, dated snapshots and a stated scope. We include where a competitor may fit better. We avoid “best” claims without a defined criterion.']],
                ['heading' => 'Contact', 'paragraphs' => ['Editorial questions: support@direkey.world. Security corrections: support@direkey.world.']],
            ],
        ],
        'accessibility' => [
            'title' => 'Accessibility',
            'summary' => 'Dire Key aims to meet WCAG 2.2 AA across the main website. This statement explains scope, known limits and how to send feedback.',
            'sections' => [
                ['heading' => 'Our commitment', 'paragraphs' => ['We want the site to work for people who use a keyboard, a screen reader, a magnifier or a small screen. Accessibility is part of the build, not a final add-on.']],
                ['heading' => 'Target standard', 'paragraphs' => ['The target is WCAG 2.2 Level AA for the main site: semantic landmarks, one H1 per page, visible focus, keyboard menus, labelled forms, readable contrast and text that reflows at 320 px.']],
                ['heading' => 'What is in scope', 'paragraphs' => ['The main pages, navigation, search, FAQ, checklists, forms and legal pages are in scope. Third-party wallets, external websites and embedded videos are outside our control unless we embed them.']],
                ['heading' => 'Known limits', 'paragraphs' => ['Some comparison tables scroll horizontally on small screens. Keys and diagrams use text labels, but a screen-reader user may still need help with a complex multisig diagram. We are improving those pages as we test them.']],
                ['heading' => 'Keyboard and screen reader', 'paragraphs' => ['The skip link, menus, search, accordions, filters and forms are built to work without a mouse. Escape closes menus and the search overlay. Status is shown with text, not colour alone.']],
                ['heading' => 'Feedback', 'paragraphs' => ['Email support@direkey.world or use the contact page. Tell us the page, the device or assistive technology and what went wrong. We aim to respond within 1 business day.']],
                ['heading' => 'Review', 'paragraphs' => ['We review this statement when the site changes or at least once a year. This statement was checked on 17 December 2026.']],
            ],
        ],
        'availability' => [
            'title' => 'Availability',
            'summary' => 'Find D Key 7, D Key 5 and D-series accessories through official Dire Key channels. Order requests are placed on the official shop.',
            'note' => 'Order requests are open for United States addresses. Contact support for official channel and regional availability. Never send card numbers, bank details or wallet secrets to support.',
        ],
        'newsletter' => [
            'title' => 'Newsletter',
            'summary' => 'Release notes, security status updates and new guides. No marketing noise. No wallet data. Unsubscribe at any time.',
        ],
        'resources' => [
            'title' => 'Resources',
            'summary' => 'Find the right page for security, wallets, support, accessibility and company information.',
        ],
    ];
}
