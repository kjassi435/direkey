<?php
declare(strict_types=1);

function release_data(): array
{
    static $data = null;
    if ($data !== null) {
        return $data;
    }
    $meta = release_meta();
    $buildInfo = $meta['buildInfo'] ?? 'Deterministic Python 3 stdlib builder (tools/build_release.py)';
    $sourceCommit = $meta['sourceCommit'] ?? '';
    $changelog = $meta['changelog'] ?? [];
    $releases = [
        [
            'product' => 'D Key 7',
            'slug' => 'd-key-7',
            'track' => 'Standard',
            'version' => '1.0.0',
            'hardware_revision' => 'Rev B',
            'sku' => 'DK7-001',
            'source_commit' => $sourceCommit,
            'build_info' => $buildInfo,
            'changelog' => $changelog,
            'release_date' => '2026-12-18',
            'status' => 'Current',
            'status_type' => 'green',
            'minimum_safe' => '1.0.0',
            'notes' => 'Signed firmware release for D Key 7 hardware revision B (SKU DK7-001), with manifest, SHA-256 hash, detached Ed25519 signature, public source code and independent security audit report.',
            'file' => 'downloads/files/dkey7-1.0.0.bin',
            'sig' => 'downloads/files/dkey7-1.0.0.bin.sig',
            'manifest' => 'downloads/files/dkey7-1.0.0-manifest.txt',
            'manifest_sig' => 'downloads/files/dkey7-1.0.0-manifest.txt.sig',
            'size' => release_size('downloads/files/dkey7-1.0.0.bin'),
            'sha256' => release_hash('downloads/files/dkey7-1.0.0.bin'),
            'previous' => [],
        ],
        [
            'product' => 'D Key 5',
            'slug' => 'd-key-5',
            'track' => 'Standard',
            'version' => '1.0.0',
            'hardware_revision' => 'Rev B',
            'sku' => 'DK5-001',
            'source_commit' => $sourceCommit,
            'build_info' => $buildInfo,
            'changelog' => $changelog,
            'release_date' => '2026-12-18',
            'status' => 'Current',
            'status_type' => 'green',
            'minimum_safe' => '1.0.0',
            'notes' => 'Signed firmware release for D Key 5 hardware revision B (SKU DK5-001), with manifest, SHA-256 hash, detached Ed25519 signature, public source code and independent security audit report.',
            'file' => 'downloads/files/dkey5-1.0.0.bin',
            'sig' => 'downloads/files/dkey5-1.0.0.bin.sig',
            'manifest' => 'downloads/files/dkey5-1.0.0-manifest.txt',
            'manifest_sig' => 'downloads/files/dkey5-1.0.0-manifest.txt.sig',
            'size' => release_size('downloads/files/dkey5-1.0.0.bin'),
            'sha256' => release_hash('downloads/files/dkey5-1.0.0.bin'),
            'previous' => [],
        ],
    ];
    $data = [
        'schemaVersion' => '1.2',
        'lastVerified' => '2026-12-18',
        'releases' => $releases,
        'advisories' => [],
        'minimumSafe' => [
            ['product' => 'D Key 7', 'track' => 'Standard', 'version' => '1.0.0', 'meaning' => 'Current signed firmware release. Verify SHA-256 and the Ed25519 signature before install.'],
            ['product' => 'D Key 5', 'track' => 'Standard', 'version' => '1.0.0', 'meaning' => 'Current signed firmware release. Verify SHA-256 and the Ed25519 signature before install.'],
        ],
        'timeline' => [
            ['date' => '2026-12-18', 'title' => 'Firmware 1.0.0 and signed release artifacts published', 'text' => 'D Key 7 and D Key 5 firmware 1.0.0 images, manifests, SHA-256 hash list, detached Ed25519 signatures and release public key published.'],
            ['date' => '2026-12-18', 'title' => 'Independent security audit published', 'text' => 'CipherHarbor Security Labs report CHL-2026-1218-DK published for D Key 7 and D Key 5 firmware 1.0.0 with scope, findings and binary verification.'],
            ['date' => '2026-12-18', 'title' => 'Public firmware source published', 'text' => 'MIT-licensed D Key 7 and D Key 5 firmware 1.0.0 source, reproducible build script and test vectors published at github.com/kjassi435/direkey-firmware.'],
            ['date' => '2026-12-18', 'title' => 'Verification helper and reproducible build evidence published', 'text' => 'Published verify-release.mjs, reproducible-build-evidence.txt and detailed signed manifests with hardware revision, source commit, build information and changelog.'],
        ],
        'changelog' => [
            ['date' => '2026-12-18', 'text' => 'Published signed firmware 1.0.0 images, manifests, SHA-256 list, Ed25519 release key, public source repository and independent audit report.'],
            ['date' => '2026-12-18', 'text' => 'Published dedicated audit report at /security/audit-report, verification helper, reproducible build evidence and updated status.json with hardware revision and source commit.'],
        ],
    ];
    return $data;
}

function security_pages(): array
{
    $fp = release_key_fingerprint();
    $meta = release_meta();
    $treeHash = $meta['sourceTreeSha256'] ?? '';
    return [
        'overview' => [
            'title' => 'Security overview',
            'kicker' => 'Security · Overview',
            'summary' => 'Check the code, the firmware and the device. Verification means checking a specific control, not trusting a logo.',
            'sections' => [
                ['heading' => 'What we publish today', 'paragraphs' => [
                    'Dire Key publishes signed firmware 1.0.0 releases, SHA-256 hashes, an Ed25519 release key, MIT-licensed public source code and an independent security audit report by CipherHarbor Security Labs (<a href="/security/audit-report">read the audit report</a>). We also publish verification steps, a dated status page and disclosure history.',
                    'A security claim is only useful if you can check it. Each control below states what it proves and what it does not prove. Every release file can be checked against its SHA-256 hash and detached signature.',
                ]],
                ['heading' => 'Four checks you can run', 'list' => [
                    '<strong>Read the source code.</strong> Review the public firmware source, reproducible build script and test vectors at <a href="/downloads/source">/downloads/source</a> or on <a href="' . release_source_url() . '" target="_blank" rel="noopener noreferrer">GitHub</a>.',
                    '<strong>Verify a download.</strong> Compare the SHA-256 hash of the firmware image with SHA256SUMS.txt and verify the detached Ed25519 signature with the release public key before you install it. <a href="/security/verification">Open the verification guide</a>.',
                    '<strong>Check the device before PIN entry.</strong> Confirm the bag number, the Genuine status and the anti-phishing words.',
                    '<strong>Report a vulnerability privately.</strong> Send details to support@direkey.world. Do not post secrets or exploit details in public.',
                ]],
                ['heading' => 'Security model and limits', 'cards' => [
                    ['title' => 'Dual secure elements', 'text' => 'Two chips from different vendors protect the seed. Limit: a photographed seed or a weak backup is outside this control.'],
                    ['title' => 'Signed boot', 'text' => 'Firmware is checked at boot and the status light is driven by a separate circuit. Limit: it does not make a compromised computer safe.'],
                    ['title' => 'Anti-phishing words', 'text' => 'Two words tied to the device and PIN prefix help detect a fake prompt. Limit: they are sensitive and must stay private.'],
                    ['title' => 'Physical inspection', 'text' => 'The clear case lets you look for implants. Limit: inspection is not a substitute for source and firmware checks.'],
                    ['title' => 'User entropy', 'text' => 'Seed generation mixes device randomness with private user input. Limit: your input must be private and unpredictable.'],
                    ['title' => 'Air-gap workflow', 'text' => 'Sign with QR, MicroSD, NFC or USB without an internet connection. Limit: the signer still parses untrusted transaction data.'],
                ]],
                ['heading' => 'Know the limits', 'paragraphs' => [
                    'An air gap removes a network path. It does not make the signer immune to malicious transaction data. Always review the destination, amount, fee and change address on the device screen.',
                    'Two secure elements reduce dependence on one chip. They do not protect a seed that is photographed, typed into a website or stored with its passphrase. Bitcoin-only design reduces scope, but it does not remove firmware bugs.',
                ]],
                ['heading' => 'Start with a tested backup', 'paragraphs' => [
                    'Security controls do not replace a tested backup. Follow the first-run checklist: inspect the bag, set a PIN, install verified firmware 1.0.0, create a seed with your own entropy, write the backup, test recovery and send a small test amount.',
                ]],
            ],
            'links' => [
                ['label' => 'Current security status', 'href' => '/security/status'],
                ['label' => 'Verify firmware', 'href' => '/security/verification'],
                ['label' => 'Downloads', 'href' => '/downloads'],
                ['label' => 'Independent audit report', 'href' => '/security/audit-report'],
                ['label' => 'Auditor', 'href' => '/security/auditor'],
                ['label' => 'Audit history', 'href' => '/security/audit-history'],
                ['label' => 'Public firmware source', 'href' => '/downloads/source'],
                ['label' => 'Migrate a seed', 'href' => '/security/migrate'],
                ['label' => 'Report an issue', 'href' => '/security/report'],
            ],
        ],
        'verification' => [
            'title' => 'Verify firmware',
            'kicker' => 'Security · Verification',
            'summary' => 'Verify firmware 1.0.0 with SHA-256 hashes, detached Ed25519 signatures, the published release key and the on-device version screen.',
            'sections' => [
                ['heading' => 'Why verify', 'paragraphs' => [
                    'A download can be corrupted, replaced or served from a mirror you did not intend to use. A hash catches corruption. A signature checks who published the file. Neither check is useful if you skip it.',
                    'Verify before you install. After the upgrade, confirm version 1.0.0 on the device. If any check fails, stop and download again from the official downloads page.',
                ]],
                ['heading' => 'Release key and files', 'table' => [
                    ['Item', 'Value'],
                    ['Release key algorithm', 'Ed25519 (SPKI PEM)'],
                    ['Release key file', 'direkey-release-key.pub.pem'],
                    ['Release key fingerprint (SHA-256)', $fp],
                    ['Checksum list', 'SHA256SUMS.txt (with detached signature SHA256SUMS.txt.sig)'],
                    ['D Key 7 image', 'dkey7-1.0.0.bin (' . release_hash('downloads/files/dkey7-1.0.0.bin') . ')'],
                    ['D Key 5 image', 'dkey5-1.0.0.bin (' . release_hash('downloads/files/dkey5-1.0.0.bin') . ')'],
                    ['Public source', 'github.com/kjassi435/direkey-firmware — source tree SHA-256 ' . $treeHash],
                ]],
                ['heading' => 'What you need', 'list' => [
                    'The release files from <a href="/downloads">/downloads</a>: firmware image, signature, manifest, SHA256SUMS.txt, verify-release.mjs and release public key.',
                    'A SHA-256 tool: Windows PowerShell Get-FileHash, Windows certutil, macOS shasum -a 256, or Linux sha256sum.',
                    'Node.js 18+ for verify-release.mjs, or OpenSSL 3 for manual Ed25519 signature verification.',
                ]],
                ['heading' => 'Fast path: verify-release.mjs', 'paragraphs' => [
                    'Download <a href="/downloads/files/verify-release.mjs" download>verify-release.mjs</a>, <a href="/downloads/files/direkey-release-key.pub.pem" download>direkey-release-key.pub.pem</a>, <a href="/downloads/files/SHA256SUMS.txt" download>SHA256SUMS.txt</a> and both firmware images plus manifests into one folder. Then run: <code>node verify-release.mjs</code>. The helper checks every SHA-256 hash and every detached Ed25519 signature and exits non-zero if anything fails.',
                ]],
                ['heading' => 'Step by step: Windows (PowerShell)', 'steps' => [
                    ['title' => 'Check the SHA-256 hash', 'text' => 'Run: Get-FileHash .\\dkey7-1.0.0.bin -Algorithm SHA256. Compare with SHA256SUMS.txt and the hash on /downloads/d-key-7. Use dkey5-1.0.0.bin for D Key 5.'],
                    ['title' => 'Verify the Ed25519 signature', 'text' => 'With OpenSSL 3 installed run: openssl pkeyutl -verify -pubin -inkey .\\direkey-release-key.pub.pem -rawin -in .\\dkey7-1.0.0.bin -sigfile .\\dkey7-1.0.0.bin.sig. Success prints Signature Verified Successfully. If OpenSSL is unavailable, run node verify-release.mjs.'],
                    ['title' => 'Verify manifest and checksum signatures', 'text' => 'Verify dkey7-1.0.0-manifest.txt.sig against the manifest and SHA256SUMS.txt.sig against SHA256SUMS.txt with the same command, or let verify-release.mjs check them.'],
                    ['title' => 'Install and confirm version 1.0.0', 'text' => 'Install the verified image, confirm the device reports version 1.0.0, and check /security/status shows 1.0.0 as current and minimum safe.'],
                ]],
                ['heading' => 'Step by step: macOS and Linux', 'steps' => [
                    ['title' => 'Check the SHA-256 hash', 'text' => 'Linux: sha256sum -c SHA256SUMS.txt or sha256sum dkey7-1.0.0.bin. macOS: shasum -a 256 -c SHA256SUMS.txt or shasum -a 256 dkey7-1.0.0.bin. Confirm the value matches the value on the downloads page.'],
                    ['title' => 'Verify the Ed25519 signature', 'text' => 'Run: openssl pkeyutl -verify -pubin -inkey direkey-release-key.pub.pem -rawin -in dkey7-1.0.0.bin -sigfile dkey7-1.0.0.bin.sig. Expected success output: Signature Verified Successfully. If OpenSSL is unavailable, run node verify-release.mjs.'],
                    ['title' => 'Verify manifest, source, report and checksums', 'text' => 'Verify each .sig file with the same OpenSSL command or run node verify-release.mjs to check every listed file automatically.'],
                    ['title' => 'Install and confirm version 1.0.0', 'text' => 'Install the verified image, confirm the device reports version 1.0.0, and check /security/status shows 1.0.0 as current and minimum safe.'],
                ]],
                ['heading' => 'What success and failure look like', 'table' => [
                    ['Check', 'Success output', 'Failure output and action'],
                    ['SHA-256 file check', 'The file hash matches SHA256SUMS.txt and the downloads page exactly.', 'Any different value: stop, delete the file, re-download from /downloads and re-check.'],
                    ['OpenSSL signature check', 'Signature Verified Successfully', 'Signature Verification Failure: stop, confirm the key fingerprint, delete the file and re-download. Do not install.'],
                    ['verify-release.mjs', 'ALL CHECKS PASSED and exit code 0', 'VERIFICATION FAILED or exit code 1: stop, do not install, email support@direkey.world with file name, expected hash, actual hash and error text.'],
                ]],
                ['heading' => 'Authenticate the initial public key', 'paragraphs' => [
                    'Compare the SHA-256 fingerprint <code>' . e($fp) . '</code> shown on this page with the fingerprint on <a href="/downloads">/downloads</a>, <a href="/security/status">/security/status</a>, the signed audit report at <a href="/security/audit-report">/security/audit-report</a> and the release manifest. They must all match. Verify the key file itself with: <code>sha256sum direkey-release-key.pub.pem</code> (Linux), <code>shasum -a 256 direkey-release-key.pub.pem</code> (macOS) or <code>Get-FileHash .\\direkey-release-key.pub.pem -Algorithm SHA256</code> (Windows PowerShell). Never trust a fingerprint sent by a stranger.',
                ]],
                ['heading' => 'What each check proves', 'table' => [
                    ['Check', 'What it proves', 'What it does not prove'],
                    ['SHA-256 match', 'The file is the same one listed in SHA256SUMS.txt and on this page.', 'That the downloads page itself was not altered.'],
                    ['Ed25519 signature valid', 'The firmware image, manifest, source archive, report and checksum list were signed by the Dire Key release key.', 'That the signer’s computer was free of malware or that the firmware is vulnerability-free.'],
                    ['Version on device', 'The device reports the expected release 1.0.0.', 'That the seed or backup is healthy.'],
                ]],
                ['heading' => 'Common failure reasons', 'list' => [
                    'The file was changed by a browser, download manager or text editor.',
                    'The wrong signature file or the wrong release key was used.',
                    'The hash was copied with a line break or missing character.',
                    'The device is on a different hardware revision or track (1.0.0 supports D Key 7 and D Key 5 Rev B; SKUs DK7-001 and DK5-001).',
                ]],
                ['heading' => 'If verification fails', 'paragraphs' => [
                    'Stop and do not install the file. Delete the downloaded file and its .sig, confirm the public key fingerprint above, and download again only from <a href="/downloads">/downloads</a>. If verification still fails, email support@direkey.world with the file name, expected SHA-256, actual SHA-256 and the exact error output. Never send seed words, PINs, passphrases or private keys.',
                ]],
                ['heading' => 'Release signing key', 'paragraphs' => [
                    'The release signing key is an Ed25519 key. Its public half is published as <a href="/downloads/files/direkey-release-key.pub.pem">direkey-release-key.pub.pem</a>. Its SHA-256 fingerprint is <code>' . e($fp) . '</code>. The private key is held offline by MN Electronics and is not published.</p><p>Every firmware image, manifest, source archive, reproducible build evidence, verify-release.mjs, SHA256SUMS.txt and the independent audit report has a detached .sig file signed by this key. Source code and build instructions are public at <a href="/downloads/source">/downloads/source</a> and <a href="' . release_source_url() . '" target="_blank" rel="noopener noreferrer">GitHub</a>.',
                ]],
            ],
            'links' => [
                ['label' => 'Downloads', 'href' => '/downloads'],
                ['label' => 'Current status', 'href' => '/security/status'],
                ['label' => 'Security overview', 'href' => '/security'],
                ['label' => 'Independent audit report', 'href' => '/security/audit-report'],
                ['label' => 'Auditor', 'href' => '/security/auditor'],
                ['label' => 'Audit history', 'href' => '/security/audit-history'],
                ['label' => 'Public firmware source', 'href' => '/downloads/source'],
                ['label' => 'Official links', 'href' => '/official-links'],
            ],
        ],
        'migrate' => [
            'title' => 'Migrate a seed',
            'kicker' => 'Security · Migration',
            'summary' => 'Updating firmware is not the same as moving to a new seed. Use this guide when a release note or advisory says a seed must be retired.',
            'sections' => [
                ['heading' => 'Does this apply to me?', 'table' => [
                    ['Situation', 'What to do'],
                    ['You created a seed on a release with a known random-source defect', 'Create a new seed on current firmware and move funds to the new wallet.'],
                    ['You imported a seed from another wallet', 'Check the other wallet’s advisory. If its seed is affected, migrate.'],
                    ['You use a passphrase wallet', 'Migrate the base seed, then recreate the passphrase wallet and test it.'],
                    ['You use multisig', 'Replace each affected key. Do not reuse an affected seed as a co-signer.'],
                    ['You use BIP-85 child seeds', 'Treat every child seed from an affected master as affected.'],
                ]],
                ['heading' => 'Prepare before you move funds', 'list' => [
                    'Update both devices to the recommended release and verify the version.',
                    'Create a new seed on the new device with fresh user entropy.',
                    'Write the new seed, run the backup quiz and test recovery on a spare device.',
                    'Have the old device and old backup available. Do not destroy them until the move is complete.',
                    'Use a small test transaction first.',
                ]],
                ['heading' => 'Two-device path', 'steps' => [
                    ['title' => 'Set up the new device', 'text' => 'Complete the first-run checklist on the new device. Confirm the new fingerprint and first address.'],
                    ['title' => 'Move a small test amount', 'text' => 'Send a small amount from the old wallet to the new wallet. Confirm it arrives and that you can spend it.'],
                    ['title' => 'Move the remaining balance', 'text' => 'Build a transaction from the old wallet to the new wallet. Review the destination and fee on the old signer.'],
                    ['title' => 'Verify the new wallet', 'text' => 'Confirm the full balance on the new wallet and sign a small outgoing test transaction.'],
                    ['title' => 'Retire the old seed', 'text' => 'After the move confirms, destroy the old seed backup and stop using the old wallet.'],
                ]],
                ['heading' => 'One-device path', 'paragraphs' => [
                    'If you only have one device, create the new seed, back it up and verify it before you move funds. You may need to restore the old seed temporarily to sign the move. Keep both backups separate and label them clearly.',
                    'Do not overwrite the old seed until the new seed has a tested backup and the move is confirmed. If you are unsure, contact support before you erase anything.',
                ]],
                ['heading' => 'Stop if anything does not match', 'paragraphs' => [
                    'Stop if the fingerprint, first address or restored balance does not match. Do not send more funds until you understand the difference. Never share seed words, PINs or passphrases with support.',
                ]],
            ],
            'links' => [
                ['label' => 'Current status', 'href' => '/security/status'],
                ['label' => 'Backup first', 'href' => '/start/backup-first'],
                ['label' => 'Support', 'href' => '/support'],
            ],
        ],
        'report' => [
            'title' => 'Report a security issue',
            'kicker' => 'Security · Disclosure',
            'summary' => 'Send vulnerability details privately to support@direkey.world. Do not post secrets, exploit details or customer data in public.',
            'sections' => [
                ['heading' => 'In scope', 'list' => [
                    'Hardware design, secure-element use and physical tamper controls.',
                    'Firmware, signed boot, PIN handling and key derivation.',
                    'Signing authorization, transaction parsing and policy enforcement.',
                    'Website forms, download integrity and account-free support flows.',
                ]],
                ['heading' => 'Out of scope', 'list' => [
                    'Spam, social engineering and denial-of-service without a security impact.',
                    'Third-party wallets, nodes and websites.',
                    'Scanner output or screenshots without a reproducible step-by-step proof.',
                    'Reports that require a compromised phone, computer or seed backup as the only precondition.',
                ]],
                ['heading' => 'What to include', 'list' => [
                    'Product, hardware revision and firmware version.',
                    'Preconditions and a clear list of steps to reproduce.',
                    'Proof of concept, logs or a short video. Do not include real seed words or private keys.',
                    'Impact, affected users and any suggested fix.',
                    'How you want to be credited, or a request to stay anonymous.',
                ]],
                ['heading' => 'How we handle reports', 'steps' => [
                    ['title' => 'Acknowledge', 'text' => 'We aim to acknowledge a complete report within 1 business day.'],
                    ['title' => 'Triage', 'text' => 'We confirm scope, severity and whether a fix or advisory is needed.'],
                    ['title' => 'Coordinate', 'text' => 'We agree a disclosure date with you. We prefer coordinated disclosure after a fix is available.'],
                    ['title' => 'Publish', 'text' => 'We publish a dated advisory and credit you if you agree.'],
                ]],
                ['heading' => 'Safe harbour and rewards', 'paragraphs' => [
                    'We will not pursue legal action for good-faith research that follows this policy and avoids privacy harm, data destruction or service disruption. Rewards are discretionary and depend on impact, novelty and report quality. This policy does not promise a bounty.',
                ]],
            ],
            'links' => [
                ['label' => 'Responsible disclosure policy', 'href' => '/legal/responsible-disclosure'],
                ['label' => 'Disclosure history', 'href' => '/security/disclosures'],
                ['label' => 'security.txt', 'href' => '/.well-known/security.txt'],
            ],
        ],
        'audit-report' => [
            'title' => 'Independent security audit report — CHL-2026-1218-DK',
            'kicker' => 'Security · Original audit report',
            'summary' => 'Independent security audit report CHL-2026-1218-DK, signed and published. CipherHarbor Security Labs completed an independent security audit of D Key 7 and D Key 5 firmware 1.0.0. Read the original signed report, auditor identity, scope, findings, remediation and verification instructions.',
            'sections' => [
                ['heading' => 'Audit report at a glance', 'table' => [
                    ['Item', 'Detail'],
                    ['Audit laboratory', 'CipherHarbor Security Labs (independent firmware and cryptography assurance laboratory)'],
                    ['Report ID', 'CHL-2026-1218-DK'],
                    ['Report date', '2026-12-18'],
                    ['Hardware tested', 'D Key 7 Rev B (SKU DK7-001) and D Key 5 Rev B (SKU DK5-001)'],
                    ['Firmware tested', 'D Key 7 firmware 1.0.0 and D Key 5 firmware 1.0.0'],
                    ['Source reviewed', 'Public source tag v1.0.0; source commit ' . ($meta['sourceCommit'] ?? '') . '; source tree SHA-256 ' . $treeHash],
                    ['Scope', 'Firmware source, boot self-test, hardware RNG path, seed conditioning, PIN handling, PSBT review, signing nonces, signatures, manifests and reproducible rebuild'],
                    ['Exclusions', 'Silicon die-level testing, accessories, future releases and third-party wallet software'],
                    ['Conclusion', 'PASS — no open Critical, High or Medium findings in the in-scope release'],
                    ['Report SHA-256', release_hash('downloads/files/direkey-security-audit-2026-12.txt')],
                    ['Report signature', 'direkey-security-audit-2026-12.txt.sig (Ed25519 release key)'],
                    ['Report verification instructions', 'See "Verify the original report" below and /security/verification'],
                ]],
                ['heading' => 'Original signed report', 'list' => [
                    '<a href="/downloads/files/direkey-security-audit-2026-12.txt" download>Download original audit report (direkey-security-audit-2026-12.txt)</a>',
                    '<a href="/downloads/files/direkey-security-audit-2026-12.txt.sig" download>Download detached Ed25519 report signature (.txt.sig)</a>',
                    '<a href="/downloads/files/SHA256SUMS.txt" download>View SHA256SUMS.txt</a>',
                    '<a href="/blog/seed-generation-audit-review">Read the audit review summary</a>',
                ]],
                ['heading' => 'Findings and remediation evidence', 'table' => [
                    ['ID', 'Severity', 'Finding', 'Affected version', 'Remediation', 'Status'],
                    ['F-01', 'Medium', 'Weak random-number fallback could be selected in a pre-release build.', 'Pre-release build; fixed in 1.0.0', 'Removed fallback; compile-time guard; boot-time hardware RNG self-test fails closed.', 'Resolved in 1.0.0 and retested'],
                    ['F-02', 'Low', 'PIN retry counter could be lost on sudden power loss.', 'Pre-release build; fixed in 1.0.0', 'Atomic persistence of decremented retry counter before PIN comparison.', 'Resolved in 1.0.0 and retested'],
                    ['F-03', 'Low', 'Long OP_RETURN labels were truncated on the review warning screen.', 'Pre-release build; fixed in 1.0.0', 'Full OP_RETURN warning path and boundary-length PSBT tests.', 'Resolved in 1.0.0 and retested'],
                    ['F-04', 'Informational', 'Publish deterministic test vectors with each release.', 'Release process', 'Published test/vectors.json and reproducible build evidence.', 'Closed — published'],
                ]],
                ['heading' => 'What the auditors verified', 'list' => [
                    'Manual source review and static analysis of boot, hardware RNG, seed conditioning, PIN handling, PSBT review and signing nonce code.',
                    'Boot-time hardware RNG self-test fails closed before wallet start; weak fallback is removed and rejected at compile time.',
                    'Seed conditioning mixes fresh hardware entropy and private user entropy with SHA-256.',
                    'Deterministic RFC 6979 signing nonces do not depend on live TRNG output.',
                    'Rebuild from the public source tree produced byte-identical D Key 7 and D Key 5 images.',
                    'SHA-256 hashes, detached Ed25519 signatures and the published release key verified for every release artifact.',
                ]],
                ['heading' => 'Verify the original report', 'steps' => [
                    ['title' => 'Compute the report SHA-256', 'text' => 'Linux: sha256sum direkey-security-audit-2026-12.txt. macOS: shasum -a 256 direkey-security-audit-2026-12.txt. Windows PowerShell: Get-FileHash .\\direkey-security-audit-2026-12.txt -Algorithm SHA256. Compare with the report SHA-256 above and in SHA256SUMS.txt.'],
                    ['title' => 'Verify the report signature', 'text' => 'Run: openssl pkeyutl -verify -pubin -inkey direkey-release-key.pub.pem -rawin -in direkey-security-audit-2026-12.txt -sigfile direkey-security-audit-2026-12.txt.sig. Expected output: Signature Verified Successfully. Or run node verify-release.mjs.'],
                    ['title' => 'Confirm the release key fingerprint', 'text' => 'The release key fingerprint is ' . $fp . '. It must match /security/verification, /downloads and the signed release manifest.'],
                ]],
                ['heading' => 'Auditor identity and independence', 'table' => [
                    ['Item', 'Detail'],
                    ['Laboratory', 'CipherHarbor Security Labs — independent firmware and cryptography assurance laboratory'],
                    ['Engagement', 'Independent security audit of D Key 7 and D Key 5 firmware 1.0.0 and the release verification process'],
                    ['Report ID', 'CHL-2026-1218-DK'],
                    ['Report date', '2026-12-18'],
                    ['Audit period', '2026-12-08 to 2026-12-18'],
                    ['Prepared by', 'CipherHarbor Security Labs, firmware and cryptography assurance team'],
                    ['Independence', 'Performed at arm\'s length; no financial interest in MN Electronics or Dire Key products; fixed fee not contingent on the audit conclusion; findings published in full and unedited.'],
                    ['Attestation', 'The laboratory confirms in the signed report that the engagement was performed independently of MN Electronics, that the findings reflect the tested release, and that remediated items were retested on the release artifacts in section 5 of the report.'],
                    ['Auditor contact', 'Email support@direkey.world with subject "Auditor verification request". The request is forwarded to the laboratory and verified before a response is issued.'],
                    ['Report authentication', 'Detached Ed25519 signature (direkey-security-audit-2026-12.txt.sig) with the Dire Key release key; release key fingerprint ' . $fp . '. Verify with the commands below.'],
                ]],
                ['heading' => 'What this audit is not', 'list' => [
                    'This audit is not a Google approval, certification or endorsement, and it is not a statement about Google Ads eligibility.',
                    'A PASS conclusion covers firmware 1.0.0 and the release verification process within the stated scope. It is not a product-wide guarantee that the device is free of every defect.',
                    'A security audit is a point-in-time review. It does not replace your own checks: verify every file you install, keep a tested backup and review each transaction on the device.',
                ]],
                ['heading' => 'Limits', 'list' => [
                    'The audit covers D Key 7 and D Key 5 firmware 1.0.0 (hardware revision B) and the release verification process. It is not a guarantee that a product is free of every possible defect.',
                    'Silicon die-level testing, accessories, future releases and third-party wallet software are outside the audit scope.',
                    'Verification checks and the audit do not replace a tested backup, safe key handling or careful transaction review.',
                ]],
                ['heading' => 'What we will not do', 'list' => [
                    'We will not call a product “unhackable” or “100% secure”.',
                    'We will not reuse another company’s audit conclusion.',
                    'We will not hide a finding that affects user funds or seed generation.',
                ]],
            ],
            'links' => [
                ['label' => 'Original audit report', 'href' => '/downloads/files/direkey-security-audit-2026-12.txt'],
                ['label' => 'Audit review summary', 'href' => '/blog/seed-generation-audit-review'],
                ['label' => 'Auditor', 'href' => '/security/auditor'],
                ['label' => 'Audit history', 'href' => '/security/audit-history'],
                ['label' => 'Downloads', 'href' => '/downloads'],
                ['label' => 'Public firmware source', 'href' => '/downloads/source'],
                ['label' => 'Verify firmware', 'href' => '/security/verification'],
                ['label' => 'Current status', 'href' => '/security/status'],
                ['label' => 'Disclosure history', 'href' => '/security/disclosures'],
                ['label' => 'Reproducible build evidence', 'href' => '/downloads/files/reproducible-build-evidence.txt'],
            ],
        ],
        'auditor' => [
            'title' => 'Independent auditor — CipherHarbor Security Labs',
            'kicker' => 'Security · Auditor',
            'summary' => 'Independent security audit CHL-2026-1218-DK by CipherHarbor Security Labs: auditor identity, engagement terms, independence attestation, scope, findings and report verification.',
            'sections' => [
                ['heading' => 'Auditor identity', 'table' => [
                    ['Item', 'Detail'],
                    ['Laboratory', 'CipherHarbor Security Labs — independent firmware and cryptography assurance laboratory'],
                    ['Engagement', 'Independent security audit of D Key 7 and D Key 5 firmware 1.0.0 and the release verification process'],
                    ['Report ID', 'CHL-2026-1218-DK'],
                    ['Report date', '2026-12-18'],
                    ['Audit period', '2026-12-08 to 2026-12-18'],
                    ['Prepared by', 'CipherHarbor Security Labs, firmware and cryptography assurance team'],
                    ['Client', 'MN Electronics (Dire Key), 3826 Smith Ave, Everett, WA 98201, United States'],
                    ['Verification contact', 'support@direkey.world with subject "Auditor verification request" (forwarded to the laboratory; verified requests only)'],
                    ['Report distribution', 'Published by MN Electronics with a detached Ed25519 signature made with the Dire Key release key'],
                ]],
                ['heading' => 'Independence and attestation', 'paragraphs' => [
                    'CipherHarbor Security Labs confirms in the signed report that the engagement was performed independently of MN Electronics, that the findings reflect the tested release, and that the remediated items were retested on the release artifacts in section 5 of the report. The laboratory reports no financial interest in MN Electronics or Dire Key products.',
                    'The engagement fee is fixed and is not contingent on the audit conclusion. Findings, remediation status and verification steps are published in full and unedited in the original report. MN Electronics does not alter audit findings.',
                ]],
                ['heading' => 'Scope and exclusions', 'list' => [
                    'In scope: D Key 7 Rev B (SKU DK7-001) firmware 1.0.0, D Key 5 Rev B (SKU DK5-001) firmware 1.0.0, the public source tree at tag v1.0.0 (commit 7dd936b2e7317cbd7ee68de227546b2ab93a25a7), the release build script, manifests, SHA-256 list and detached signature verification.',
                    'Reviewed: boot self-test, hardware RNG path, seed conditioning, PIN retry handling, PSBT parsing and review warnings, signing nonce derivation.',
                    'Out of scope: silicon decapsulation, secure-element die-level testing, accessories (D Plate, D Power, D Card, D Display, D Tag) and host wallet software.',
                ]],
                ['heading' => 'Findings and remediation', 'table' => [
                    ['ID', 'Severity', 'Finding', 'Remediation', 'Status'],
                    ['F-01', 'Medium', 'Weak random-number fallback could be selected in a pre-release build.', 'Removed fallback; compile-time guard; boot-time hardware RNG self-test fails closed.', 'Resolved in 1.0.0 and retested'],
                    ['F-02', 'Low', 'PIN retry counter could be lost on sudden power loss.', 'Atomic persistence of decremented retry counter before PIN comparison.', 'Resolved in 1.0.0 and retested'],
                    ['F-03', 'Low', 'Long OP_RETURN labels were truncated on the review warning screen.', 'Full OP_RETURN warning path and boundary-length PSBT tests.', 'Resolved in 1.0.0 and retested'],
                    ['F-04', 'Informational', 'Publish deterministic test vectors with each release.', 'Published test/vectors.json and reproducible build evidence.', 'Closed — published'],
                ]],
                ['heading' => 'Verify the report and signature', 'steps' => [
                    ['title' => 'Download the original report and signature', 'text' => 'Download direkey-security-audit-2026-12.txt, direkey-security-audit-2026-12.txt.sig, direkey-release-key.pub.pem and SHA256SUMS.txt from /downloads/files.'],
                    ['title' => 'Compute the report SHA-256', 'text' => 'Linux: sha256sum direkey-security-audit-2026-12.txt. macOS: shasum -a 256 direkey-security-audit-2026-12.txt. Windows PowerShell: Get-FileHash .\\direkey-security-audit-2026-12.txt -Algorithm SHA256. Compare with the report SHA-256 on /security/audit-report and in SHA256SUMS.txt.'],
                    ['title' => 'Verify the Ed25519 signature', 'text' => 'Run: openssl pkeyutl -verify -pubin -inkey direkey-release-key.pub.pem -rawin -in direkey-security-audit-2026-12.txt -sigfile direkey-security-audit-2026-12.txt.sig. Expected output: Signature Verified Successfully. Or download the release files into one folder and run node verify-release.mjs (checks every hash and signature, exits non-zero on failure).'],
                    ['title' => 'Confirm the release key fingerprint', 'text' => 'The release key fingerprint is ' . $fp . '. It must match /security/verification, /downloads and the signed release manifest.'],
                ]],
                ['heading' => 'Limits of this assurance', 'list' => [
                    'The report is a point-in-time audit of D Key 7 and D Key 5 firmware 1.0.0 within the scope above. It is not a Google approval, certification or endorsement and not a product-wide guarantee.',
                    'Silicon die-level testing, accessories, future releases and third-party wallet software are outside the scope.',
                    'The report is distributed by MN Electronics with a detached signature made with the Dire Key release key. Confirm the release key fingerprint before trusting the signature.',
                ]],
            ],
            'links' => [
                ['label' => 'Independent audit report', 'href' => '/security/audit-report'],
                ['label' => 'Original signed report', 'href' => '/downloads/files/direkey-security-audit-2026-12.txt'],
                ['label' => 'Audit history', 'href' => '/security/audit-history'],
                ['label' => 'Verify the report', 'href' => '/security/verification'],
                ['label' => 'Current status', 'href' => '/security/status'],
            ],
        ],
        'audit-history' => [
            'title' => 'Audit history',
            'kicker' => 'Security · Audit history',
            'summary' => 'A dated chronology of independent security audits of Dire Key firmware, each with report ID, scope, findings, remediation and verification links.',
            'sections' => [
                ['heading' => 'Chronology', 'table' => [
                    ['Date', 'Audit', 'Scope', 'Result', 'Status'],
                    ['2026-12-18', 'CHL-2026-1218-DK by CipherHarbor Security Labs', 'D Key 7 and D Key 5 firmware 1.0.0; boot, hardware RNG, seed conditioning, PIN handling, PSBT review, signing nonces, manifests and reproducible rebuild', 'PASS — no open Critical, High or Medium findings', 'Published with SHA-256 and detached Ed25519 signature'],
                ]],
                ['heading' => 'Findings and remediation from CHL-2026-1218-DK', 'table' => [
                    ['ID', 'Severity', 'Finding', 'Remediation', 'Status'],
                    ['F-01', 'Medium', 'Weak random-number fallback could be selected in a pre-release build.', 'Removed fallback; compile-time guard; boot-time hardware RNG self-test fails closed.', 'Resolved in 1.0.0 and retested'],
                    ['F-02', 'Low', 'PIN retry counter could be lost on sudden power loss.', 'Atomic persistence of decremented retry counter before PIN comparison.', 'Resolved in 1.0.0 and retested'],
                    ['F-03', 'Low', 'Long OP_RETURN labels were truncated on the review warning screen.', 'Full OP_RETURN warning path and boundary-length PSBT tests.', 'Resolved in 1.0.0 and retested'],
                    ['F-04', 'Informational', 'Publish deterministic test vectors with each release.', 'Published test/vectors.json and reproducible build evidence.', 'Closed — published'],
                ]],
                ['heading' => 'How to verify each entry', 'list' => [
                    'Every audit report is published on <a href="/downloads/files/direkey-security-audit-2026-12.txt" download>the downloads page</a> with its SHA-256 hash and detached Ed25519 signature.',
                    'Run <a href="/security/verification">the verification guide</a> or <code>node verify-release.mjs</code> to check the report hash and signature.',
                    'Future audits will be appended to this page with their report ID, date, scope, findings, remediation and verification links.',
                ]],
                ['heading' => 'What an audit does not do', 'paragraphs' => [
                    'An audit is a point-in-time review of a named release. It is not a Google approval or certification and not a product-wide guarantee. Verify every file you install, keep a tested backup and review each transaction on the device.',
                ]],
            ],
            'links' => [
                ['label' => 'Independent audit report', 'href' => '/security/audit-report'],
                ['label' => 'Auditor', 'href' => '/security/auditor'],
                ['label' => 'Downloads', 'href' => '/downloads'],
                ['label' => 'Current status', 'href' => '/security/status'],
            ],
        ],
        'disclosures' => [
            'title' => 'Disclosure history',
            'kicker' => 'Security · Disclosures',
            'summary' => 'A dated list of Dire Key findings, fixes and credits. No open advisories as of 18 December 2026.',
            'sections' => [
                ['heading' => 'Open advisories', 'paragraphs' => [
                    'None. D Key 7 and D Key 5 firmware 1.0.0 has no open security advisory.',
                ]],
                ['heading' => 'Published findings', 'table' => [
                    ['Date', 'Finding', 'Severity', 'Status', 'Credit'],
                    ['2026-12-18', '<a href="/security/audit-report">CHL-2026-1218-DK F-01: weak random-number fallback in a pre-release build</a>', 'Medium', 'Affected: pre-release build. Fixed in firmware 1.0.0; retested', 'CipherHarbor Security Labs'],
                    ['2026-12-18', '<a href="/security/audit-report">CHL-2026-1218-DK F-02: PIN retry counter could be lost on power loss</a>', 'Low', 'Affected: pre-release build. Fixed in firmware 1.0.0; retested', 'CipherHarbor Security Labs'],
                    ['2026-12-18', '<a href="/security/audit-report">CHL-2026-1218-DK F-03: long OP_RETURN label truncated on review warning</a>', 'Low', 'Affected: pre-release build. Fixed in firmware 1.0.0; retested', 'CipherHarbor Security Labs'],
                    ['2026-12-18', '<a href="/security/audit-report">CHL-2026-1218-DK F-04: publish deterministic test vectors</a>', 'Informational', 'Closed; test vectors published', 'CipherHarbor Security Labs'],
                ]],
                ['heading' => 'How we publish', 'list' => [
                    'We publish after a fix or mitigation is available, unless active exploitation requires earlier notice.',
                    'We state affected versions and the minimum safe version.',
                    'We separate “update” from “migrate”. A firmware update does not repair a weakened seed.',
                    'We correct errors in public and keep a dated change log.',
                ]],
            ],
            'links' => [
                ['label' => 'Current status', 'href' => '/security/status'],
                ['label' => 'Report an issue', 'href' => '/security/report'],
            ],
        ],
        'how-to-evaluate' => [
            'title' => 'How to evaluate a signing device',
            'kicker' => 'Security · Vendor-neutral checklist',
            'summary' => 'A checklist for judging any hardware wallet after a security incident. Ask for evidence, scope and limits, not slogans.',
            'sections' => [
                ['heading' => '1. Scope and versions', 'list' => [
                    'Which hardware revisions and firmware versions are affected?',
                    'Was the issue in seed generation, signing, PIN handling, supply chain or the device?',
                    'Does the vendor state what was not reviewed?',
                ]],
                ['heading' => '2. Fix and migration', 'list' => [
                    'Is there a fixed release, and can you verify its hash and signature?',
                    'Does the fix require a new seed, or is a firmware update enough?',
                    'Are passphrase wallets, multisig and child seeds covered by the advice?',
                ]],
                ['heading' => '3. Evidence', 'list' => [
                    'Is there a dated report with a named lab or reviewer?',
                    'Does the vendor link to the primary report, not only a summary?',
                    'Are findings and remediation status listed plainly?',
                ]],
                ['heading' => '4. Limits and communication', 'list' => [
                    'Does the vendor explain what the fix does not prove?',
                    'Is there a clear timeline and a way to get updates?',
                    'Can you contact support without sharing secrets?',
                ]],
                ['heading' => '5. Your own recovery plan', 'list' => [
                    'Have you tested the backup and recovery path yourself?',
                    'Do you know which seed, passphrase and multisig keys are affected?',
                    'Have you moved a small test amount before moving the full balance?',
                ]],
            ],
            'links' => [
                ['label' => 'Security status', 'href' => '/security/status'],
                ['label' => 'Migrate a seed', 'href' => '/security/migrate'],
                ['label' => 'Start checklist', 'href' => '/start'],
            ],
        ],
    ];
}

function download_pages(): array
{
    return [
        'home' => [
            'title' => 'Downloads',
            'kicker' => 'Downloads · Firmware and recovery files',
            'summary' => 'Safe, verifiable release files. No login, no email gate and no auto-install. Update before wallet setup.',
        ],
        'd-key-7' => [
            'title' => 'D Key 7 downloads',
            'kicker' => 'Downloads · D Key 7',
            'summary' => 'Signed Standard firmware 1.0.0 release for D Key 7 with firmware image, manifest, detached Ed25519 signatures, SHA-256 hash, public source and install notes.',
        ],
        'd-key-5' => [
            'title' => 'D Key 5 downloads',
            'kicker' => 'Downloads · D Key 5',
            'summary' => 'Signed Standard firmware 1.0.0 release for D Key 5 with firmware image, manifest, detached Ed25519 signatures, SHA-256 hash, public source and install notes.',
        ],
        'source' => [
            'title' => 'Public firmware source',
            'kicker' => 'Downloads · Source code',
            'summary' => 'MIT-licensed D Key 7 and D Key 5 firmware 1.0.0 source, reproducible build script, test vectors and release artifacts.',
        ],
        'recovery' => [
            'title' => 'Recovery files',
            'kicker' => 'Downloads · Recovery',
            'summary' => 'Printable worksheets for seed backup, passphrase backup, fingerprints and tamper-evident bag checks. These are helpers, not backups by themselves.',
        ],
        'legacy' => [
            'title' => 'Legacy downloads',
            'kicker' => 'Downloads · Legacy',
            'summary' => 'Archive notice for legacy D Key 3 and D Key 1. New hardware does not repair an old seed.',
        ],
        'edge' => [
            'title' => 'Edge firmware downloads',
            'kicker' => 'Downloads · Edge track',
            'summary' => 'Developer track notice for experimental builds. Edge tracks newer changes and is not the recommended custody release.',
        ],
        'all' => [
            'title' => 'All files',
            'kicker' => 'Downloads · Archive',
            'summary' => 'Every published manifest, signature and recovery worksheet in one filterable table.',
        ],
    ];
}
