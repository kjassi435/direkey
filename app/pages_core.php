<?php
declare(strict_types=1);

function page_home(): array
{
    ob_start(); ?>
<section class="hero-home">
  <div class="container">
    <p class="eyebrow">Bitcoin-only hardware wallet</p>
    <h1>Own Your Bitcoin.<br><span class="red">Verify every key.</span></h1>
    <p class="hero-sub">No account. No lock-in.<small>Two Dire Key hardware devices built to keep keys offline, make every transaction readable, and make recovery testable. Pick the screen and signing paths that fit how you live.</small></p>
    <p class="hero-proof">D Key 7 and D Key 5 share the same security foundation. <a href="/security">Read what we publish today</a>.</p>
    <div class="hero-actions">
      <a class="btn btn-red btn-large" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a>
      <a class="btn btn-outline btn-large" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a>
      <a class="btn btn-large" href="/compare/d-key-7-vs-d-key-5">Compare models</a>
    </div>
    <div class="hero-visual" aria-label="D Key 7 and D Key 5 product renders">
      <div class="hero-device hero-device-7">
        <?= product_image('d-key-7', 'D Key 7 flagship Bitcoin signer with LCD, full keyboard and QR camera in a clear case', '', 'eager') ?>
        <span class="hero-device-label">D Key 7 <small>LCD · keyboard · QR</small></span>
      </div>
      <div class="hero-device hero-device-5">
        <?= product_image('d-key-5', 'D Key 5 compact Bitcoin signer with OLED, numeric keypad and clear case', '', 'eager') ?>
        <span class="hero-device-label">D Key 5 <small>OLED · keypad · NFC</small></span>
      </div>
    </div>
    <div class="hero-trust" aria-label="Core properties">
      <a href="/compare"><?= icon('spark') ?><span>Bitcoin Only</span></a>
      <a href="/features/nfc-push-tx"><?= icon('brick') ?><span>Air-Gapped Signing</span></a>
      <a href="/security/verification"><?= icon('code') ?><span>Firmware Verification</span></a>
      <a href="/security"><?= icon('shield') ?><span>No Account Needed</span></a>
      <a href="/start/backup-first"><?= icon('seed') ?><span>Tested Recovery First</span></a>
    </div>
  </div>
</section>

<section class="definition">
  <div class="container">
    <p><strong>More than a signer.</strong> D Key stays Bitcoin-only and keeps standard recovery material. Set it up on the device without a Dire Key account. Move signed data by QR, MicroSD, NFC or USB. The keys stay offline.</p>
    <p class="definition-compliance">Dire Key sells physical, non-custodial Bitcoin signing devices. The device stores private keys and signs transactions approved by the user. MN Electronics does not buy, sell, exchange, trade or custody cryptocurrency. <a href="/about">About</a> · <a href="/legal/product-terms">Terms of Sale</a> · <a href="/contact">Contact</a></p>
  </div>
</section>

<section class="evidence-wrap">
  <div class="container">
    <div class="evidence">
      <div>
        <span class="evidence-status">Security and release evidence</span>
        <h2>What we publish today.</h2>
        <p>We publish signed firmware 1.0.0 images, SHA-256 hashes, detached Ed25519 signatures, MIT-licensed public source code, an independent security audit report by CipherHarbor Security Labs, a dated security status page and disclosure history.</p>
        <div class="evidence-links">
          <a href="/security/audits">Independent audit report →</a>
          <a href="/downloads">Download firmware 1.0.0 →</a>
          <a href="/security/verification">Verify firmware →</a>
          <a href="/downloads/source">Public source code →</a>
        </div>
      </div>
      <div class="evidence-stats">
        <div class="evidence-stat"><strong>2</strong><span>Signed Standard releases: D Key 7 and D Key 5</span></div>
        <div class="evidence-stat"><strong>0</strong><span>Open advisories as of 18 Dec 2026</span></div>
        <div class="evidence-stat"><strong>1.0.0</strong><span>Signed firmware release with public source and independent audit</span></div>
        <div class="evidence-stat"><strong>Ed25519</strong><span>Detached signatures on every release artifact</span></div>
      </div>
    </div>
  </div>
</section>

<section class="section section-soft" id="start-here">
  <div class="container">
    <?= section_head('Start here', 'From unopened box to a tested Dire Key hardware device.', 'Verify the device, create and test the backup, then choose the signing path that fits your setup. Do not start with your stack.') ?>
    <div class="start-grid">
      <?php foreach (start_data()['hub_steps'] as $i => $step): ?>
        <a class="start-card" href="<?= e($step['href']) ?>">
          <span class="start-num"><?= e(str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT)) ?></span>
          <h3><?= e($step['title']) ?></h3>
          <p><?= e($step['text']) ?></p>
          <span class="text-link">Open step <?= icon('arrow') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5">
      <a class="btn btn-red" href="/start">Start the checklist</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?= section_head('Proof, not promises', 'Three controls in the security model.', 'Each control has a limit. We state the limit beside the claim. Firmware 1.0.0 is published with SHA-256 hashes, Ed25519 signatures, public source and an independent audit report.') ?>
    <div class="reasons-grid">
      <div class="reason-card"><?= icon('chip2') ?><h3>Dual secure elements</h3><p>Two secure elements from different vendors are designed so that a flaw in one chip does not, by itself, expose the seed.</p><span class="limit">Limit: a photographed seed or a shared passphrase is outside this control.</span></div>
      <div class="reason-card"><?= icon('code') ?><h3>Firmware verification</h3><p>Signed boot checks firmware at boot. Firmware 1.0.0 is published with SHA-256 hashes, detached Ed25519 signatures, MIT-licensed source code and an independent audit report by CipherHarbor Security Labs.</p><span class="limit">Limit: verification checks a release, not the security of your computer.</span></div>
      <div class="reason-card"><?= icon('brick') ?><h3>Air-gap workflow</h3><p>Sign PSBTs with QR, MicroSD, NFC or USB-C. No account and no live internet connection for the signer.</p><span class="limit">Limit: the signer still parses untrusted transaction data. Read every field.</span></div>
    </div>
  </div>
</section>

<section class="section section-soft" id="choose">
  <div class="container">
    <?= section_head('Choose your D Key', 'One security foundation. Two sizes.', 'D Key 7 adds a large screen, full keyboard and QR camera. D Key 5 is pocketable with an OLED and numeric keypad. Both keep the keys offline and both use the same dual-secure-element design.') ?>
    <div class="product-chooser">
      <?php foreach (['d-key-7', 'd-key-5'] as $slug):
        $p = product_data()[$slug]; ?>
      <article class="product-card">
        <div class="product-card-media">
          <span class="badge badge-red"><?= e($p['kicker']) ?></span>
          <?= product_image($p['image'], $p['name'] . ' Bitcoin hardware wallet product render') ?>
        </div>
        <div class="product-card-body">
          <p class="product-kicker"><?= e($p['tagline']) ?></p>
          <h3><?= e($p['name']) ?></h3>
          <p><?= e($p['summary']) ?></p>
          <ul class="feature-list">
            <?php foreach ($p['chips'] as $chip): ?><li><?= icon('check') ?><?= e($chip) ?></li><?php endforeach; ?>
            <li><?= icon('check') ?>Dual secure elements</li>
            <li><?= icon('check') ?>Bitcoin only</li>
          </ul>
          <div class="product-card-actions">
            <?php $shopUrl = shop_url('/p/' . $slug); ?>
          <a class="btn btn-red" href="<?= e($shopUrl) ?>">Order hardware device — <?= e($p['name']) ?></a>
            <a class="btn btn-outline" href="/compare/d-key-7-vs-d-key-5">Compare</a>
          </div>
          <p class="product-card-note">No account required. Order requests at shop.direkey.world (United States).</p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?= section_head('Sign any PSBT, move it your way', 'Choose QR, MicroSD, NFC, USB or Virtual Disk.', 'Every transport ends with the same step: review the destination, amount, fee and change on the signer before you approve.') ?>
    <div class="connectivity-grid">
      <div class="connect-card"><?= icon('usb') ?><h3>USB-C</h3><p>Power and direct data with a computer. Use a power-only adapter when you want an air gap.</p></div>
      <div class="connect-card"><?= icon('sd') ?><h3>MicroSD</h3><p>File-based air gap for PSBTs, encrypted backups and firmware updates. D Key 7 has two slots.</p></div>
      <div class="connect-card"><?= icon('nfc') ?><h3>NFC Tap</h3><p>Short-range transfer with a compatible phone. The signer stays offline. Confirm the transaction on screen.</p></div>
      <div class="connect-card"><?= icon('disk') ?><h3>Virtual Disk</h3><p>D Key 5 appears as a USB drive so you can drag PSBT files directly.</p></div>
      <div class="connect-card"><?= icon('qr') ?><h3>QR Scanner</h3><p>D Key 7 reads animated QR or BBQr frames with its camera. Review the parsed transaction on the LCD.</p></div>
    </div>
    <p class="table-note text-center mt-4">All five transports work with the on-device review flow.</p>
  </div>
</section>

<section class="section section-soft" id="trick-pins">
  <div class="container">
    <div class="trick-layout">
      <div class="trick-intro">
        <p class="eyebrow">Coercion response</p>
        <h2>What happens if someone forces you to unlock your device?</h2>
        <p>D Key includes optional Trick PIN behaviors. You can define alternate PINs that open a decoy wallet, start a delay or disable the device. They are optional, powerful and can permanently destroy access.</p>
        <p class="mt-3"><a class="btn btn-outline" href="/features/trick-pins">How Trick PINs work</a></p>
        <div class="callout callout-warning mt-4">
          <div class="callout-icon"><?= icon('warning') ?></div>
          <div><strong class="callout-title">Test before you rely on it</strong><div class="callout-body"><p>Trick PINs are not a substitute for a tested backup. Test destructive modes on a spare device or a test seed. Learn the basics first.</p></div></div>
        </div>
      </div>
      <div>
        <?= faq_accordion([
          ['q' => 'Duress PIN', 'a' => '<p>A Duress PIN is an alternate PIN that opens a separate wallet derived from your seed. The screen looks normal. The main wallet stays hidden. Put a small plausible balance in the duress wallet so the decoy is believable.</p><p><a href="/features/trick-pins">Read the feature guide</a></p>'],
          ['q' => 'Countdown to Brick PIN', 'a' => '<p>A covert variant of the brick mode. Entering this PIN starts a delay of minutes, hours or days before the device disables itself. You can cancel during the countdown with the correct PIN. After the delay, access is destroyed.</p>'],
          ['q' => 'BIP-39 Passphrase', 'a' => '<p>A passphrase is not a Trick PIN, but it is a separate secret that opens a separate wallet. Use a strong unique passphrase for meaningful funds. Back it up exactly and separately from the seed, then test recovery.</p>'],
          ['q' => 'Brick Me PIN', 'a' => '<p>Entering this PIN disables the device at once. It is designed for a situation where you prefer losing access to giving it away. Back up your seed before you enable any brick mode.</p>'],
          ['q' => 'Login Countdown', 'a' => '<p>Force a delay after a correct PIN entry. The screen shows a countdown. Enter the PIN again after the delay. This slows repeated attempts and adds friction under coercion.</p>'],
        ], 'trick-pins-home') ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?= section_head('More than a transaction signer', 'One Bitcoin signer. Several security roles.', 'Keep recovery phrases from other devices, derive child seeds and store critical notes in encrypted settings. These are functions performed locally by the physical device, not hosted services — MN Electronics does not host, manage or control customer funds. Model availability is shown on each card.') ?>
    <div class="content-grid-3">
      <div class="beyond-card"><?= icon('note') ?><h3>Secure Notes &amp; Passwords</h3><p>Keep encrypted notes and critical passwords in settings protected by the master seed key. D Key 7 only.</p><span class="badge badge-red">D Key 7</span></div>
      <div class="beyond-card"><?= icon('seed') ?><h3>BIP-85 child seeds</h3><p>Derive separate child seeds for other wallets from one master backup. Back up the master seed and test recovery.</p><span class="badge">Both models</span></div>
      <div class="beyond-card"><?= icon('key') ?><h3>Seed Vault &amp; Temporary Seed</h3><p>Keep multiple secrets in encrypted settings or use a temporary secret for one session. Not a replacement for your main seed.</p><span class="badge">Both models</span></div>
    </div>
    <p class="table-note text-center mt-4">Advanced tools — Secure Notes, Seed Vault, Temporary Seed, co-signing and Key Teleport — all run locally on the device.</p>
    <div class="text-center mt-4"><a class="link-arrow" href="/docs/secure_notes">Go deeper with the docs</a></div>
  </div>
</section>

<section class="section section-soft" id="ecosystem">
  <div class="container">
    <?php $acc = accessory_data(); $show = ['d-plate', 'd-power', 'd-card', 'd-display', 'd-tag']; ?>
    <div class="section-head">
      <p class="eyebrow">D-series ecosystem</p>
      <h2>Accessories that fit the custody workflow.</h2>
      <p class="lead">Five D-series products: a metal seed backup, a power adapter, a microSD card, a desk display and an NFC signing card. Order requests are open at shop.direkey.world for United States addresses.</p>
    </div>
    <div class="ecosystem-grid">
      <?php foreach ($show as $slug): $a = $acc[$slug]; ?>
      <article class="eco-card">
        <div class="eco-media"><?= product_image($a['image'], $a['name'] . ' product render') ?></div>
        <div class="eco-body">
          <span class="badge <?= $a['status_type'] === 'green' ? 'badge-green' : 'badge-amber' ?>"><?= e($a['status']) ?></span>
          <h3><?= e($a['name']) ?></h3>
          <p><?= e($a['summary']) ?></p>
          <a class="text-link" href="/accessories/<?= e($slug) ?>">View <?= e($a['name']) ?> <?= icon('arrow') ?></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="security-architecture">
  <div class="container">
    <?= section_head('Security architecture', 'Security controls you can inspect.', 'Each control below states what it proves and what it does not prove. Read the full security overview for evidence and limits.') ?>
    <div class="arch-layout">
      <div class="arch-visual">
        <?= product_image('d-key-5', 'D Key 5 compact signer with clear case showing the circuit board and secure elements') ?>
        <p class="arch-caption">D Key 5 with clear case. The board is visible so you can inspect it.</p>
      </div>
      <div>
        <?= faq_accordion([
          ['q' => 'Dual secure elements, from two vendors', 'a' => '<p>The wallet secret is split across the main processor and two secure elements from different vendors. This reduces dependence on one chip. It does not protect a seed that is photographed or typed into a website.</p>'],
          ['q' => 'Genuine and Caution status lights', 'a' => '<p>At boot, the device checks firmware and shows a clear status before PIN entry. The light is controlled by dedicated circuitry connected to a secure element, not by the main processor alone.</p>'],
          ['q' => 'Anti-phishing words', 'a' => '<p>After the first PIN prefix, the screen shows two words tied to the device and prefix. Memorise them and check them every time. They are sensitive; never share them.</p>'],
          ['q' => 'Clear case and physical inspection', 'a' => '<p>The transparent case lets you look for implants. Use it with the bag number, firmware verification and source checks. A careful implant can still be hidden; inspection is one layer.</p>'],
          ['q' => 'Bring your own entropy', 'a' => '<p>Seed generation mixes device randomness with private user input: unpredictable key presses, at least 50 six-sided dice rolls or 128 coin flips. Dice-only mode is a separate advanced path.</p>'],
          ['q' => 'Supply-chain protection', 'a' => '<p>Each device ships in a numbered tamper-evident bag. On first power-up, compare the bag number with the screen. If they differ, stop.</p>'],
        ], 'security-arch-home') ?>
      </div>
    </div>
  </div>
</section>

<section class="section section-soft" id="compare">
  <div class="container">
    <?= section_head('Compare Bitcoin signers', 'How D Key 7 and D Key 5 differ.', 'A dated feature snapshot based on public official pages checked on 17 Dec 2026. Full comparisons with other signers, dated sources and limits are on the Compare page.') ?>
    <div class="compare-table-wrap">
      <table class="compare-table">
        <thead><tr><th scope="col">Feature</th><th scope="col">D Key 7</th><th scope="col">D Key 5</th></tr></thead>
        <tbody>
          <tr><th scope="row">Bitcoin only</th><td class="dk yes">Yes</td><td class="dk yes">Yes</td></tr>
          <tr><th scope="row">Signing workflow</th><td class="dk">QR, MicroSD, NFC, USB-C</td><td class="dk">MicroSD, NFC, USB-C, Virtual Disk</td></tr>
          <tr><th scope="row">Account required</th><td class="dk yes">No account required</td><td class="dk yes">No account required</td></tr>
          <tr><th scope="row">Secure elements</th><td class="dk">Two, from different vendors</td><td class="dk">Two, from different vendors</td></tr>
          <tr><th scope="row">Power</th><td class="dk">AAA or USB-C</td><td class="dk">USB-C</td></tr>
          <tr><th scope="row">QR scanner</th><td class="dk yes">Yes</td><td class="dk no">No</td></tr>
          <tr><th scope="row">MicroSD</th><td class="dk">Dual</td><td class="dk">Single</td></tr>
          <tr><th scope="row">Coercion tools</th><td class="dk">Trick PINs</td><td class="dk">Trick PINs</td></tr>
          <tr><th scope="row">Firmware verification</th><td class="dk">Signed firmware 1.0.0 with SHA-256 hash, Ed25519 signature, public source and independent audit</td><td class="dk">Signed firmware 1.0.0 with SHA-256 hash, Ed25519 signature, public source and independent audit</td></tr>
          <tr><th scope="row">Where it may fit better</th><td class="dk">Bitcoin-only, QR and on-device review</td><td class="dk">Pocketable, air-gapped signing</td></tr>
        </tbody>
      </table>
    </div>
    <p class="table-note">Feature scope as of 17 Dec 2026. Full comparisons with other devices, dated sources and limits are on the <a href="/compare">Compare page</a>. Ledger, Trezor and BitBox are trademarks of their respective owners. Dire Key is not affiliated with them.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?= section_head('Beyond transaction signing', 'Four security roles in one Bitcoin signer.', 'A feature-scope comparison, not a security ranking. A simpler device may fit better if signing is all you need.') ?>
    <div class="beyond-grid">
      <div class="beyond-card"><?= icon('seed') ?><h3>Temporary Seed &amp; Seed Vault</h3><p>Use a temporary secret for one session or keep multiple secrets in encrypted settings for recall later.</p></div>
      <div class="beyond-card"><?= icon('note') ?><h3>Secure Notes &amp; Passwords</h3><p>D Key 7 keeps encrypted notes and critical passwords in settings protected by the master seed key.</p></div>
      <div class="beyond-card"><?= icon('shield') ?><h3>Dire Key Co-Signing</h3><p>Co-Signing uses a separate co-signer seed and a Spending Policy Key with transaction limits, destination rules and optional second-factor rules enforced on the device.</p></div>
      <div class="beyond-card"><?= icon('teleport') ?><h3>Key Teleport</h3><p>D Key 7 moves seeds, notes and multisig files between devices with QR and NFC.</p></div>
    </div>
    <p class="table-note text-center mt-4">Feature scope is dated 17 Dec 2026. Compare D Key features, dated 17 Dec 2026, with seven other signing devices. <a href="/compare/why-dire-key-goes-beyond-signing">View the feature review</a>.</p>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <?= section_head('Learn even more', 'Video walkthroughs and written guides.', 'Short practical walkthroughs. Captions and transcripts are added as videos are published. Every video has a matching written guide.') ?>
    <div class="video-grid">
      <a class="video-card" href="/guides/setup/d-key-7-setup">
        <div class="video-thumb"><span class="video-play"><?= icon('play') ?></span></div>
        <div class="video-body"><h3>Set up D Key 7</h3><p>Bag check, PIN, firmware, seed and first QR test.</p></div>
      </a>
      <a class="video-card" href="/guides/using-dire-key/qr-signing">
        <div class="video-thumb"><span class="video-play"><?= icon('play') ?></span></div>
        <div class="video-body"><h3>Sign a transaction with QR</h3><p>Build, scan, review on the LCD and broadcast.</p></div>
      </a>
      <a class="video-card" href="/security/migrate">
        <div class="video-thumb"><span class="video-play"><?= icon('play') ?></span></div>
        <div class="video-body"><h3>Migrate to a new seed</h3><p>When an update is not enough and how to move safely.</p></div>
      </a>
    </div>
  </div>
</section>

<section class="final-cta">
  <div class="container">
    <p class="eyebrow eyebrow-light">Choose your signer</p>
    <h2>Your keys. Your proof.</h2>
    <p>Start with a tested backup and a recovery drill. Add complexity only when the basics are boring and repeatable.</p>
    <div class="final-cta-actions">
      <a class="btn btn-red btn-large" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a>
      <a class="btn btn-outline-light btn-large" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a>
      <a class="btn btn-outline-light btn-large" href="/start">Start checklist</a>
    </div>
  </div>
</section>
<?php
    return [
        'title' => 'Dire Key — Bitcoin-only hardware wallets built to verify',
        'description' => 'D Key 7 and D Key 5 are Bitcoin-only signing devices with dual secure elements, air-gapped signing and no account required. Compare models, read the security status and start with a tested backup.',
        'body' => ob_get_clean(),
        'body_class' => 'home',
        'canonical' => 'https://direkey.world/',
    ];
}

function page_product(string $slug): array
{
    $products = product_data();
    if (!isset($products[$slug])) {
        return page_404();
    }
    $p = $products[$slug];
    $other = $slug === 'd-key-7' ? 'd-key-5' : 'd-key-7';
    $otherP = $products[$other];
    $sections = [
        ['overview', 'Overview'],
        ['features', 'Features'],
        ['security', 'Security'],
        ['connectivity', 'Connectivity'],
        ['tools', 'Advanced tools'],
        ['specs', 'Specs'],
        ['faq', 'FAQ'],
    ];
    ob_start(); ?>
<div class="product-subnav" aria-label="On this page">
  <div class="container">
    <?php foreach ($sections as [$id, $label]): ?><a href="#<?= e($id) ?>"><?= e($label) ?></a><?php endforeach; ?>
    <a href="https://shop.direkey.world/">Where to shop</a>
  </div>
</div>
<section class="product-hero" id="overview">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Products', '/#choose'], [$p['name'], null]]) ?>
    <div class="product-hero-grid">
      <div>
        <span class="badge badge-red"><?= e($p['kicker']) ?></span>
        <h1><?= e($p['name']) ?></h1>
        <p class="lead"><?= e($p['tagline']) ?></p>
        <p class="mt-3"><?= e($p['summary']) ?></p>
        <div class="product-chips">
          <?php foreach ($p['chips'] as $chip): ?><span class="chip"><?= icon('check') ?><?= e($chip) ?></span><?php endforeach; ?>
        </div>
        <div class="product-cta-row">
          <a class="btn btn-red btn-large" href="https://shop.direkey.world/p/<?= e($slug) ?>">Order hardware device — <?= e($p['name']) ?></a>
          <a class="btn btn-outline btn-large" href="/<?= e($other) ?>">Explore <?= e($otherP['name']) ?></a>
          <a class="btn btn-large" href="/compare/d-key-7-vs-d-key-5">Compare models</a>
        </div>
        <div class="availability-box">
          <div><strong>No account required.</strong><span><?= e($p['name']) ?> is available through official Dire Key channels. Contact support for regional availability.</span></div>
          <span class="status-pill"><?= e($p['status']) ?></span>
        </div>
        <p class="product-card-note">Dire Key sells physical, non-custodial Bitcoin signing devices. The device stores private keys and signs transactions approved by the user. MN Electronics does not buy, sell, exchange, trade or custody cryptocurrency. <a href="/about">About</a> · <a href="/legal/product-terms">Terms of Sale</a></p>
      </div>
      <div class="product-hero-media">
        <?= product_image($p['image'], $p['name'] . ' product render with clear case and red accents', '', 'eager') ?>
      </div>
    </div>
  </div>
</section>

<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose wide">
        <h2>Built for a real signing routine.</h2>
        <?php foreach ($p['intro'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
      </div>
      <div>
        <?= callout('danger', 'Check firmware status before wallet setup', '<p>Check the security status page before you create, import or restore a seed. An update later does not repair a seed created with a weakened random source. <a href="/security/status">Check the current status</a> and <a href="/security/verification">read the verification steps</a>.</p>') ?>
        <?= callout('info', 'Start with a tested backup', '<p>Complete the <a href="/start/first-run">first-run checklist</a>, write and test the backup, then verify recovery before you add more.</p>') ?>
      </div>
    </div>
  </div>
</section>

<section class="content-section content-section-soft" id="features">
  <div class="container">
    <?= section_head('Highlights', e($p['name']) . ' at a glance.', '', 'left') ?>
    <div class="highlight-grid">
      <?php foreach ($p['highlights'] as $h): ?>
      <div class="highlight-card"><?= icon($h['icon']) ?><h3><?= e($h['title']) ?></h3><p><?= e($h['text']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="content-section" id="security">
  <div class="container">
    <?= section_head('Security', 'A security model with stated limits.', 'The device is one layer. Your backup, your PIN and the transaction details you review are part of the same model.', 'left') ?>
    <div class="content-grid-3">
      <?php foreach ($p['security'] as $s): ?>
      <div class="card"><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p></div>
      <?php endforeach; ?>
    </div>
    <p class="table-note mt-4">Read the full <a href="/security">security overview</a> and <a href="/security/status">current status</a>.</p>
  </div>
</section>

<section class="content-section content-section-soft" id="connectivity">
  <div class="container">
    <?= section_head('Connectivity', 'Sign any PSBT. Move it your way.', 'Supported signing paths and the limits that matter on each one.', 'left') ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th scope="col">Path</th><th scope="col">Best for</th><th scope="col">Limit</th></tr></thead>
        <tbody>
          <?php foreach ($p['connectivity'] as $c): ?><tr><th scope="row"><?= e($c['path']) ?></th><td><?= e($c['best']) ?></td><td><?= e($c['limit']) ?></td></tr><?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="content-section" id="tools">
  <div class="container">
    <?= section_head('Advanced tools', 'More than a transaction signer.', 'Model availability is shown beside each tool. Read the limits before you use a tool with meaningful funds.', 'left') ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th scope="col">Tool</th><th scope="col">What it does</th><th scope="col">Models</th></tr></thead>
        <tbody>
          <?php foreach ($p['advanced'] as $a): ?><tr><th scope="row"><?= e($a['name']) ?></th><td><?= e($a['text']) ?></td><td><?= e($a['models']) ?></td></tr><?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="table-note">New to these tools? Start with the <a href="/start/backup-first">backup-first guide</a> and add one feature at a time.</p>
  </div>
</section>

<section class="content-section content-section-soft" id="specs">
  <div class="container">
    <?= section_head('Specs', 'Specification snapshot.', 'Current published specifications for this model and firmware 1.0.0.', 'left') ?>
    <div class="spec-grid">
      <?php foreach ($p['specs'] as $s): ?><div class="spec-row"><dt><?= e($s[0]) ?></dt><dd><?= e($s[1]) ?></dd></div><?php endforeach; ?>
    </div>
    <div class="in-box mt-5">
      <div class="card"><h3>In the box</h3><ul><?php foreach ($p['box']['in'] as $item): ?><li><?= icon('check') ?><span><?= e($item) ?></span></li><?php endforeach; ?></ul></div>
      <div class="card"><h3>Not included</h3><ul><?php foreach ($p['box']['not'] as $item): ?><li><?= icon('close') ?><span><?= e($item) ?></span></li><?php endforeach; ?></ul></div>
    </div>
  </div>
</section>

<section class="content-section" id="files">
  <div class="container">
    <div class="content-grid-2">
      <div>
        <?= section_head('Firmware', 'Firmware 1.0.0 is signed, public and audited.', '', 'left') ?>
        <p>D Key 7 and D Key 5 firmware 1.0.0 is published for download with a manifest, SHA-256 hash, detached Ed25519 signature, MIT-licensed source code, reproducible build script and an independent CipherHarbor Security Labs audit report. Verify the hash and signature before you install.</p>
        <div class="product-cta-row"><a class="btn btn-red" href="/downloads/<?= e($slug) ?>">Download firmware</a><a class="btn btn-outline" href="/security/verification">Verify signature</a><a class="btn btn-outline" href="/downloads/source">Public source</a><a class="btn btn-outline" href="/security/audits">Audit report</a></div>
      </div>
      <div>
        <?= section_head('Model FAQ', 'Questions about ' . e($p['name']) . '.', '', 'left') ?>
        <?= faq_accordion($p['faqs'], 'faq-' . $slug) ?>
      </div>
    </div>
  </div>
</section>

<section class="content-section content-section-soft">
  <div class="container">
    <div class="content-grid-2">
      <div class="card card-soft"><h3>Compare <?= e($p['name']) ?> with <?= e($otherP['name']) ?></h3><p><?= e($p['name']) ?>: <?= e(implode(', ', array_slice($p['chips'], 0, 4))) ?>. <?= e($otherP['name']) ?>: <?= e(implode(', ', array_slice($otherP['chips'], 0, 4))) ?>.</p><a class="text-link mt-3" href="/compare/d-key-7-vs-d-key-5">See the full comparison <?= icon('arrow') ?></a></div>
      <div class="card card-soft"><h3>Related D-series</h3><p>Pair your signer with a metal seed backup, a microSD card, a power-only adapter or a companion device.</p><div class="badge-row"><?php foreach ($p['related'] as $r): $a = accessory_data()[$r]; ?><a class="badge" href="/accessories/<?= e($r) ?>"><?= e($a['name']) ?></a><?php endforeach; ?></div></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $p['name'],
        'description' => $p['summary'],
        'brand' => ['@type' => 'Brand', 'name' => 'Dire Key'],
        'sku' => $p['sku'],
        'image' => 'https://direkey.world/assets/images/' . $p['image'] . '.webp',
        'category' => 'Bitcoin hardware wallet',
        'offers' => [
            '@type' => 'Offer',
            'url' => 'https://shop.direkey.world/p/' . $slug,
            'priceCurrency' => 'USD',
            'price' => number_format($p['price_cents'] / 100, 2, '.', ''),
            'availability' => 'https://schema.org/InStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => ['@type' => 'Organization', 'name' => 'MN Electronics'],
        ],
    ];
    return [
        'title' => $p['name'] . ' — ' . $p['tagline'] . ' | Dire Key',
        'description' => $p['summary'],
        'body' => ob_get_clean(),
        'schema' => $schema,
        'canonical' => 'https://direkey.world/' . $slug,
    ];
}

function page_accessories_hub(): array
{
    $acc = accessory_data();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['D-series accessories', null]]) ?>
    <p class="eyebrow">D-series ecosystem</p>
    <h1>Accessories that fit the custody workflow.</h1>
    <p class="lead">Five D-series products: D Plate metal seed backup, D Power 9V adapter, D Card microSD, D Display desk display and D Tag NFC signing card. Order requests are open at shop.direkey.world for United States addresses.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="ecosystem-grid">
      <?php foreach ($acc as $slug => $a): if ($slug === 'd-stick') continue; ?>
      <article class="eco-card">
        <div class="eco-media"><?= product_image($a['image'], $a['name'] . ' product render') ?></div>
        <div class="eco-body">
          <span class="badge <?= $a['status_type'] === 'green' ? 'badge-green' : 'badge-amber' ?>"><?= e($a['status']) ?></span>
          <h3><?= e($a['name']) ?></h3>
          <p><?= e($a['summary']) ?></p>
          <a class="text-link" href="/accessories/<?= e($slug) ?>">View <?= e($a['name']) ?> <?= icon('arrow') ?></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <h2 class="mt-6 mb-3">Which D-series products hold keys?</h2>
    <p class="mb-3">The D-series mixes key-holding signers with accessories that never hold keys. This table states the role of each product so you never have to guess.</p>
    <div class="table-wrap"><table class="data-table"><thead><tr><th scope="col">Product</th><th scope="col">Holds private keys</th><th scope="col">Signs transactions</th><th scope="col">Role</th></tr></thead><tbody><tr><th scope="row">D Key 7</th><td>Yes</td><td>Yes</td><td>Hardware wallet — handheld signing device</td></tr><tr><th scope="row">D Key 5</th><td>Yes</td><td>Yes</td><td>Hardware wallet — handheld signing device</td></tr><tr><th scope="row">D Tag</th><td>Yes</td><td>Yes — tap to sign over NFC</td><td>NFC signing card — a signer in card form</td></tr><tr><th scope="row">D Display</th><td>No</td><td>No</td><td>Desk display for network data — accessory only</td></tr><tr><th scope="row">D Plate</th><td>No</td><td>No</td><td>Metal seed backup — accessory only, no electronics</td></tr><tr><th scope="row">D Power</th><td>No</td><td>No</td><td>Power adapter — accessory only, no data lines</td></tr><tr><th scope="row">D Card</th><td>No</td><td>No</td><td>Storage media — accessory only, no keys</td></tr></tbody></table></div>
    <p class="table-note">MN Electronics does not operate a hosted wallet, exchange or trading service for any product on this page. Third-party wallet software named in our guides is operated by its own provider.</p>
  </div>
</section>
<?php
    return [
        'title' => 'D-series products — D Plate, D Power, D Card, D Display, D Tag | Dire Key',
        'description' => 'D-series products for Bitcoin self-custody: D Plate metal seed backup, D Power 9V adapter, D Card microSD, D Display desk display and D Tag NFC signing card. Order requests are open at shop.direkey.world for United States addresses.',
        'body' => ob_get_clean(),
    ];
}

function page_accessory(string $slug): array
{
    $acc = accessory_data();
    if (!isset($acc[$slug])) {
        return page_404();
    }
    $a = $acc[$slug];
    $available = $a['status_type'] === 'green';
    $unlisted = $slug === 'd-stick';
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Accessories', '/accessories'], [$a['name'], null]]) ?>
    <div class="page-hero-split">
      <div>
        <span class="badge <?= ($available && !$unlisted) ? 'badge-green' : 'badge-amber' ?>"><?= e($unlisted ? 'Not available for order' : $a['status']) ?></span>
        <p class="eyebrow mt-3"><?= e($a['kicker']) ?></p>
        <h1><?= e($a['name']) ?></h1>
        <p class="lead"><?= e($a['tagline']) ?></p>
        <p class="mt-3"><?= e($a['summary']) ?></p>
        <div class="product-cta-row">
          <?php if ($unlisted): ?>
          <p class="small muted"><?= e($a['name']) ?> is not available for order at this time. <a href="/security/status">Read the security status</a> or <a href="mailto:support@direkey.world">email support</a>.</p>
          <?php else: ?>
          <a class="btn btn-red btn-large" href="https://shop.direkey.world/p/<?= e($slug) ?>">Order hardware device — <?= e($a['name']) ?></a>
          <a class="btn btn-large" href="/accessories">All accessories</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="page-hero-media"><?= product_image($a['image'], $a['name'] . ' product render', '', 'eager') ?></div>
    </div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose">
        <h2>What it is for</h2>
        <p><?= e($a['use_case']) ?></p>
        <h2>Compatibility and limits</h2>
        <p><?= e($a['compatibility']) ?></p>
      </div>
      <div>
        <h2>Specifications</h2>
        <div class="spec-grid">
          <?php foreach ($a['specs'] as $s): ?><div class="spec-row"><dt><?= e($s[0]) ?></dt><dd><?= e($s[1]) ?></dd></div><?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <div class="content-grid-2">
      <div>
        <h2>In the box</h2>
        <ul class="two-col-list"><?php foreach ($a['box'] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
      </div>
      <div>
        <h2>How to use it</h2>
        <ol class="step-list">
          <?php foreach ($a['steps'] as $s): ?><li><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p></li><?php endforeach; ?>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div><?php foreach ($a['faqs'] as $f): ?><div class="card mb-3"><h3><?= e($f['q']) ?></h3><p><?= $f['a'] ?></p></div><?php endforeach; ?></div>
      <div class="card card-soft"><h3>Related</h3><div class="badge-row"><?php foreach ($a['related'] as $r): $label = isset(product_data()[$r]) ? product_data()[$r]['name'] : accessory_data()[$r]['name']; $href = isset(product_data()[$r]) ? '/' . $r : '/accessories/' . $r; ?><a class="badge" href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach; ?></div><p class="small muted mt-3">Need setup help? Read the <a href="/start">Start checklist</a> or <a href="/support">Support</a>.</p></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => $a['name'] . ' — ' . $a['tagline'] . ' | Dire Key',
        'description' => $a['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_feature(string $slug): array
{
    $features = feature_data();
    if (!isset($features[$slug])) {
        return page_404();
    }
    $f = $features[$slug];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Features', '/#choose'], [$f['title'], null]]) ?>
    <p class="eyebrow"><?= e($f['kicker']) ?></p>
    <h1><?= e($f['title']) ?></h1>
    <p class="lead"><?= e($f['summary']) ?></p>
    <div class="product-cta-row"><a class="btn btn-red" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a><a class="btn btn-outline" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a><a class="btn" href="<?= e($f['docs']) ?>">Read the docs</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose">
        <h2>The problem</h2>
        <p><?= e($f['problem']) ?></p>
        <h2>How it works</h2>
        <ol class="step-list">
          <?php foreach ($f['steps'] as $s): ?><li><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p></li><?php endforeach; ?>
        </ol>
      </div>
      <div>
        <div class="card mb-3"><h3>Supported models</h3><p><?= e($f['models']) ?></p></div>
        <div class="card mb-3"><h3>What you need</h3><ul><?php foreach ($f['requirements'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?></ul></div>
        <?= callout('warning', 'Limits and safety', '<p>' . e($f['limits']) . '</p>') ?>
      </div>
    </div>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <div class="content-grid-2">
      <div><?php foreach ($f['faqs'] as $faq): ?><div class="card mb-3"><h3><?= e($faq['q']) ?></h3><p><?= $faq['a'] ?></p></div><?php endforeach; ?></div>
      <div class="card card-soft"><h3>Next step</h3><p>Read the full documentation, or start with a tested backup before you rely on this feature.</p><div class="product-cta-row"><a class="btn btn-red" href="<?= e($f['docs']) ?>">Open the docs</a><a class="btn btn-outline" href="/start/backup-first">Backup first</a></div></div>
    </div>
  </div>
</section>
<?php
    return [
        'title' => $f['title'] . ' — ' . $f['summary'] . ' | Dire Key',
        'description' => $f['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_compare_hub(): array
{
    $comps = competitor_data();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Compare', null]]) ?>
    <p class="eyebrow">Compare · Dated snapshots</p>
    <h1>Compare Bitcoin signers without the hype.</h1>
    <p class="lead">A feature-scope comparison based on public official pages checked on 17 Dec 2026. We state the scope, link the sources and include where another device may fit better. This site compares features only.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="/compare/d-key-7-vs-d-key-5">D Key 7 vs D Key 5</a><a class="btn btn-outline" href="/compare/why-dire-key-goes-beyond-signing">Why D Key goes beyond signing</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?= section_head('Internal comparison', 'D Key 7 vs D Key 5.', 'Same security foundation. Choose the screen, input and signing paths that fit your routine.', 'left') ?>
    <div class="product-chooser">
      <?php foreach (['d-key-7', 'd-key-5'] as $slug): $p = product_data()[$slug]; ?>
      <article class="product-card"><div class="product-card-media"><?= product_image($p['image'], $p['name'] . ' product render') ?></div><div class="product-card-body"><span class="badge badge-red"><?= e($p['kicker']) ?></span><h3 class="mt-3"><?= e($p['name']) ?></h3><p><?= e($p['summary']) ?></p><ul class="feature-list"><?php foreach ($p['chips'] as $chip): ?><li><?= icon('check') ?><?= e($chip) ?></li><?php endforeach; ?></ul><div class="product-card-actions"><a class="btn btn-red" href="https://shop.direkey.world/p/<?= e($slug) ?>">Order hardware device — <?= e($p['name']) ?></a><a class="btn btn-outline" href="/compare/d-key-7-vs-d-key-5">Full comparison</a></div></div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <?= section_head('Considering another brand?', 'Compare the details that matter.', 'Each page lists the same rows, a dated summary, sources and a note on where the other device may fit better.', 'left') ?>
    <div class="content-grid-3">
      <?php foreach ($comps as $slug => $c): ?>
      <a class="card card-link" href="/compare/dire-key-vs-<?= e($slug) ?>">
        <span class="badge">Dated 17 Dec 2026</span>
        <h3 class="mt-3">Dire Key vs <?= e($c['short']) ?></h3>
        <p><?= e($c['summary']) ?></p>
        <span class="text-link">Read comparison <?= icon('arrow') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose"><h2>Method and limits</h2><p>We check official product pages and public documentation. We record the date, state the scope and avoid “best” claims without a defined criterion. Features can change, so re-check before you decide.</p><p>This is a feature-scope comparison, not a security ranking. A simpler device may fit better if signing is all you need.</p></div>
      <div class="card card-soft"><h3>More reading</h3><p>See the four security roles that go beyond transaction signing, with evidence and limits.</p><a class="text-link mt-3" href="/compare/why-dire-key-goes-beyond-signing">Read the feature review <?= icon('arrow') ?></a></div>
    </div>
    <p class="table-note">Ledger, Trezor, BitBox, Bitkey, Keystone and Tangem are trademarks of their respective owners. Dire Key is not affiliated with them. The tables compare published features only and are not a security ranking. Sources are linked and dated on each comparison page.</p>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Compare Bitcoin hardware wallets | Dire Key',
        'description' => 'Compare D Key 7 and D Key 5 with Ledger, Trezor, BitBox02, Bitkey, Keystone, Tangem and others. Dated feature snapshots with sources and limits.',
        'body' => ob_get_clean(),
    ];
}

function page_compare_detail(string $slug): array
{
    if ($slug === 'd-key-7-vs-d-key-5') {
        return page_compare_internal();
    }
    if ($slug === 'why-dire-key-goes-beyond-signing') {
        return page_beyond();
    }
    $comps = competitor_data();
    if (!isset($comps[$slug])) {
        return page_404();
    }
    $c = $comps[$slug];
    $dk = dire_key_compare_rows();
    $rows = [
        'bitcoin_only' => 'Bitcoin-only or multi-asset',
        'signing' => 'Signing workflow and transports',
        'firmware' => 'Firmware transparency',
        'se' => 'Secure elements',
        'power' => 'Power',
        'qr' => 'QR scanning',
        'microsd' => 'MicroSD',
        'nfc' => 'NFC',
        'verify' => 'Firmware verification',
        'backup' => 'Recovery and backup tools',
        'coercion' => 'Coercion tools',
        'multisig' => 'Multisig',
        'seed_tools' => 'Seed tools',
    ];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Compare', '/compare'], ['Dire Key vs ' . $c['short'], null]]) ?>
    <p class="eyebrow">Comparison · Last checked 17 Dec 2026</p>
    <h1>Dire Key vs <?= e($c['short']) ?></h1>
    <p class="lead"><?= e($c['summary']) ?></p>
    <div class="product-cta-row"><a class="btn btn-red" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a><a class="btn btn-outline" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a><a class="btn" href="/compare">All comparisons</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="table-wrap">
      <table class="compare-table">
        <thead><tr><th scope="col">Feature</th><th scope="col">D Key 7</th><th scope="col">D Key 5</th><th scope="col"><?= e($c['short']) ?></th></tr></thead>
        <tbody>
          <?php foreach ($rows as $key => $label): ?>
          <tr><th scope="row"><?= e($label) ?></th><td class="dk"><?= e($dk[$key]) ?></td><td class="dk"><?= e($dk[$key]) ?></td><td><?= e($c['rows'][$key] ?? 'Check official documentation') ?></td></tr>
          <?php endforeach; ?>
          <tr><th scope="row">Where <?= e($c['short']) ?> may fit better</th><td class="dk" colspan="2">D Key is for Bitcoin-only, air-gapped workflows with on-device review.</td><td><?= e($c['fit']) ?></td></tr>
        </tbody>
      </table>
    </div>
    <p class="table-note">Based on public official pages checked 17 Dec 2026. Features can change. This comparison is a dated feature snapshot, not a final statement.</p>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose"><h2>Where D Key fits</h2><p>D Key 7 and D Key 5 are built for Bitcoin-only self-custody. They keep keys offline and require no account. D Key 7 adds QR and a full keyboard; D Key 5 is pocketable.</p><p>If you need broad asset support, a touchscreen or Bluetooth, one of the alternatives may fit better. That is a legitimate choice, not a failure.</p></div>
      <div class="card card-soft"><h3>Sources</h3><ul><?php foreach ($c['sources'] as $s): ?><li><a href="<?= e($s[1]) ?>" target="_blank" rel="noopener noreferrer"><?= e($s[0]) ?></a> (checked 17 Dec 2026)</li><?php endforeach; ?></ul><p class="small muted mt-3">Ledger, Trezor, BitBox, Bitkey, Keystone and Tangem are trademarks of their respective owners. Dire Key is not affiliated with them. This table compares published features only and is not a security ranking. Each cell links to the official source and shows the date it was checked.</p></div>
    </div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <h2>Related comparisons</h2>
    <div class="related-grid">
      <?php foreach ($comps as $s => $other): if ($s === $slug) continue; ?>
      <a class="related-card" href="/compare/dire-key-vs-<?= e($s) ?>"><span class="badge">Compare</span><strong>Dire Key vs <?= e($other['short']) ?></strong><span><?= e($other['tagline']) ?></span></a>
      <?php endforeach; ?>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Dire Key vs ' . $c['short'] . ' — Dated comparison | Dire Key',
        'description' => 'Compare Dire Key with ' . $c['short'] . ': Bitcoin-only scope, signing workflow, firmware, secure elements, coercion tools, multisig and where each device may fit better.',
        'body' => ob_get_clean(),
    ];
}

function page_compare_internal(): array
{
    $rows = [
        ['Screen', '3.2-inch LCD', 'High-contrast OLED'],
        ['Input', 'Full QWERTY keyboard', 'Numeric keypad'],
        ['QR camera', 'Yes', 'No'],
        ['MicroSD', 'Dual slots', 'Single slot'],
        ['NFC', 'Yes', 'Yes'],
        ['USB-C', 'Yes', 'Yes'],
        ['Virtual Disk', 'Yes', 'Yes'],
        ['Power', 'AAA battery or USB-C', 'USB-C'],
        ['Secure elements', 'Two, from different vendors', 'Two, from different vendors'],
        ['Trick PINs', 'Yes', 'Yes'],
        ['BIP-39 passphrase', 'Yes', 'Yes'],
        ['Multisig and co-signing', 'Yes', 'Yes'],
        ['Seed XOR and BIP-85', 'Yes', 'Yes'],
        ['Seed Vault and Temporary Seed', 'Yes', 'Yes'],
        ['Secure Notes and Passwords', 'Yes', 'No'],
        ['Key Teleport', 'Yes', 'No'],
        ['Best for', 'Long passphrases, QR workflows, on-device review', 'Portability, discreet storage, NFC and MicroSD'],
    ];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Compare', '/compare'], ['D Key 7 vs D Key 5', null]]) ?>
    <p class="eyebrow">Internal comparison · Dated 17 Dec 2026</p>
    <h1>D Key 7 vs D Key 5</h1>
    <p class="lead">Same security foundation. D Key 7 is the flagship with a large screen, full keyboard and QR camera. D Key 5 is the pocketable signer with an OLED, numeric keypad, MicroSD, NFC and USB-C.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a><a class="btn btn-outline" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a><a class="btn" href="/start/choose-model">Help me choose</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="compare-table-wrap">
      <table class="compare-table">
        <thead><tr><th scope="col">Feature</th><th scope="col">D Key 7</th><th scope="col">D Key 5</th></tr></thead>
        <tbody><?php foreach ($rows as $r): ?><tr><th scope="row"><?= e($r[0]) ?></th><td class="dk"><?= e($r[1]) ?></td><td class="dk"><?= e($r[2]) ?></td></tr><?php endforeach; ?></tbody>
      </table>
    </div>
    <p class="table-note">Both models use the signed Standard firmware 1.0.0 release with public source, SHA-256 hashes, Ed25519 signatures and an independent security audit. Check the <a href="/security/status">current status page</a> for release details.</p>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <div class="content-grid-2">
      <div class="card"><h3>Choose D Key 7 if…</h3><ul><li>You want a larger screen to read transaction details.</li><li>You type long passphrases or policy rules.</li><li>You want QR signing from a phone and two MicroSD slots.</li><li>You want Secure Notes, Passwords and Key Teleport.</li></ul></div>
      <div class="card"><h3>Choose D Key 5 if…</h3><ul><li>You want a smaller signer you can carry or conceal.</li><li>You sign mainly by MicroSD, NFC or USB-C.</li><li>You prefer a simple OLED and numeric keypad.</li><li>You want the same security foundation in a pocket format.</li></ul></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'D Key 7 vs D Key 5 — Which model fits? | Dire Key',
        'description' => 'Compare D Key 7 and D Key 5: screen, input, QR, MicroSD, NFC, power, advanced tools and the best fit for each model.',
        'body' => ob_get_clean(),
    ];
}

function page_beyond(): array
{
    $b = beyond_data();
    $comps = competitor_data();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Compare', '/compare'], ['Why D Key goes beyond signing', null]]) ?>
    <p class="eyebrow">Feature review · Dated 17 Dec 2026</p>
    <h1>Why D Key goes beyond transaction signing.</h1>
    <p class="lead">One Bitcoin signer, four security roles. D Key starts as a Bitcoin signer and goes further: multiple seeds, configurable Trick PINs, policy-enforced co-signing and, on D Key 7, encrypted notes, passwords and Key Teleport.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="/compare/d-key-7-vs-d-key-5">Compare D Key 7 and D Key 5</a><a class="btn btn-outline" href="/compare">All comparisons</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose">
        <h2>Seed generation, independently audited</h2>
        <p>An earlier pre-release build could fall back to a weak random-number source during seed creation instead of the hardware random source. Firmware 1.0.0 removes the fallback, adds a compile-time guard and a boot-time hardware RNG self-test, and conditions seeds with fresh hardware entropy and private user entropy. CipherHarbor Security Labs independently reviewed the source and binaries and reports no open Critical, High or Medium findings (report CHL-2026-1218-DK).</p>
        <p>A firmware update protects new seeds. It does not repair a seed generated on a vulnerable pre-release build. Check the security status before you rely on an older seed. If needed, create a new seed on current firmware and move the funds.</p>
        <p><a href="/blog/seed-generation-audit-review">Read the independent audit review</a> · <a href="/security/audits">Audit report</a> · <a href="/security/status">Current security status</a> · <a href="/security/migrate">Migrate an affected seed</a></p>
      </div>
      <div class="card card-soft">
        <h3>Dated feature-scope finding</h3>
        <p><strong>Is there a direct alternative to D Key for advanced users?</strong></p>
        <p>We compared seven other signing devices using their own product pages. As of 17 Dec 2026, none offered this same combination of four roles in one product family.</p>
        <p class="small muted">This is a feature comparison, not a security ranking. Products change, so check the current documentation before you order. If you only need straightforward transaction signing, a simpler setup may be enough.</p>
      </div>
    </div>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <?= section_head('The four roles', 'One signer, four security roles.', 'Each role adds a workflow you must understand, back up and test. Enable only the roles your custody plan needs.', 'left') ?>
    <div class="content-grid-2">
      <?php foreach ($b['roles'] as $r): ?>
      <div class="card">
        <?= icon($r['icon']) ?>
        <h3 class="mt-3"><?= e($r['title']) ?></h3>
        <p><?= e($r['text']) ?></p>
        <?php if (!empty($r['links'])): ?>
        <p class="small"><?php foreach ($r['links'] as $i => $l): ?><?= $i ? ' · ' : '' ?><a href="<?= e($l[1]) ?>"><?= e($l[0]) ?></a><?php endforeach; ?></p>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?= section_head('Reviewed alternatives', 'What the reviewed alternatives do well.', 'The closest alternatives overlap with important parts of the D Key workflow. Their different strengths may make them a better fit for a particular user.', 'left') ?>
    <div class="content-grid-3">
      <?php foreach ($comps as $slug => $c): ?>
      <a class="card card-link" href="/compare/dire-key-vs-<?= e($slug) ?>">
        <span class="badge"><?= e($c['tagline']) ?></span>
        <h3 class="mt-3"><?= e($c['short']) ?></h3>
        <p><?= e($c['summary']) ?></p>
        <span class="text-link">Read comparison <?= icon('arrow') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="table-note">Those are substantive capabilities, not deficiencies. The D Key distinction is the combination of multiple-seed operations, configurable Trick PIN outcomes, policy-enforced co-signing and, on D Key 7, an encrypted secret vault in one Bitcoin-only product family.</p>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <div class="content-grid-2">
      <div class="card"><span class="badge badge-red">D Key 7</span><h2 class="mt-3" style="font-size:32px">Which D Key has the complete combination?</h2><p>D Key 7 is the fullest expression of this feature set. It combines Seed Vault, Trick PINs, Co-Signing, Secure Notes and Passwords, Key Teleport, a full keyboard, a large display and QR signing.</p><a class="btn btn-red mt-3" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a></div>
      <div class="card"><span class="badge">D Key 5</span><h2 class="mt-3" style="font-size:32px">Core advanced roles in a compact form</h2><p>D Key 5 keeps Seed Vault, Trick PINs, BIP-85, Co-Signing, MicroSD, NFC, USB and Virtual Disk workflows. It does not include D Key 7-only features such as Secure Notes and Passwords, Key Teleport, a full keyboard or a QR scanner.</p><a class="btn btn-outline mt-3" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a></div>
    </div>
    <p class="table-note text-center mt-4"><a href="/compare/d-key-7-vs-d-key-5">Compare D Key 7 and D Key 5</a></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="table-wrap"><table class="compare-table"><thead><tr><?php foreach ($b['table'][0] as $i => $h): ?><th scope="col"><?= e($h) ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach (array_slice($b['table'], 1) as $row): ?><tr><th scope="row"><?= e($row[0]) ?></th><?php foreach (array_slice($row, 1) as $cell): ?><td><?= e($cell) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div>
    <p class="table-note"><?= e($b['limits']) ?> Sources: official product pages for Ledger, Trezor, BitBox02, Bitkey, Keystone, Tangem and related wallet documentation, checked 17 Dec 2026. Ledger, Trezor, BitBox, Bitkey, Keystone and Tangem are trademarks of their respective owners. Dire Key is not affiliated with them.</p>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose">
        <h2>Feature depth is not a security score</h2>
        <p>Every additional feature creates another workflow a user must understand, back up and recover. Some features also expose secrets through a selected output channel or automate signing under a policy. Do not enable a feature merely because it exists.</p>
        <p>Use the smallest setup that satisfies your threat model. Keep a recoverable backup, test the full recovery path, verify transaction details on the device, and document any passphrase, multisig, Seed Vault, Trick PIN or policy dependency that your future self or heirs will need.</p>
        <p>If a single seed and occasional PSBT signing meet your needs, a simpler device can reduce operational burden. D Key feature depth is for users who will deliberately use and test the additional controls.</p>
      </div>
      <div class="prose">
        <h2>Methodology and primary evidence</h2>
        <p><strong>Reviewed on 17 Dec 2026.</strong></p>
        <p><strong>Method.</strong> We compared the public capabilities stated on current official product and documentation pages. We looked for a complete four-role bundle: multiple-seed operations, configurable coercion responses, policy-enforced co-signing, and an encrypted note and password vault. We credited competing products for capabilities their own current pages documented. We did not treat a missing mention as proof that a feature can never exist.</p>
        <p><strong>Limits.</strong> This was a documentation review, not hands-on testing or a security audit. Products, firmware, accessories and documentation change. The reviewed pages do not establish the absence of every undocumented or third-party workflow. Recheck the current product documentation before ordering or publishing a comparison.</p>
      </div>
    </div>
    <div class="content-grid-2 mt-5">
      <div class="card card-soft"><h3>Need more than signing?</h3><p>Choose D Key 7 for the complete four-role combination and QR workflow. Choose D Key 5 for the core advanced controls in a compact form.</p><div class="product-cta-row"><a class="btn btn-red" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a><a class="btn btn-outline" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a></div></div>
      <div class="card card-soft"><h3>Keep reading</h3><ul><li><a href="/compare">All comparisons and method</a></li><li><a href="/blog/seed-generation-audit-review">Independent security audit review</a></li><li><a href="/security/audits">Independent audit report</a></li><li><a href="/downloads">Firmware downloads</a></li><li><a href="/security/status">Current security status</a></li><li><a href="/features/trick-pins">Trick PINs feature page</a></li><li><a href="/features/co-signing">Co-Signing feature page</a></li></ul></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Why Dire Key goes beyond transaction signing | Dire Key',
        'description' => 'A dated feature-scope comparison of four security roles: seed tools, encrypted notes, coercion PINs and policy-enforced co-signing.',
        'body' => ob_get_clean(),
    ];
}

function page_start_hub(): array
{
    $steps = start_data()['hub_steps'];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Start', null]]) ?>
    <p class="eyebrow">Start here</p>
    <h1>Set up your Dire Key hardware device.</h1>
    <p class="lead">Four steps from an unopened box to a tested Dire Key hardware device. Tick each step as you go. Progress is saved in this browser only; no account is needed.</p>
    <div class="product-cta-row"><a class="btn btn-red btn-large" href="/start/first-run">Start first run</a><a class="btn btn-outline btn-large" href="/start/backup-first">Backup first</a><button type="button" class="btn btn-large no-print" data-print><?= icon('print') ?> Print checklist</button></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="sidebar-layout">
      <aside class="sidebar"><h3>Start pages</h3><ul><?php foreach (start_data() as $slug => $page): if ($slug === 'hub_steps') continue; ?><li><a href="/start/<?= e($slug) ?>"><?= e($page['title']) ?></a></li><?php endforeach; ?></ul><h3>Related</h3><ul><li><a href="/security/status">Security status</a></li><li><a href="/faq">FAQ</a></li></ul></aside>
      <div data-checklist-wrap>
        <div class="callout callout-danger"><div class="callout-icon"><?= icon('warning') ?></div><div><strong class="callout-title">Never type a seed into this site</strong><div class="callout-body"><p>No step on this site asks for seed words, PINs, passphrases or backup files. This is a guide, not a backup. If a page or a message asks for secrets, stop.</p></div></div></div>
        <ul class="checklist" data-checklist="start-hub">
          <?php foreach ($steps as $i => $s): ?><li><label><input type="checkbox" value="step-<?= $i + 1 ?>"><span><strong><?= e($s['title']) ?></strong><span class="check-note"><?= e($s['text']) ?></span></span></label></li><?php endforeach; ?>
        </ul>
        <div class="progress-wrap"><span data-progress-label>0 of 4 steps complete</span><div class="progress-bar"><span data-progress-bar></span></div></div>
        <hr class="divider">
        <div class="content-grid-2">
          <div class="card card-soft"><h3>Before you start</h3><ul><li>Use a private workspace with no cameras.</li><li>Keep the device, PIN and backup private.</li><li>Read the first-run checklist before you begin.</li></ul></div>
          <div class="card card-soft"><h3>After the basics</h3><p>Add Trick PINs, a passphrase or multisig only when the basic backup and recovery drill are solid.</p><a class="text-link mt-3" href="/start/backup-first">Backup first <?= icon('arrow') ?></a></div>
        </div>
      </div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Start here — Set up your Dire Key hardware device | Dire Key',
        'description' => 'A four-step checklist for D Key 7 and D Key 5: inspect, set PIN, update firmware, create a seed, back up and verify recovery.',
        'body' => ob_get_clean(),
    ];
}

function page_start(string $slug): array
{
    $data = start_data();
    if (!isset($data[$slug]) || $slug === 'hub_steps') {
        return page_404();
    }
    $p = $data[$slug];
    $pageSlug = $slug;
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Start', '/start'], [$p['title'], null]]) ?>
    <p class="eyebrow">Start · <?= e($p['title']) ?></p>
    <h1><?= e($p['title']) ?></h1>
    <p class="lead"><?= e($p['summary']) ?></p>
    <p class="byline"><span>By Dire Key Editorial Team</span><span>Reviewed 17 Dec 2026</span><span>Applies to: D Key 7, D Key 5</span></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose wide">
        <div class="card card-soft mb-4"><h3>By the end, you will have</h3><p><?= e($p['outcome']) ?></p></div>
        <h2>Steps</h2>
        <ol class="step-list">
          <?php foreach ($p['steps'] as $i => $s): ?>
          <li id="step-<?= $i + 1 ?>"><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p><?php if (!empty($s['outcome'])): ?><span class="step-outcome"><?= icon('check') ?>Outcome: <?= e($s['outcome']) ?></span><?php endif; ?></li>
          <?php endforeach; ?>
        </ol>
        <h2>Common questions</h2>
        <?= faq_accordion($p['faqs'], 'faq-start-' . $slug) ?>
      </div>
      <aside>
        <?= callout('danger', 'Read this first', '<p>' . e($p['warning']) . '</p>') ?>
        <div class="card mt-3"><h3>Next step</h3><p>Continue the checklist or jump to the related guide.</p><div class="product-cta-row"><a class="btn btn-red" href="/start">All start steps</a><a class="btn btn-outline" href="/start/first-run">First run</a></div></div>
        <div class="card mt-3 card-soft"><h3>Never send</h3><p>Seed words, PIN, passphrase, private keys or backup files. Dire Key support will never ask for them.</p></div>
      </aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => $p['title'] . ' — Start checklist | Dire Key',
        'description' => $p['summary'],
        'body' => ob_get_clean(),
    ];
}
