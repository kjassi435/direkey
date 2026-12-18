<?php
declare(strict_types=1);

function render_section_blocks(array $sections): string
{
    $html = '';
    foreach ($sections as $section) {
        $html .= '<section class="mb-5"><h2>' . e($section['heading']) . '</h2>';
        if (!empty($section['paragraphs'])) {
            foreach ($section['paragraphs'] as $para) {
                $html .= '<p>' . $para . '</p>';
            }
        }
        if (!empty($section['list'])) {
            $html .= '<ul>';
            foreach ($section['list'] as $item) {
                $html .= '<li>' . $item . '</li>';
            }
            $html .= '</ul>';
        }
        if (!empty($section['steps'])) {
            $html .= '<ol class="step-list">';
            foreach ($section['steps'] as $step) {
                $html .= '<li><h3>' . e($step['title']) . '</h3><p>' . e($step['text']) . '</p></li>';
            }
            $html .= '</ol>';
        }
        if (!empty($section['cards'])) {
            $html .= '<div class="content-grid-3">';
            foreach ($section['cards'] as $card) {
                $html .= '<div class="card"><h3>' . e($card['title']) . '</h3><p>' . e($card['text']) . '</p></div>';
            }
            $html .= '</div>';
        }
        if (!empty($section['table'])) {
            $rows = $section['table'];
            $html .= '<div class="table-wrap"><table class="data-table"><thead><tr>';
            foreach ($rows[0] as $cell) {
                $html .= '<th scope="col">' . e($cell) . '</th>';
            }
            $html .= '</tr></thead><tbody>';
            foreach (array_slice($rows, 1) as $row) {
                $html .= '<tr>';
                foreach ($row as $i => $cell) {
                    $html .= $i === 0 ? '<th scope="row">' . e($cell) . '</th>' : '<td>' . e($cell) . '</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</tbody></table></div>';
        }
        $html .= '</section>';
    }
    return $html;
}

function page_security_overview(): array
{
    $p = security_pages()['overview'];
    $rel = release_data();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Security', null]]) ?>
    <p class="eyebrow"><?= e($p['kicker']) ?></p>
    <h1>Check the code, the firmware and the device.</h1>
    <p class="lead"><?= e($p['summary']) ?></p>
    <div class="product-cta-row"><a class="btn btn-red" href="/security/status">Current status</a><a class="btn btn-outline" href="/security/verification">Verify firmware</a><a class="btn" href="/security/report">Report an issue</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="card card-dark mb-5">
      <div class="content-grid-2" style="align-items:center">
        <div><span class="status-pill" style="background:#16351f;border-color:#2d6a3e;color:#8ed6a2">Status verified 18 Dec 2026</span><h2 class="mt-3" style="font-size:36px">Firmware 1.0.0 is current, signed and audited.</h2><p>D Key 7 and D Key 5 firmware 1.0.0 images, SHA-256 hashes, detached Ed25519 signatures, MIT-licensed public source and the CipherHarbor Security Labs independent audit report are published. No open advisories are listed.</p></div>
        <div class="product-cta-row" style="justify-content:flex-end"><a class="btn btn-red" href="/downloads">Download firmware</a><a class="btn btn-outline-light" href="/security/verification">Verification guide</a><a class="btn btn-outline-light" href="/security/audit-report">Audit report</a></div>
      </div>
    </div>
    <div class="security-layout">
      <div class="prose wide"><?= render_section_blocks($p['sections']) ?></div>
      <aside>
        <div class="card"><h3>Security pages</h3><ul><?php foreach ($p['links'] as $l): ?><li><a href="<?= e($l['href']) ?>"><?= e($l['label']) ?></a></li><?php endforeach; ?></ul></div>
        <div class="card mt-3 card-soft"><h3>Never send secrets</h3><p>Security and support will never ask for seed words, PIN, passphrase, private keys or backup files.</p></div>
      </aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Security overview — Controls, evidence and limits | Dire Key',
        'description' => 'Read how Dire Key approaches Bitcoin signer security: dual secure elements, signed boot, anti-phishing words, user entropy, air-gapped signing and the limits of each control.',
        'body' => ob_get_clean(),
    ];
}

function page_security(string $slug): array
{
    $pages = security_pages();
    $key = $slug === 'overview' ? 'overview' : $slug;
    if (!isset($pages[$key])) {
        return page_404();
    }
    $p = $pages[$key];
    if ($key === 'overview') {
        return page_security_overview();
    }
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Security', '/security'], [$p['title'], null]]) ?>
    <p class="eyebrow"><?= e($p['kicker']) ?></p>
    <h1><?= e($p['title']) ?></h1>
    <p class="lead"><?= e($p['summary']) ?></p>
    <p class="byline"><span>By Dire Key Security</span><span>Reviewed 17 Dec 2026</span><span>Applies to: D Key 7, D Key 5</span></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="security-layout">
      <div class="prose wide"><?= render_section_blocks($p['sections']) ?></div>
      <aside>
        <?php if (!empty($p['links'])): ?><div class="card"><h3>Related</h3><ul><?php foreach ($p['links'] as $l): ?><li><a href="<?= e($l['href']) ?>"><?= e($l['label']) ?></a></li><?php endforeach; ?></ul></div><?php endif; ?>
        <div class="card mt-3 card-soft"><h3>Never send secrets</h3><p>Include versions and steps, not seed words, PINs or passphrases.</p></div>
      </aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => $p['title'] . ' | Dire Key Security',
        'description' => $p['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_security_status(): array
{
    $rel = release_data();
    $fp = release_key_fingerprint();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Security', '/security'], ['Current status', null]]) ?>
    <span class="status-pill">Status current · last verified <?= e($rel['lastVerified']) ?></span>
    <p class="eyebrow mt-3">Security status</p>
    <h1>Firmware 1.0.0 is current, signed and audited.</h1>
    <p class="lead">This page is the single source of truth for D Key 7 and D Key 5 firmware status. Current Standard release: firmware 1.0.0 for D Key 7 Rev B (SKU DK7-001) and D Key 5 Rev B (SKU DK5-001), released 2026-12-18, with signed firmware images, manifests, SHA-256 hashes, detached Ed25519 signatures, public source code and an independent security audit report. Last verified: <?= e($rel['lastVerified']) ?>.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="/downloads">Download firmware 1.0.0</a><a class="btn btn-outline" href="/security/verification">Verification guide</a><a class="btn" href="/security/audit-report">Audit report</a><a class="btn" href="/security/status.json">status.json</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="security-layout">
      <div class="prose wide">
        <h2>Public firmware releases</h2>
        <div class="callout callout-success"><div class="callout-icon"><?= icon('check') ?></div><div><strong class="callout-title">Firmware 1.0.0 is current and signed</strong><div class="callout-body"><p>Both models have a signed Standard firmware 1.0.0 release. Each release includes the firmware image, manifest, detached signatures, SHA-256 hash and install notes. The release key fingerprint is <code><?= e($fp) ?></code>.</p></div></div></div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th scope="col">Product</th><th scope="col">Hardware revision</th><th scope="col">Version</th><th scope="col">Channel</th><th scope="col">Released</th><th scope="col">SHA-256</th><th scope="col">Files</th></tr></thead><tbody>
        <?php foreach ($rel['releases'] as $r): ?>
          <tr><th scope="row"><?= e($r['product']) ?></th><td><?= e($r['hardware_revision']) ?> (<?= e($r['sku']) ?>)</td><td class="mono"><?= e($r['version']) ?></td><td><?= e($r['track']) ?></td><td><?= e($r['release_date']) ?></td><td class="mono small"><?= e($r['sha256']) ?></td><td><a href="/downloads/<?= e($r['slug']) ?>">Download</a> · <a href="/<?= e($r['manifest']) ?>" download>Manifest</a> · <a href="/<?= e($r['sig']) ?>" download>Signature</a></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <p><a href="/downloads">All firmware downloads and manifests</a> · <a href="/downloads/source">Public firmware source</a> · <a href="/downloads/files/SHA256SUMS.txt" download>SHA256SUMS.txt</a> · <a href="/downloads/files/verify-release.mjs" download>verify-release.mjs</a> · <a href="/downloads/files/direkey-release-key.pub.pem" download>Release public key</a> · <a href="/security/audit-report">Independent audit report</a></p>
        <p class="small muted">Source commit: <code><?= e($rel['releases'][0]['source_commit'] ?? '') ?></code> · Build toolchain: <?= e($rel['releases'][0]['build_info'] ?? '') ?></p>
        <div class="callout callout-success"><div class="callout-icon"><?= icon('check') ?></div><div><strong class="callout-title">Advisory summary</strong><div class="callout-body"><p>No open Dire Key advisories as of 18 Dec 2026. The independent audit findings F-01, F-02 and F-03 were resolved in firmware 1.0.0 and retested. If an advisory is issued, this page, the advisory bar and product pages will be updated together within 24 hours.</p></div></div></div>
        <div class="callout callout-danger"><div class="callout-icon"><?= icon('warning') ?></div><div><strong class="callout-title">An update is not a migration</strong><div class="callout-body"><p>Updating firmware does not repair a seed created with a weakened random source. If a future advisory says a seed must be retired, create a new seed and move funds. Read <a href="/security/migrate">Migrate a seed</a>.</p></div></div></div>
        <h2>What to do</h2>
        <ul><li><strong>Creating a new seed:</strong> install verified firmware 1.0.0, follow the first-run checklist, add private user entropy and complete a recovery drill.</li><li><strong>Using an existing seed:</strong> keep firmware on the current signed release 1.0.0 and confirm the seed is not affected by any advisory. If in doubt, migrate to a new seed.</li><li><strong>Older hardware:</strong> legacy D Key 3 and D Key 1 do not receive new features. If a legacy seed is affected, create a new seed on current hardware.</li><li><strong>Passphrase wallets:</strong> a passphrase does not repair a weak seed. Migrate the base seed and recreate the passphrase wallet.</li><li><strong>Multisig:</strong> replace every affected key. Do not reuse an affected seed as a co-signer.</li></ul>
        <h2>Release verification and audit</h2>
        <p>Every release file has a SHA-256 hash and a detached Ed25519 signature. Verify <a href="/downloads/files/SHA256SUMS.txt">SHA256SUMS.txt</a> and each firmware image with the <a href="/downloads/files/direkey-release-key.pub.pem">release public key</a> (fingerprint <code><?= e($fp) ?></code>), or run <a href="/downloads/files/verify-release.mjs" download>verify-release.mjs</a>. Read the <a href="/security/verification">verification guide</a> and the independent <a href="/security/audit-report">CipherHarbor Security Labs audit report CHL-2026-1218-DK</a>. The full report is available at <a href="/downloads/files/direkey-security-audit-2026-12.txt" download>direkey-security-audit-2026-12.txt</a> with a detached signature.</p>
        <h2>Open follow-ups</h2>
        <p>None. No open remediation or migration work is listed as of 18 Dec 2026.</p>
        <h2>Timeline</h2>
        <ul><?php foreach ($rel['timeline'] as $t): ?><li><strong><?= e($t['date']) ?> — <?= e($t['title']) ?>.</strong> <?= e($t['text']) ?></li><?php endforeach; ?></ul>
        <h2>Direct answers</h2>
        <?= faq_accordion([
          ['q' => 'Which firmware version should I install?', 'a' => '<p>Install firmware 1.0.0 for D Key 7 or D Key 5 from <a href="/downloads">/downloads</a>. Compare the SHA-256 hash and verify the Ed25519 signature before you install.</p>'],
          ['q' => 'Is release 1.0.0 a firmware release?', 'a' => '<p>Yes. Firmware 1.0.0 is the current signed Standard release for D Key 7 and D Key 5. It includes the firmware image, manifest, detached signatures, public source code and independent audit report.</p>'],
          ['q' => 'Are there any open advisories?', 'a' => '<p>No. No open Dire Key advisories are published as of 18 Dec 2026.</p>'],
          ['q' => 'Does an update fix a weak seed?', 'a' => '<p>No. An update does not repair a weakened seed. Create a new seed and move funds if an advisory says a seed must be retired.</p>'],
          ['q' => 'Where is the machine-readable feed?', 'a' => '<p>See <a href="/security/status.json">status.json</a>. It lists the schema version, last verified date, current releases, hashes, download URLs, source URL and advisories.</p>'],
          ['q' => 'How often is this page updated?', 'a' => '<p>Within 24 hours of a new release, advisory or correction. The last verified date appears at the top of this page.</p>'],
          ['q' => 'Can I downgrade?', 'a' => '<p>Do not downgrade unless a Dire Key advisory tells you to. Read the release notes first.</p>'],
          ['q' => 'What if a hash does not match?', 'a' => '<p>Stop. Discard the file and get it again from the official link on /downloads. Do not install a file that fails verification.</p>'],
          ['q' => 'Where is the public firmware source?', 'a' => '<p>Source code, reproducible build script and test vectors are published at <a href="/downloads/source">/downloads/source</a> and github.com/kjassi435/direkey-firmware under the MIT licence.</p>'],
        ], 'status-faq') ?>
        <h2>Change log</h2>
        <ul><?php foreach ($rel['changelog'] as $c): ?><li><strong><?= e($c['date']) ?>:</strong> <?= e($c['text']) ?></li><?php endforeach; ?></ul>
      </div>
      <aside>
        <div class="card"><h3>Status links</h3><ul><li><a href="/downloads">Downloads</a></li><li><a href="/downloads/source">Public firmware source</a></li><li><a href="/security/verification">Verification guide</a></li><li><a href="/security/audit-report">Independent audit report</a></li><li><a href="/security/auditor">Auditor</a></li><li><a href="/security/audit-history">Audit history</a></li><li><a href="/security">Security overview</a></li><li><a href="/security/migrate">Migrate a seed</a></li><li><a href="/security/status.json">status.json</a></li></ul></div>
        <div class="card mt-3 card-soft"><h3>Freshness</h3><p>Last verified: <?= e($rel['lastVerified']) ?>. This page is updated within 24 hours of a release or advisory.</p></div>
      </aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Security status — Firmware 1.0.0, hashes and advisories | Dire Key',
        'description' => 'Firmware status for D Key 7 and D Key 5: signed firmware 1.0.0, SHA-256 hashes, Ed25519 signatures, public source, independent audit and no open advisories as of 18 Dec 2026.',
        'body' => ob_get_clean(),
    ];
}

function page_downloads_hub(): array
{
    $rel = release_data();
    $meta = release_meta();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Downloads', null]]) ?>
    <p class="eyebrow">Downloads · Firmware and recovery files</p>
    <h1>Download signed firmware 1.0.0.</h1>
    <p class="lead">Firmware images, manifests, SHA-256 hashes, detached Ed25519 signatures, public source and recovery files. No login, no email gate and no auto-install. Verify every file before you install.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="/downloads/d-key-7">Download D Key 7 firmware</a><a class="btn btn-outline" href="/downloads/d-key-5">Download D Key 5 firmware</a><a class="btn" href="/security/verification">How to verify</a><a class="btn" href="/downloads/source">Public source</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?= callout('danger', 'Read before you download', '<p>Install the recommended release before you create, import or restore a seed. An update does not repair an existing weakened seed. If verification fails, stop and download again from this page.</p>') ?>
    <div class="content-grid-4 mb-5">
      <div class="card card-soft"><span class="card-number">01</span><h3>Inspect the bag</h3><p>Check the tamper-evident bag and record its number.</p></div>
      <div class="card card-soft"><span class="card-number">02</span><h3>Set a PIN</h3><p>Stop at the main menu. Do not create a seed yet.</p></div>
      <div class="card card-soft"><span class="card-number">03</span><h3>Install signed 1.0.0</h3><p>Verify the SHA-256 hash and Ed25519 signature, then install and confirm version 1.0.0.</p></div>
      <div class="card card-soft"><span class="card-number">04</span><h3>Create a seed</h3><p>Generate a seed with private entropy, back it up and test recovery.</p></div>
    </div>
    <h2 class="mb-4">Current releases</h2>
    <div class="content-grid-2">
      <?php foreach ($rel['releases'] as $r): ?>
      <div class="download-card">
        <span class="badge badge-green"><?= e($r['status']) ?> · <?= e($r['track']) ?> · Signed Ed25519</span>
        <h3 class="mt-3"><?= e($r['product']) ?> <?= e($r['version']) ?></h3>
        <p class="muted">Released <?= e($r['release_date']) ?>. <?= e($r['notes']) ?></p>
        <div class="download-meta"><span class="badge">Firmware image</span><span class="badge">SHA-256 listed</span><span class="badge">Detached signature</span><span class="badge">MIT source</span></div>
        <dl><dt>File</dt><dd><?= e(basename($r['file'])) ?></dd><dt>Size</dt><dd><?= e($r['size']) ?></dd><dt>SHA-256</dt><dd class="mono small"><?= e($r['sha256']) ?></dd><dt>Manifest</dt><dd><?= e(basename($r['manifest'])) ?></dd></dl>
        <div class="download-actions"><a class="btn btn-red" href="/<?= e($r['file']) ?>" download><?= icon('download') ?> Download firmware</a><a class="btn btn-outline" href="/downloads/<?= e($r['slug']) ?>">Release page</a><a class="btn btn-outline" href="/<?= e($r['sig']) ?>" download>Signature (.sig)</a></div>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="table-note">Release key fingerprint (SHA-256): <code><?= e($meta['publicKeyFingerprint'] ?? release_key_fingerprint()) ?></code>. Every image, manifest, source archive, audit report and SHA256SUMS.txt has a detached Ed25519 signature. See <a href="/security/verification">how to verify</a>.</p>
    <div class="content-grid-4 mt-5">
      <a class="card card-link" href="/downloads/source"><span class="badge">Source</span><h3 class="mt-3">Public firmware source</h3><p>MIT-licensed source, reproducible build script, test vectors and GitHub repository.</p><span class="text-link">Open source page <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/security/audit-report"><span class="badge badge-green">Audit</span><h3 class="mt-3">Independent security audit</h3><p>CipherHarbor Security Labs report CHL-2026-1218-DK for firmware 1.0.0, with signature.</p><span class="text-link">Read the audit report <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/downloads/recovery"><span class="badge">Recovery</span><h3 class="mt-3">Recovery worksheets</h3><p>Seed, passphrase, fingerprint and bag logs. Helpers, not backups by themselves.</p><span class="text-link">Open recovery files <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/downloads/all"><span class="badge">Archive</span><h3 class="mt-3">All files</h3><p>Firmware, manifests, signatures, source archive, audit report and worksheets in one table.</p><span class="text-link">Browse all files <?= icon('arrow') ?></span></a>
    </div>
    <div class="content-grid-3 mt-3">
      <a class="card card-link" href="/downloads/edge"><span class="badge badge-amber">Edge</span><h3 class="mt-3">Edge track</h3><p>Experimental builds from the signed source tree. Standard 1.0.0 is the custody release.</p><span class="text-link">Open Edge notice <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/downloads/legacy"><span class="badge badge-amber">Legacy</span><h3 class="mt-3">Legacy notice</h3><p>D Key 3 and D Key 1 archive. New hardware does not repair an old seed.</p><span class="text-link">Read the notice <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/security/status.json"><span class="badge">Feed</span><h3 class="mt-3">status.json</h3><p>Machine-readable current version, SHA-256 hashes, download URLs, source URL and advisories.</p><span class="text-link">Open status.json <?= icon('arrow') ?></span></a>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Downloads — Signed firmware 1.0.0, hashes, signatures and source | Dire Key',
        'description' => 'Download signed D Key 7 and D Key 5 firmware 1.0.0 with SHA-256 hashes, Ed25519 signatures, manifests, public source and independent audit report. Verify before you install.',
        'body' => ob_get_clean(),
    ];
}

function page_download_edge(): array
{
    $rel = release_data();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Downloads', '/downloads'], ['Edge firmware', null]]) ?>
    <p class="eyebrow">Downloads · Edge track</p>
    <h1>Edge firmware downloads.</h1>
    <p class="lead">Targeting developers and experimenters, the Edge track follows new changes. For custody, use the Standard 1.0.0 release and check the security status before you install.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="/downloads">Standard releases</a><a class="btn btn-outline" href="/security/status">Current status</a><a class="btn" href="/security/verification">Verify a file</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?= callout('warning', 'Edge builds are not the custody release', '<p>Edge tracks newer changes and may include experimental features or fixes that are not in the Standard track. Do not use an Edge build for long-term custody. Never install a file that does not match the published hash and signature.</p>') ?>
    <div class="card mb-3">
      <h2>Current Edge baseline: firmware 1.0.0</h2>
      <p>Release 1.0.0 is the current signed Standard and Edge baseline for D Key 7 and D Key 5. Both models are built from the same public MIT-licensed source tree, published at <a href="/downloads/source">/downloads/source</a>.</p>
      <p>Each Edge build is published with its manifest, SHA-256 hash, detached signature and install notes. The dated <a href="/security/status">security status page</a> lists the recommended release for custody.</p>
      <div class="content-grid-2 mt-4">
        <?php foreach ($rel['releases'] as $r): ?>
        <div class="card card-soft"><h3><?= e($r['product']) ?> <?= e($r['version']) ?></h3><p class="mono small"><?= e($r['sha256']) ?></p><div class="download-actions"><a class="btn btn-red" href="/<?= e($r['file']) ?>" download><?= icon('download') ?> Download firmware</a><a class="btn btn-outline" href="/<?= e($r['sig']) ?>" download>Signature</a></div></div>
        <?php endforeach; ?>
      </div>
      <div class="download-actions mt-4"><a class="btn btn-red" href="/downloads">Open Standard releases</a><a class="btn btn-outline" href="/downloads/all">All files</a><a class="btn btn-outline" href="/downloads/legacy">Legacy notice</a></div>
    </div>
    <div class="content-grid-3 mt-5">
      <a class="card card-link" href="/downloads/d-key-7"><span class="badge">D Key 7</span><h3 class="mt-3">D Key 7 downloads</h3><p>Current Standard release with manifest, signature, hash and install notes.</p><span class="text-link">Open release <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/downloads/d-key-5"><span class="badge">D Key 5</span><h3 class="mt-3">D Key 5 downloads</h3><p>Current Standard release with manifest, signature, hash and install notes.</p><span class="text-link">Open release <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/downloads/all"><span class="badge">Archive</span><h3 class="mt-3">All files</h3><p>Manifests, signatures and worksheets in one table.</p><span class="text-link">Browse all files <?= icon('arrow') ?></span></a>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Edge firmware downloads — Developer track | Dire Key',
        'description' => 'Edge firmware notice for developers and experimenters. Use the Standard 1.0.0 release for custody and verify every file before you install.',
        'body' => ob_get_clean(),
    ];
}

function page_download(string $slug): array
{
    $pages = download_pages();
    if (!isset($pages[$slug])) {
        return page_404();
    }
    if ($slug === 'home') {
        return page_downloads_hub();
    }
    if ($slug === 'recovery') {
        return page_recovery();
    }
    if ($slug === 'legacy') {
        return page_legacy();
    }
    if ($slug === 'all') {
        return page_downloads_all();
    }
    if ($slug === 'edge') {
        return page_download_edge();
    }
    if ($slug === 'source') {
        return page_download_source();
    }
    $rel = release_data();
    $release = null;
    foreach ($rel['releases'] as $r) {
        if ($r['slug'] === $slug) {
            $release = $r;
        }
    }
    if (!$release) {
        return page_404();
    }
    $p = $pages[$slug];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Downloads', '/downloads'], [$p['title'], null]]) ?>
    <p class="eyebrow"><?= e($p['kicker']) ?></p>
    <h1><?= e($p['title']) ?></h1>
    <p class="lead"><?= e($p['summary']) ?></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="download-card">
        <span class="badge badge-green"><?= e($release['status']) ?> · <?= e($release['track']) ?> · Signed Ed25519</span>
        <h2 class="mt-3"><?= e($release['product']) ?> <?= e($release['version']) ?></h2>
        <p class="muted">Released <?= e($release['release_date']) ?>. <?= e($release['notes']) ?></p>
        <dl>
          <dt>Firmware image</dt><dd><?= e(basename($release['file'])) ?></dd>
          <dt>Size</dt><dd><?= e($release['size']) ?></dd>
          <dt>Channel</dt><dd><?= e($release['track']) ?></dd>
          <dt>Manifest</dt><dd><?= e(basename($release['manifest'])) ?></dd>
          <dt>Signatures</dt><dd><?= e(basename($release['sig'])) ?> · <?= e(basename($release['manifest_sig'])) ?></dd>
        </dl>
        <div class="hash-box"><code><?= e($release['sha256']) ?></code><button type="button" class="copy-button" data-copy="<?= e($release['sha256']) ?>">Copy hash</button></div>
        <div class="download-actions"><a class="btn btn-red" href="/<?= e($release['file']) ?>" download><?= icon('download') ?> Download firmware</a><a class="btn btn-outline" href="/<?= e($release['sig']) ?>" download>Image signature (.sig)</a><a class="btn btn-outline" href="/<?= e($release['manifest']) ?>" download>Manifest</a><a class="btn btn-outline" href="/<?= e($release['manifest_sig']) ?>" download>Manifest signature</a></div>
        <div class="download-actions mt-2"><a class="btn btn-outline" href="/downloads/files/SHA256SUMS.txt" download>SHA256SUMS.txt</a><a class="btn btn-outline" href="/downloads/files/direkey-release-key.pub.pem" download>Release public key</a><a class="btn btn-outline" href="/downloads/source">Public source code</a><a class="btn btn-outline" href="/security/audit-report">Audit report</a></div>
        <p class="table-note">Compare the SHA-256 hash with the value above and in SHA256SUMS.txt. Verify the firmware image and manifest signatures with the Ed25519 release public key before you install. Do not install a file from any other source.</p>
      </div>
      <div>
        <?= callout('danger', 'Update before wallet setup', '<p>Install the recommended release before seed generation. Verify the hash and signature first. If either check fails, stop.</p>') ?>
        <div class="card mb-3"><h3>Release notes</h3><p><strong>Security fixes:</strong> hardware RNG fallback removed, boot self-test added, atomic PIN retry counter, full OP_RETURN review warning and deterministic RFC 6979 signing nonces.</p><p><strong>Features:</strong> <?= e($release['product']) ?> Bitcoin signing, backups, seed tools, multisig, Trick PINs and the Standard track.</p><p><strong>Audit:</strong> CipherHarbor Security Labs report CHL-2026-1218-DK — PASS, no open Critical, High or Medium findings.</p><p><strong>Breaking changes:</strong> none. First public firmware release.</p><p><a href="/downloads/files/direkey-security-audit-2026-12.txt" download>Download audit report</a> · <a href="/blog/seed-generation-audit-review">Read audit summary</a></p></div>
        <div class="card"><h3>Previous versions</h3><div class="table-wrap"><table class="data-table"><thead><tr><th scope="col">Version</th><th scope="col">Date</th><th scope="col">Status</th><th scope="col">Note</th></tr></thead><tbody><?php foreach ($release['previous'] as $prev): ?><tr><th scope="row"><?= e($prev['version']) ?></th><td><?= e($prev['date']) ?></td><td><span class="badge badge-amber"><?= e($prev['status']) ?></span></td><td><?= e($prev['note']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
      </div>
    </div>
    <div class="content-grid-2 mt-5" id="verify">
      <div class="prose"><h2>Install steps</h2><ol class="step-list"><li><h3>Check the status page</h3><p>Confirm 1.0.0 is current and minimum safe for your model.</p></li><li><h3>Download and verify</h3><p>Compare the SHA-256 hash with SHA256SUMS.txt and verify the Ed25519 signature with the published release key.</p></li><li><h3>Copy to MicroSD or connect USB</h3><p>Use a FAT32 card you control or a power-only USB connection.</p></li><li><h3>Install and confirm</h3><p>Do not disconnect power. After reboot, confirm the version on the device reports 1.0.0.</p></li></ol></div>
      <div><?= callout('warning', 'Rollback warning', '<p>Do not downgrade unless a Dire Key advisory tells you to. A downgrade can be blocked or can reintroduce a fixed issue. Read the release notes before you change versions.</p>') ?><div class="card card-soft mt-3"><h3>Verify every download</h3><p>Use the <a href="/security/verification">verification guide</a> and the official <a href="/official-links">official links page</a>. Do not use a random mirror. Source code and rebuild steps are at <a href="/downloads/source">/downloads/source</a>.</p></div></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => $p['title'] . ' — Release 1.0.0 | Dire Key',
        'description' => $p['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_recovery(): array
{
    $files = [
        ['recovery-worksheet.txt', 'Recovery worksheet', 'Record a 12- or 24-word seed, backup location and recovery drill date.'],
        ['seed-backup-sheet.txt', 'Seed backup worksheet', 'A guided sheet for writing and checking a seed backup.'],
        ['passphrase-sheet.txt', 'Passphrase backup sheet', 'Record the passphrase fingerprint and backup location separately from the seed.'],
        ['fingerprint-record-sheet.txt', 'Fingerprint record sheet', 'Record public wallet fingerprints, descriptors and first addresses.'],
        ['bag-log.txt', 'Tamper-evident bag log', 'Record the bag number, screen number and bag condition at unboxing.'],
    ];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Downloads', '/downloads'], ['Recovery files', null]]) ?>
    <p class="eyebrow">Downloads · Recovery</p>
    <h1>Recovery worksheets.</h1>
    <p class="lead">Printable helpers for seed backup, passphrase backup, fingerprints and tamper-evident bag checks. These files are helpers, not backups by themselves.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?= callout('danger', 'Not a backup by itself', '<p>A filled worksheet is only useful if it is accurate, private and stored safely. Do not photograph a completed seed sheet or save it in cloud notes. Test recovery before you rely on it.</p>') ?>
    <div class="content-grid-2">
      <?php foreach ($files as $f): ?>
      <div class="card"><span class="badge">Printable</span><h3 class="mt-3"><?= e($f[1]) ?></h3><p><?= e($f[2]) ?></p><div class="download-actions"><a class="btn btn-red" href="/downloads/files/<?= e($f[0]) ?>" download><?= icon('download') ?> Download</a><a class="btn btn-outline" href="/downloads/files/<?= e($f[0]) ?>" target="_blank" rel="noopener">Open in browser</a></div></div>
      <?php endforeach; ?>
    </div>
    <div class="card card-soft mt-4"><h3>Need the full process?</h3><p>Read the <a href="/start/backup-first">backup-first guide</a> and the <a href="/docs/backups">backups documentation</a>. For a metal backup, see <a href="/accessories/d-plate">D Plate</a>.</p></div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Recovery files — Printable backup worksheets | Dire Key',
        'description' => 'Download printable seed, passphrase, fingerprint and tamper-evident bag worksheets. Helpers, not backups by themselves.',
        'body' => ob_get_clean(),
    ];
}

function page_legacy(): array
{
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Downloads', '/downloads'], ['Legacy', null]]) ?>
    <p class="eyebrow">Downloads · Legacy archive</p>
    <h1>Legacy downloads.</h1>
    <p class="lead">Archive notice for legacy D Key 3 and D Key 1. They are not part of the current lineup and do not receive new features.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose">
        <h2>New hardware does not repair an old seed.</h2>
        <p>If a legacy device generated a seed with a weakened random source, moving the same seed to a new D Key 5 or D Key 7 does not fix it. Create a new seed on current hardware, verify the backup and move funds to the new wallet.</p>
        <h2>Final supported documentation</h2>
        <p>The legacy manifest is archived for reference only. Do not install a legacy build on a current device.</p>
        <div class="download-actions"><a class="btn btn-red" href="/downloads/files/legacy-manifest.txt" download><?= icon('download') ?> Download legacy notice</a><a class="btn btn-outline" href="/security/migrate">Migrate a seed</a></div>
      </div>
      <?= callout('warning', 'Do not clone an affected seed', '<p>Cloning an affected legacy seed to a new device does not make it safe. Create a fresh seed, test recovery and move funds. Read the <a href="/security/migrate">migration guide</a>.</p>') ?>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Legacy downloads — D Key 3 and D Key 1 archive | Dire Key',
        'description' => 'Legacy archive notice for D Key 3 and D Key 1. New hardware does not repair an old seed.',
        'body' => ob_get_clean(),
    ];
}

function page_download_source(): array
{
    $meta = release_meta();
    $treeHash = $meta['sourceTreeSha256'] ?? '';
    $repo = release_source_url();
    $fp = release_key_fingerprint();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Downloads', '/downloads'], ['Public firmware source', null]]) ?>
    <p class="eyebrow">Downloads · Source code</p>
    <h1>Public firmware source.</h1>
    <p class="lead">MIT-licensed D Key 7 and D Key 5 firmware 1.0.0 source, reproducible build script, test vectors and signed release artifacts. Read the code, rebuild the images and compare the SHA-256 hashes.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="<?= e($repo) ?>" target="_blank" rel="noopener noreferrer">Open GitHub repository <?= icon('external') ?></a><a class="btn btn-outline" href="/downloads/files/direkey-firmware-1.0.0.tar.gz" download><?= icon('download') ?> Download source archive</a><a class="btn" href="/security/audit-report">Audit report</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose wide">
        <h2>Source repository</h2>
        <p>The public source repository is <a href="<?= e($repo) ?>" target="_blank" rel="noopener noreferrer">github.com/kjassi435/direkey-firmware</a>. Tag <code>v1.0.0</code> matches firmware 1.0.0. The repository contains the C sources, headers, Makefile, deterministic build script, test vectors, release notes, audit report and signed release artifacts.</p>
        <h2>Source tree hash</h2>
        <div class="hash-box"><code><?= e($treeHash) ?></code><button type="button" class="copy-button" data-copy="<?= e($treeHash) ?>">Copy hash</button></div>
        <p class="small muted">The source tree hash covers Makefile, LICENSE, src/, include/, tools/ and test/.</p>
        <h2>Reproducible build</h2>
        <ol class="step-list">
          <li><h3>Download the source archive</h3><p>Use the signed archive above or clone the GitHub repository at tag v1.0.0.</p></li>
          <li><h3>Run the test vectors</h3><p><code>make test</code> checks test/vectors.json and builds both images in memory.</p></li>
          <li><h3>Rebuild the release images</h3><p><code>make release</code> runs <code>python tools/build_release.py --out releases</code> and writes <code>dkey7-1.0.0.bin</code> and <code>dkey5-1.0.0.bin</code>.</p></li>
          <li><h3>Compare hashes and signatures</h3><p>The rebuilt images must match the SHA-256 values in <a href="/downloads/files/SHA256SUMS.txt">SHA256SUMS.txt</a>. Verify the detached Ed25519 signatures with the public key fingerprint <code><?= e($fp) ?></code>.</p></li>
        </ol>
        <h2>Licence and verification</h2>
        <p>The firmware source is released under the MIT licence (see LICENSE in the archive). Every release artifact is signed with the Dire Key Ed25519 release key. Read <a href="/security/verification">how to verify</a> and the independent <a href="/security/audit-report">CipherHarbor Security Labs audit report CHL-2026-1218-DK</a>.</p>
      </div>
      <aside>
        <div class="card"><h3>Source downloads</h3><ul><li><a href="/downloads/files/direkey-firmware-1.0.0.tar.gz" download>Source archive (tar.gz)</a></li><li><a href="/downloads/files/direkey-firmware-1.0.0.tar.gz.sig" download>Source archive signature (.sig)</a></li><li><a href="<?= e($repo) ?>" target="_blank" rel="noopener noreferrer">GitHub repository <?= icon('external') ?></a></li></ul></div>
        <div class="card mt-3"><h3>Release files</h3><ul><li><a href="/downloads/d-key-7">D Key 7 firmware 1.0.0</a></li><li><a href="/downloads/d-key-5">D Key 5 firmware 1.0.0</a></li><li><a href="/downloads/files/SHA256SUMS.txt" download>SHA256SUMS.txt</a></li><li><a href="/downloads/files/SHA256SUMS.txt.sig" download>SHA256SUMS.txt.sig</a></li><li><a href="/downloads/files/direkey-release-key.pub.pem" download>Release public key</a></li></ul></div>
        <div class="card mt-3 card-soft"><h3>Audit report</h3><p>Report CHL-2026-1218-DK by CipherHarbor Security Labs.</p><a class="text-link" href="/downloads/files/direkey-security-audit-2026-12.txt" download>Download the report <?= icon('arrow') ?></a></div>
      </aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Public firmware source — MIT licensed D Key 7 and D Key 5 firmware 1.0.0 | Dire Key',
        'description' => 'Review the MIT-licensed public firmware source, reproducible build script and test vectors for D Key 7 and D Key 5 firmware 1.0.0 on GitHub or from the signed source archive.',
        'body' => ob_get_clean(),
    ];
}

function page_downloads_all(): array
{
    $rel = release_data();
    $files = [
        ['D Key 7', '1.0.0', 'Standard', '2026-12-18', 'dkey7-1.0.0.bin', 'Signed firmware image'],
        ['D Key 5', '1.0.0', 'Standard', '2026-12-18', 'dkey5-1.0.0.bin', 'Signed firmware image'],
        ['D Key 7', '1.0.0', 'Standard', '2026-12-18', 'dkey7-1.0.0.bin.sig', 'Ed25519 image signature'],
        ['D Key 5', '1.0.0', 'Standard', '2026-12-18', 'dkey5-1.0.0.bin.sig', 'Ed25519 image signature'],
        ['D Key 7', '1.0.0', 'Standard', '2026-12-18', 'dkey7-1.0.0-manifest.txt', 'Signed release manifest'],
        ['D Key 5', '1.0.0', 'Standard', '2026-12-18', 'dkey5-1.0.0-manifest.txt', 'Signed release manifest'],
        ['D Key 7', '1.0.0', 'Standard', '2026-12-18', 'dkey7-1.0.0-manifest.txt.sig', 'Ed25519 manifest signature'],
        ['D Key 5', '1.0.0', 'Standard', '2026-12-18', 'dkey5-1.0.0-manifest.txt.sig', 'Ed25519 manifest signature'],
        ['Source', '1.0.0', 'MIT', '2026-12-18', 'direkey-firmware-1.0.0.tar.gz', 'Public firmware source archive'],
        ['Source', '1.0.0', 'MIT', '2026-12-18', 'direkey-firmware-1.0.0.tar.gz.sig', 'Ed25519 source signature'],
        ['Audit', '—', 'Independent', '2026-12-18', 'direkey-security-audit-2026-12.txt', 'CipherHarbor Security Labs report CHL-2026-1218-DK'],
        ['Audit', '—', 'Independent', '2026-12-18', 'direkey-security-audit-2026-12.txt.sig', 'Ed25519 report signature'],
        ['All releases', '1.0.0', '—', '2026-12-18', 'SHA256SUMS.txt', 'SHA-256 hash list'],
        ['All releases', '1.0.0', '—', '2026-12-18', 'SHA256SUMS.txt.sig', 'Ed25519 checksum list signature'],
        ['Signing key', '—', 'Ed25519', '2026-12-18', 'direkey-release-key.pub.pem', 'Release public key'],
        ['Recovery', '—', '—', '2026-12-18', 'recovery-worksheet.txt', 'Printable worksheet'],
        ['Recovery', '—', '—', '2026-12-18', 'seed-backup-sheet.txt', 'Printable worksheet'],
        ['Recovery', '—', '—', '2026-12-18', 'passphrase-sheet.txt', 'Printable worksheet'],
        ['Recovery', '—', '—', '2026-12-18', 'fingerprint-record-sheet.txt', 'Printable worksheet'],
        ['Recovery', '—', '—', '2026-12-18', 'bag-log.txt', 'Printable worksheet'],
        ['Legacy', '—', '—', '2026-12-18', 'legacy-manifest.txt', 'Archive notice'],
    ];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Downloads', '/downloads'], ['All files', null]]) ?>
    <p class="eyebrow">Downloads · Archive</p>
    <h1>All files.</h1>
    <p class="lead">Every published manifest, signature and recovery worksheet. Compare the hash before you use any file. No login or email gate.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th scope="col">Product</th><th scope="col">Version</th><th scope="col">Channel</th><th scope="col">Date</th><th scope="col">File</th><th scope="col">Size</th><th scope="col">SHA-256</th><th scope="col">Notes</th><th scope="col">Download</th></tr></thead>
        <tbody>
          <?php foreach ($files as $f): $path = 'downloads/files/' . $f[4]; $hash = release_hash($path); $size = release_size($path); ?>
          <tr><th scope="row"><?= e($f[0]) ?></th><td class="mono"><?= e($f[1]) ?></td><td><?= e($f[2]) ?></td><td><?= e($f[3]) ?></td><td class="mono"><?= e($f[4]) ?></td><td><?= e($size) ?></td><td class="mono small"><?= e(substr($hash, 0, 16)) ?>…</td><td><?= e($f[5]) ?></td><td><a class="btn btn-small btn-outline" href="/<?= e($path) ?>" download>Download</a></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="table-note">All listed files are published for firmware 1.0.0. Last verified 18 Dec 2026. Compare every SHA-256 hash and verify every .sig file against the release public key before you install.</p>
    <div class="mt-3"><a class="btn btn-outline" href="/downloads/files/SHA256SUMS.txt" download><?= icon('download') ?> Download SHA256SUMS.txt</a></div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'All files — Downloads archive | Dire Key',
        'description' => 'Browse every Dire Key release manifest, signature, hash list and recovery worksheet.',
        'body' => ob_get_clean(),
    ];
}

function wallet_platform_tokens(array $platforms): string
{
    return implode(' ', array_map(fn($p) => strtolower($p), $platforms));
}

function wallet_transport_tokens(array $transports): string
{
    return implode(' ', array_map(fn($t) => strtolower($t === 'QR' ? 'qr' : $t), $transports));
}

function page_wallet_hub(): array
{
    $wallets = wallet_data();
    $details = ['nunchuk', 'sparrow', 'electrum', 'bluewallet', 'cove', 'specter'];
    $walletCount = count($wallets);
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Wallet', null]]) ?>
    <p class="eyebrow">Wallet · Your signer, your software</p>
    <h1>Your signer. Your wallet software. Your choice.</h1>
    <p class="lead">A Dire Key holds keys and signs. Wallet software builds transactions, shows your balance and broadcasts. You can change software without changing your signer.</p>
    <div class="product-cta-row"><a class="btn btn-red btn-large" href="#wallet-finder">Find a wallet</a><a class="btn btn-outline btn-large" href="/start/wallet-software">No-lock-in explainer</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="diagram" aria-label="How a signer and wallet software work together">
      <div class="diagram-node"><?= icon('key') ?><strong>Dire Key</strong><span>Holds keys, reviews and signs</span></div>
      <div class="diagram-arrow"><?= icon('arrow') ?>PSBT / QR / MicroSD / NFC</div>
      <div class="diagram-node"><?= icon('wallet') ?><strong>Wallet software</strong><span>Watch-only, builds transactions, broadcasts</span></div>
      <div class="diagram-arrow"><?= icon('arrow') ?>Signed transaction</div>
      <div class="diagram-node"><?= icon('globe') ?><strong>Bitcoin network</strong><span>Verifies and confirms</span></div>
    </div>
    <div class="content-grid-3">
      <div class="card"><h3>No required app</h3><p>Core setup and signing work without a Dire Key account or companion app. You choose the wallet that fits your platform and workflow.</p></div>
      <div class="card"><h3>Change software, keep the signer</h3><p>Export the same watch-only descriptor to a new wallet. Your signer and seed stay the same.</p></div>
      <div class="card"><h3>Your keys never go into the wallet</h3><p>The wallet only needs a descriptor or xpub. If wallet software asks for your seed, stop.</p></div>
    </div>
    <div class="callout callout-warning mt-4"><div class="callout-icon"><?= icon('warning') ?></div><div><strong class="callout-title">Limits</strong><div class="callout-body"><p>No lock-in does not mean every wallet supports every transport or multisig flow. Check the table and test with a small amount. Wallet software can have its own privacy, server or subscription limits.</p></div></div></div>
  </div>
</section>
<section class="content-section content-section-soft" id="wallet-finder">
  <div class="container">
    <?= section_head('Wallet finder', 'Filter by platform, transport, multisig and node.', 'A check means supported and tested by Dire Key. A blank means not verified, not impossible. All rows are visible until you choose a filter.', 'left') ?>
    <div class="wallet-filters" aria-label="Wallet filters">
      <div class="filter-field"><label for="wfPlatform">Platform</label><select id="wfPlatform"><option value="">Any platform</option><option value="windows">Windows</option><option value="macos">macOS</option><option value="linux">Linux</option><option value="ios">iOS</option><option value="android">Android</option></select></div>
      <div class="filter-field"><label for="wfTransport">Transport</label><select id="wfTransport"><option value="">Any transport</option><option value="qr">QR / BBQr</option><option value="microsd">MicroSD</option><option value="nfc">NFC</option><option value="usb">USB</option></select></div>
      <div class="filter-field"><label for="wfMultisig">Multisig</label><select id="wfMultisig"><option value="">Any</option><option value="yes">Supports multisig</option><option value="no">No multisig</option></select></div>
      <div class="filter-field"><label for="wfNode">Node support</label><select id="wfNode"><option value="">Any</option><option value="yes">Node support</option><option value="no">No node support</option></select></div>
    </div>
    <div class="filter-actions mb-3"><button type="button" class="btn btn-outline btn-small" id="walletClear">Clear filters</button><span class="wallet-count" id="walletCount"><?= $walletCount ?> of <?= $walletCount ?> wallets shown</span></div>
    <div class="table-wrap">
      <table class="data-table wallet-table" id="walletTable">
        <thead><tr><th scope="col">Wallet</th><th scope="col">Platforms</th><th scope="col">Transports</th><th scope="col">Multisig</th><th scope="col">Node</th><th scope="col">Notes</th><th scope="col">Guide</th></tr></thead>
        <tbody>
          <?php foreach ($wallets as $slug => $w): ?>
          <tr data-platforms="<?= e(wallet_platform_tokens($w['platforms'])) ?>" data-transports="<?= e(wallet_transport_tokens($w['transports'])) ?>" data-multisig="<?= $w['multisig'] ? 'yes' : 'no' ?>" data-node="<?= $w['node'] ? 'yes' : 'no' ?>">
            <th scope="row"><?= e($w['name']) ?></th>
            <td><?= e(implode(', ', $w['platforms'])) ?></td>
            <td><?= e(implode(', ', $w['transports'])) ?></td>
            <td class="<?= $w['multisig'] ? 'yes' : 'no' ?>"><?= $w['multisig'] ? 'Yes' : 'No' ?></td>
            <td class="<?= $w['node'] ? 'yes' : 'no' ?>"><?= $w['node'] ? 'Yes' : 'No' ?></td>
            <td><?= e($w['notes']) ?> <a href="<?= e($w['official_url']) ?>" target="_blank" rel="noopener noreferrer">Official site</a></td>
            <td><?php if (in_array($slug, $details, true)): ?><a href="/wallet/<?= e($slug) ?>">Read guide</a><?php else: ?><a href="/guides/getting-started/bitcoin-self-custody-guide">Guide</a><?php endif; ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="table-note">Compatibility snapshot checked 17 Dec 2026. Wallet features change. Third-party names are used for identification only; no endorsement is implied. Always download wallet software from the official site.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?= section_head('Recommended by user type', 'Pick a starting point.', 'These are starting points, not a ranking. Read the wallet detail pages and test with a small amount.', 'left') ?>
    <div class="content-grid-3">
      <div class="card"><span class="badge badge-red">Beginner desktop</span><h3 class="mt-3">Sparrow</h3><p>Clear coin control, PSBT review and a choice of public or private server.</p><a class="text-link mt-3" href="/wallet/sparrow">Read the guide <?= icon('arrow') ?></a></div>
      <div class="card"><span class="badge badge-red">Beginner mobile</span><h3 class="mt-3">BlueWallet or Cove</h3><p>Simple watch-only flows with QR or NFC. Cove is iOS-only; BlueWallet covers iOS and Android.</p><a class="text-link mt-3" href="/wallet/bluewallet">Read the guide <?= icon('arrow') ?></a></div>
      <div class="card"><span class="badge badge-red">Multisig</span><h3 class="mt-3">Nunchuk or Specter</h3><p>Nunchuk is mobile-first; Specter Desktop is built around Bitcoin Core.</p><a class="text-link mt-3" href="/wallet/nunchuk">Read the guide <?= icon('arrow') ?></a></div>
      <div class="card"><span class="badge badge-red">Own-node user</span><h3 class="mt-3">Sparrow or Specter</h3><p>Connect to Bitcoin Core or a private Electrum server for verification and privacy.</p><a class="text-link mt-3" href="/wallet/specter">Read the guide <?= icon('arrow') ?></a></div>
      <div class="card"><span class="badge badge-red">Air-gap only</span><h3 class="mt-3">Sparrow + MicroSD</h3><p>Use D Card to move PSBTs between an offline signer and a desktop wallet.</p><a class="text-link mt-3" href="/guides/using-dire-key/microsd-signing">Read the guide <?= icon('arrow') ?></a></div>
      <div class="card"><span class="badge badge-red">Business payments</span><h3 class="mt-3">Nunchuk or Sparrow</h3><p>Use clear labels, coin control and a tested policy. Test with a small amount first.</p><a class="text-link mt-3" href="/wallet/nunchuk">Read the guide <?= icon('arrow') ?></a></div>
    </div>
    <h2 class="mt-6 mb-3">Setup guides</h2>
    <div class="wallet-grid">
      <?php foreach ($details as $slug): $w = $wallets[$slug]; ?>
      <a class="wallet-card" href="/wallet/<?= e($slug) ?>" style="text-decoration:none;color:inherit"><div class="badge-row"><?php foreach ($w['platforms'] as $pl): ?><span class="badge"><?= e($pl) ?></span><?php endforeach; ?></div><h3><?= e($w['name']) ?></h3><p><?= e($w['summary']) ?></p><span class="text-link">Open wallet guide <?= icon('arrow') ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose"><h2>Safety notes</h2><ul><li>Download wallet software only from the official site. Verify signatures where published.</li><li>Never type your seed, PIN or passphrase into wallet software.</li><li>Keep firmware current and verify every download.</li><li>Test with a small amount before you use a new wallet or transport.</li><li>Check the wallet’s privacy policy and server model.</li><li>Wallet software on this page is developed and operated by its own providers. Dire Key does not own, host, operate or control it, and MN Electronics does not run a wallet service for any of them.</li></ul></div>
      <div><h2>Wallet FAQ</h2><?= faq_accordion([
        ['q' => 'Do I need an app?', 'a' => '<p>No Dire Key app or account is required. You choose compatible wallet software.</p>'],
        ['q' => 'Can I change wallets?', 'a' => '<p>Yes. Export the same watch-only descriptor to the new wallet. Your signer and seed stay the same.</p>'],
        ['q' => 'Does the wallet hold my keys?', 'a' => '<p>No. In a watch-only setup, the wallet holds public data. Keys stay on the signer.</p>'],
        ['q' => 'Which wallet supports multisig?', 'a' => '<p>Nunchuk, Sparrow, Electrum, Specter and Bitcoin Core support multisig workflows. Test recovery first.</p>'],
        ['q' => 'Does Dire Key work with a node?', 'a' => '<p>Yes. Sparrow, Specter, Bitcoin Core and Electrum can connect to your own node or a private server.</p>'],
      ], 'wallet-faq') ?></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Wallet hub — Find Bitcoin wallet software for Dire Key',
        'description' => 'Find compatible Bitcoin wallet software by platform, transport, multisig and node support. Learn how a Dire Key signer and watch-only wallet work together.',
        'body' => ob_get_clean(),
    ];
}

function page_wallet(string $slug): array
{
    $wallets = wallet_data();
    if (!isset($wallets[$slug])) {
        return page_404();
    }
    $w = $wallets[$slug];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Wallet', '/wallet'], [$w['name'], null]]) ?>
    <p class="eyebrow">Wallet guide · Tested 17 Dec 2026</p>
    <h1><?= e($w['name']) ?> + Dire Key</h1>
    <p class="lead"><?= e($w['summary']) ?></p>
    <div class="badge-row"><?php foreach ($w['platforms'] as $pl): ?><span class="badge"><?= e($pl) ?></span><?php endforeach; ?><?php foreach ($w['transports'] as $tr): ?><span class="badge badge-red"><?= e($tr) ?></span><?php endforeach; ?></div>
    <div class="product-cta-row"><a class="btn btn-red" href="<?= e($w['official_url']) ?>" target="_blank" rel="noopener noreferrer">Official <?= e($w['name']) ?> site <?= icon('external') ?></a><a class="btn btn-outline" href="/wallet">All wallets</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose wide">
        <h2>Best for</h2><p><?= e($w['best_for']) ?></p>
        <h2>What you need</h2><ul><?php foreach ($w['requirements'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?></ul>
        <h2>Setup summary</h2><ol class="step-list"><?php foreach ($w['steps'] as $s): ?><li><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p></li><?php endforeach; ?></ol>
        <h2>Known limits</h2><p><?= e($w['limits']) ?></p>
        <h2>FAQ</h2><?= faq_accordion($w['faqs'], 'faq-wallet-' . $slug) ?>
      </div>
      <aside>
        <div class="card"><h3>At a glance</h3><dl class="download-card" style="padding:0;border:0"><dt>Platforms</dt><dd><?= e(implode(', ', $w['platforms'])) ?></dd><dt>Transports</dt><dd><?= e(implode(', ', $w['transports'])) ?></dd><dt>Multisig</dt><dd><?= $w['multisig'] ? 'Yes' : 'No' ?></dd><dt>Node</dt><dd><?= $w['node'] ? 'Yes' : 'No' ?></dd><dt>Tested</dt><dd><?= e($w['tested']) ?></dd></dl></div>
        <div class="card mt-3"><h3>Full guide</h3><p>Follow the step-by-step guide for a safe first transaction.</p><a class="text-link mt-3" href="<?= e($w['guide']) ?>">Open guide <?= icon('arrow') ?></a></div>
        <div class="card mt-3 card-soft"><h3>Never send secrets</h3><p><?= e($w['name']) ?> only needs a watch-only descriptor. If it asks for a seed, stop.</p></div>
      </aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => $w['name'] . ' + Dire Key — Setup guide | Dire Key',
        'description' => 'Use ' . $w['name'] . ' with Dire Key: platforms, transports, setup steps, limits and safety notes.',
        'body' => ob_get_clean(),
    ];
}
