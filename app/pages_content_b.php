<?php
declare(strict_types=1);

function flatten_text(mixed $value): string
{
    if (is_array($value)) {
        $parts = [];
        foreach ($value as $v) {
            $parts[] = flatten_text($v);
        }
        return implode(' ', $parts);
    }
    if (is_string($value)) {
        return trim(preg_replace('/\s+/', ' ', strip_tags($value)));
    }
    return '';
}

function search_records(): array
{
    static $records = null;
    if ($records !== null) {
        return $records;
    }
    $records = [];
    $add = function (string $type, string $title, string $url, string $summary, string $content = '') use (&$records): void {
        $records[] = compact('type', 'title', 'url', 'summary', 'content');
    };
    $add('Page', 'Home', '/', 'Bitcoin-only hardware devices built to verify. D Key 7 and D Key 5.', 'own your bitcoin verify every key dual secure elements air gapped signing no account required start here');
    $add('Page', 'Start here', '/start', 'Four steps from an unopened box to a tested Dire Key hardware device.', 'first run choose model backup first firmware update recovery');
    $add('Page', 'Compare', '/compare', 'Dated feature comparisons for Bitcoin signers.', 'compare d key 7 d key 5 ledger trezor bitbox bitkey keystone tangem');
    $add('Page', 'Accessories', '/accessories', 'D-series accessories for Bitcoin self-custody.', 'd plate d power d card d display d tag');
    $add('Page', 'Security overview', '/security', 'Controls, evidence and limits for Dire Key signers.', 'security dual secure elements signed boot anti phishing words user entropy air gap limits');
    $add('Page', 'Current security status', '/security/status', 'Current and minimum safe firmware releases.', 'status release 1.0.0 advisory migration firmware signed hash signature');
    $add('Page', 'Downloads', '/downloads', 'Signed firmware 1.0.0 images, manifests, SHA-256 hashes, signatures and source.', 'downloads firmware 1.0.0 sha256 sha-256 signature ed25519 manifest source audit');
    $add('Page', 'Public firmware source', '/downloads/source', 'MIT-licensed D Key 7 and D Key 5 firmware source, reproducible builds and test vectors.', 'source code github mit reproducible build firmware 1.0.0');
    $add('Page', 'Independent security audit', '/security/audit-report', 'CipherHarbor Security Labs audit report CHL-2026-1218-DK for firmware 1.0.0.', 'independent audit cipherharbor security review report findings');
    $add('Page', 'Docs', '/docs', 'The complete Dire Key product manual.', 'documentation manual quickstart pin seed backups signing passphrase multisig seedxor bip85 hsm');
    $add('Page', 'Learn', '/learn', 'Hardware wallet, seed and transaction security articles.', 'learn hardware wallet self custody seed phrases transaction security');
    $add('Page', 'Guides', '/guides', 'Step-by-step setup, signing and recovery guides.', 'guides setup signing multisig qr nfc microsd recovery');
    $add('Page', 'Support', '/support', 'Help for D Key 7 and D Key 5.', 'support troubleshooting backups signing firmware device');
    $add('Page', 'FAQ', '/faq', 'Short answers with deeper links.', 'faq questions answers pin seed signing security device');
    $add('Page', 'About', '/about', 'Who Dire Key is and what we make.', 'about company principles bitcoin only');
    $add('Page', 'Contact', '/contact', 'Support, security, privacy and press routes.', 'contact support security privacy press');
    $add('Page', 'Official links', '/official-links', 'Official domains, emails and anti-phishing guidance.', 'official links domains emails phishing');
    $add('Page', 'Availability', '/availability', 'Official channels and regional availability.', 'availability official channels regions');
    $add('Page', 'Accessibility', '/accessibility', 'Accessibility commitment and feedback.', 'accessibility wcag keyboard screen reader');
    $add('Page', 'Editorial policy', '/editorial-policy', 'How Dire Key writes, reviews and corrects content.', 'editorial policy review sources corrections');
    $add('Page', 'Legal and policies', '/legal', 'All Dire Key policies and disclosures.', 'legal privacy terms product cookie delivery returns warranty disclosure');
    $add('Page', 'Blog', '/blog', 'Release notes, security notes and guides.', 'blog release notes security guides');
    $add('Page', 'Careers', '/careers', 'Open roles at Dire Key.', 'careers jobs production manager designer embedded engineer apply');
    $add('Page', 'Media kit', '/media-kit', 'Brand logos, product renders and usage notes.', 'media kit logos press assets product images');
    $add('Page', 'Open research', '/opresearch', 'Open research for the public good.', 'opresearch open research projects verification');
    foreach (careers_data()['open'] as $slug => $r) {
        $add('Page', $r['title'] . ' (Careers)', '/careers/' . $slug, $r['summary'], flatten_text($r['sections']));
    }
    foreach (product_data() as $slug => $p) {
        $add('Product', $p['name'], '/' . $slug, $p['summary'], flatten_text([$p['intro'], $p['highlights'], $p['security'], $p['specs'], $p['faqs']]));
    }
    foreach (accessory_data() as $slug => $a) {
        if ($slug === 'd-stick') {
            continue;
        }
        $add('Accessory', $a['name'], '/accessories/' . $slug, $a['summary'], flatten_text([$a['use_case'], $a['compatibility'], $a['specs'], $a['faqs']]));
    }
    foreach (feature_data() as $slug => $f) {
        $add('Feature', $f['title'], '/features/' . $slug, $f['summary'], flatten_text([$f['problem'], $f['steps'], $f['requirements'], $f['limits'], $f['faqs']]));
    }
    foreach (start_data() as $slug => $s) {
        if ($slug === 'hub_steps') {
            continue;
        }
        $add('Start', $s['title'], '/start/' . $slug, $s['summary'], flatten_text([$s['warning'], $s['steps'], $s['faqs']]));
    }
    $sec = security_pages();
    foreach ($sec as $slug => $s) {
        if ($slug === 'overview') {
            continue;
        }
        $add('Security', $s['title'], '/security/' . $slug, $s['summary'], flatten_text($s['sections']));
    }
    foreach (competitor_data() as $slug => $c) {
        $add('Compare', 'Dire Key vs ' . $c['short'], '/compare/dire-key-vs-' . $slug, $c['summary'], flatten_text([$c['rows'], $c['fit']]));
    }
    $add('Compare', 'D Key 7 vs D Key 5', '/compare/d-key-7-vs-d-key-5', 'Compare the two Dire Key models.', 'screen keyboard qr microsd nfc usb power secure elements notes key teleport');
    $add('Compare', 'Why Dire Key goes beyond transaction signing', '/compare/why-dire-key-goes-beyond-signing', 'Four security roles in one Bitcoin signer.', 'seed tools secure notes coercion pin co-signing');
    foreach (docs_all() as $slug => $d) {
        $add('Docs', $d['title'], '/docs/' . $slug, $d['summary'], flatten_text([$d['points'], $d['steps'], $d['warning']]));
    }
    foreach (learn_all() as $slug => $a) {
        $add('Learn', $a['title'], '/learn/' . $a['category'] . '/' . $slug, $a['summary'], flatten_text([$a['takeaways'], $a['body'], $a['mistakes']]));
    }
    foreach (guides_data() as $slug => $g) {
        $add('Guide', $g['title'], '/guides/' . $slug, $g['summary'], flatten_text([$g['outcome'], $g['prereqs'], $g['steps'], $g['trouble']]));
    }
    foreach (support_details() as $slug => $d) {
        $add('Support', $d['title'], '/support/' . $slug, $d['summary'], flatten_text([$d['symptoms'], $d['steps'], $d['if_fails'], $d['send'], $d['faqs']]));
    }
    foreach (support_categories() as $slug => $c) {
        $add('Support', $c['title'], '/support/' . $slug, $c['summary'], flatten_text([$c['faqs']]));
    }
    foreach (faq_data() as $cat => $c) {
        foreach ($c['items'] as $i => $item) {
            $add('FAQ', $item['q'], '/faq#faq-' . $cat . '-' . ($i + 1), trim(strip_tags($item['a'])), $c['title']);
        }
    }
    foreach (legal_policies() as $slug => $p) {
        $add('Legal', $p['title'], '/legal/' . $slug, $p['summary'], flatten_text($p['sections']));
    }
    foreach (blog_posts() as $slug => $b) {
        $add('Blog', $b['title'], '/blog/' . $slug, $b['summary'], flatten_text($b['body']));
    }
    return $records;
}

function search_query(string $q, string $type = ''): array
{
    $q = trim(mb_strtolower($q));
    if (mb_strlen($q) < 2) {
        return [];
    }
    $tokens = preg_split('/\s+/', preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $q)) ?: [];
    $tokens = array_values(array_filter($tokens, fn($t) => $t !== ''));
    $results = [];
    foreach (search_records() as $r) {
        if ($type !== '' && strcasecmp($r['type'], $type) !== 0) {
            continue;
        }
        $title = mb_strtolower($r['title']);
        $summary = mb_strtolower($r['summary']);
        $content = mb_strtolower($r['content']);
        $score = 0;
        if ($title === $q) {
            $score += 40;
        }
        if (str_contains($title, $q)) {
            $score += 18;
        }
        if (str_contains($summary, $q)) {
            $score += 8;
        }
        if (str_contains($content, $q)) {
            $score += 4;
        }
        foreach ($tokens as $t) {
            if (str_contains($title, $t)) {
                $score += 6;
            }
            if (str_contains($summary, $t)) {
                $score += 3;
            }
            if (str_contains($content, $t)) {
                $score += 1;
            }
        }
        if ($score > 0) {
            $r['score'] = $score;
            $results[] = $r;
        }
    }
    usort($results, fn($a, $b) => $b['score'] <=> $a['score'] ?: strcmp($a['title'], $b['title']));
    return array_slice($results, 0, 40);
}

function page_search(): array
{
    $q = trim((string)($_GET['q'] ?? ''));
    $type = trim((string)($_GET['type'] ?? ''));
    $results = search_query($q, $type);
    $types = ['', 'Product', 'Docs', 'Learn', 'Guide', 'Support', 'FAQ', 'Compare', 'Security', 'Legal'];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Search', null]]) ?>
    <p class="eyebrow">Search</p>
    <h1>Search Dire Key.</h1>
    <p class="lead">Search products, docs, Learn articles, guides, support, FAQ and policies.</p>
    <form class="search-page-form" action="/search" method="get" role="search">
      <label class="sr-only" for="searchPageInput">Search query</label>
      <input id="searchPageInput" name="q" type="search" value="<?= e($q) ?>" placeholder="Try “passphrase”, “Sparrow”, “firmware” or “multisig”" maxlength="100">
      <label class="sr-only" for="searchPageType">Content type</label>
      <select id="searchPageType" name="type" style="height:52px;border:2px solid var(--ink);border-radius:8px;padding:0 12px;background:#fff"><?php foreach ($types as $t): ?><option value="<?= e($t) ?>" <?= $t === $type ? 'selected' : '' ?>><?= $t === '' ? 'All types' : e($t) ?></option><?php endforeach; ?></select>
      <button class="btn btn-red btn-large" type="submit">Search</button>
    </form>
  </div>
</section>
<section class="content-section" data-search-page>
  <div class="container">
    <div id="searchPageResults" data-search-page-results>
    <?php if ($q === ''): ?>
      <div class="card card-soft"><h2>Popular searches</h2><div class="badge-row"><a class="badge" href="/search?q=passphrase">passphrase</a><a class="badge" href="/search?q=multisig">multisig</a><a class="badge" href="/search?q=Sparrow">Sparrow</a><a class="badge" href="/search?q=firmware">firmware</a><a class="badge" href="/search?q=seed%20backup">seed backup</a><a class="badge" href="/search?q=anti-phishing">anti-phishing</a></div></div>
    <?php elseif (!$results): ?>
      <div class="empty-state"><h2>No results for “<?= e($q) ?>”</h2><p>Try a shorter word, check the spelling or search all types. You can also browse the <a href="/docs">Docs</a>, <a href="/learn">Learn</a> or <a href="/support">Support</a>.</p><a class="btn btn-outline" href="/search">Clear search</a></div>
    <?php else: ?>
      <p class="muted"><?= count($results) ?> result<?= count($results) === 1 ? '' : 's' ?> for “<?= e($q) ?>”<?= $type !== '' ? ' in ' . e($type) : '' ?>.</p>
      <?php foreach ($results as $r): ?>
      <article class="search-page-result"><span class="badge badge-red"><?= e($r['type']) ?></span><h2><a href="<?= e($r['url']) ?>"><?= e($r['title']) ?></a></h2><p><?= e($r['summary']) ?></p></article>
      <?php endforeach; ?>
    <?php endif; ?>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => ($q !== '' ? 'Search: ' . $q . ' | ' : 'Search | ') . 'Dire Key',
        'description' => 'Search Dire Key products, docs, Learn articles, guides, support, FAQ and policies.',
        'body' => ob_get_clean(),
    ];
}

function page_company(string $key): array
{
    $content = company_content();
    if (!isset($content[$key])) {
        return page_404();
    }
    $c = $content[$key];
    if ($key === 'contact') {
        return page_contact();
    }
    if ($key === 'availability') {
        return page_availability();
    }
    if ($key === 'newsletter') {
        return page_newsletter();
    }
    if ($key === 'resources') {
        return page_resources();
    }
    if ($key === 'official-links') {
        return page_official_links();
    }
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], [$c['title'], null]]) ?>
    <p class="eyebrow">Company · <?= e($c['title']) ?></p>
    <h1><?= e($c['title']) ?></h1>
    <p class="lead"><?= e($c['summary']) ?></p>
    <p class="byline"><span>By Dire Key Editorial Team</span><span>Reviewed 17 Dec 2026</span></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="security-layout">
      <div class="prose wide"><?= render_section_blocks($c['sections'] ?? []) ?></div>
      <aside><div class="card"><h3>Related</h3><ul><li><a href="/official-links">Official links</a></li><li><a href="/editorial-policy">Editorial policy</a></li><li><a href="/accessibility">Accessibility</a></li><li><a href="/legal">Legal and policies</a></li><li><a href="/contact">Contact</a></li></ul></div><div class="card mt-3 card-soft"><h3>Never send secrets</h3><p>No Dire Key team member will ask for seed words, PIN, passphrase or backup files.</p></div></aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => $c['title'] . ' | Dire Key',
        'description' => $c['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_contact(): array
{
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Contact', null]]) ?>
    <p class="eyebrow">Contact</p>
    <h1>Talk to the right team.</h1>
    <p class="lead">Support for orders, setup, compatibility and troubleshooting. Security for vulnerability reports. Privacy for data requests. We aim to give a first human response within 1 business day.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?= callout('danger', 'Never send secrets', '<p>Dire Key support will never ask for seed words, PIN, passphrase, private keys, backup files, descriptors, xpubs or funded PSBTs. Do not put them in any email.</p>') ?>
    <div class="contact-grid">
      <div class="contact-form-wrap">
        <h2>Email support</h2>
        <p>Email <a href="mailto:support@direkey.world">support@direkey.world</a> for orders, setup, compatibility, accessibility, privacy, security reports and press. Include the product, the steps and the exact error text. Never send seed words, PIN, passphrase, private keys or backup files.</p>
        <p class="small muted">First human response target: within 1 business day (Monday–Friday, US Pacific time), except privacy rights requests, which we answer within 30 days as required by law. Order requests from the shop are also answered within 1 business day.</p>
        <p class="small muted">You can also use the contact form. It sends your message to the Dire Key support team. Email gives you a written record of the conversation. Read the <a href="/legal/privacy-policy">Privacy Policy</a> to learn how we handle your message.</p>
        <h2 class="mt-4">Send a message</h2>
        <form id="contactForm" class="contact-form" novalidate>
          <div class="field">
            <label for="contactName">Name</label>
            <input id="contactName" name="name" type="text" maxlength="100" required autocomplete="name">
          </div>
          <div class="field">
            <label for="contactEmail">Email</label>
            <input id="contactEmail" name="email" type="email" maxlength="254" required autocomplete="email">
          </div>
          <div class="field">
            <label for="contactTopic">Topic</label>
            <select id="contactTopic" name="topic">
              <option value="support">Support</option>
              <option value="orders">Orders, shipping and returns</option>
              <option value="privacy">Privacy request</option>
              <option value="security">Security report</option>
              <option value="press">Press</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div class="field">
            <label for="contactMessage">Message</label>
            <textarea id="contactMessage" name="message" rows="6" maxlength="4000" required></textarea>
          </div>
          <label class="sr-only" for="contactWebsite">Leave this field empty</label>
          <input id="contactWebsite" name="website" type="text" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
          <p class="small muted">We use what you send only to answer your message. Read the <a href="/legal/privacy-policy">Privacy Policy</a>. Do not send seed words, PINs, passphrases, private keys or backup files.</p>
          <button type="submit" class="btn btn-red">Send message</button>
          <p id="contactStatus" class="small" role="status" aria-live="polite" hidden></p>
        </form>
      </div>
      <aside>
        <div class="contact-card mb-3"><h3>Support</h3><p>Orders, setup, compatibility, troubleshooting and accessibility.</p><p><a href="mailto:support@direkey.world">support@direkey.world</a></p><p class="small muted">First human response target: within 1 business day.</p></div>
        <div class="contact-card mb-3"><h3>Security</h3><p>Vulnerability reports and coordinated disclosure. Do not send secrets by email unless you accept the risk.</p><p><a href="mailto:support@direkey.world?subject=Security%20report">support@direkey.world</a></p><p class="small muted"><a href="/security/report">Read the report page</a> before you send details.</p></div>
        <div class="contact-card mb-3"><h3>Privacy</h3><p>Access, correction, deletion or cookie questions.</p><p><a href="mailto:support@direkey.world?subject=Privacy%20request">support@direkey.world</a></p><p class="small muted">We answer privacy rights requests within 30 days.</p></div>
        <div class="contact-card mb-3"><h3>Press</h3><p>Media questions and brand assets.</p><p><a href="mailto:support@direkey.world?subject=Press%20question">support@direkey.world</a></p></div>
        <div class="contact-card"><h3>Legal entity</h3><p><strong>MN Electronics</strong><br>3826 Smith Ave<br>Everett, WA 98201<br>United States</p><p>Phone: <a href="tel:+14252589193">+1 425 258 9193</a></p><p class="small muted">Dire Key is a brand of MN Electronics. Dire Key hardware wallets are non-custodial. They store your private keys on the device and sign transactions you approve. MN Electronics does not hold, custody, exchange or transmit your funds, and does not operate any service that controls them.</p></div>
      </aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Contact — Support, security, privacy and press | Dire Key',
        'description' => 'Contact Dire Key for support, security reports, privacy requests and press. Never send seed words, PIN, passphrase or backup files.',
        'body' => ob_get_clean(),
    ];
}

function page_official_links(): array
{
    $c = company_content()['official-links'];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Official links', null]]) ?>
    <p class="eyebrow">Company · Official links</p>
    <h1>Official links.</h1>
    <p class="lead"><?= e($c['summary']) ?></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div>
        <h2>Official domains</h2>
        <div class="card mb-3"><?php foreach ($c['domains'] as $d): ?><p class="mono"><strong><?= e($d) ?></strong></p><?php endforeach; ?></div>
        <h2>Official email addresses</h2>
        <div class="card"><?php foreach ($c['emails'] as $e): ?><p><a href="mailto:<?= e($e[0]) ?>"><strong><?= e($e[0]) ?></strong></a><br><span class="small muted"><?= e($e[1]) ?></span></p><?php endforeach; ?></div>
      </div>
      <div>
        <h2>Anti-phishing rules</h2>
        <ul><?php foreach ($c['notes'] as $n): ?><li><?= e($n) ?></li><?php endforeach; ?></ul>
        <?= callout('danger', 'If a link is not here, verify first', '<p>Do not trust a domain, social account or email that is not listed on this page. Report impersonation to <a href="mailto:support@direkey.world">support@direkey.world</a>.</p>') ?>
        <div class="card card-soft mt-3"><h3>Social media</h3><p>We list a social account only when we have verified it is genuinely operated by MN Electronics for Dire Key. An unlisted account claiming to be Dire Key is not official.</p></div>
      </div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Official links — Domains and email | Dire Key',
        'description' => 'Official Dire Key domains and email addresses. Verify before you trust a link. Support never asks for seed words or PIN.',
        'body' => ob_get_clean(),
    ];
}

function page_availability(): array
{
    $products = product_data();
    $acc = accessory_data();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Availability', null]]) ?>
    <p class="eyebrow">Availability</p>
    <h1>Find Dire Key through official channels.</h1>
    <p class="lead">Dire Key devices and accessories are available through the official Dire Key shop. Use the shop link for each product to open the storefront and place an order request. Orders are submitted as requests — no payment is taken on this site. We currently accept order requests and ship only within the United States. Contact support about a channel or region that is not listed. Never send card numbers, bank details or wallet secrets to support.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="https://shop.direkey.world/">Open the Dire Key shop</a><a class="btn btn-outline" href="/official-links">Official links</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="availability-grid">
      <?php foreach ($products as $slug => $p): ?>
      <div class="availability-card"><img src="<?= e(asset('assets/images/' . $p['image'] . '.webp')) ?>" alt="<?= e($p['name']) ?> product render" loading="lazy"><div><span class="badge badge-green">Available</span><h3><?= e($p['name']) ?></h3><p><?= e($p['summary']) ?></p><a class="text-link" href="https://shop.direkey.world/p/<?= e($slug) ?>">Order hardware device — <?= e($p['name']) ?> <?= icon('arrow') ?></a></div></div>
      <?php endforeach; ?>
    </div>
    <h2 class="mt-6 mb-3">D-series accessories</h2>
    <div class="content-grid-3">
      <?php foreach (['d-plate', 'd-power', 'd-card', 'd-display', 'd-tag'] as $slug): $a = $acc[$slug]; ?>
      <div class="card"><span class="badge <?= $a['status_type'] === 'green' ? 'badge-green' : 'badge-amber' ?>"><?= e($a['status']) ?></span><h3 class="mt-3"><?= e($a['name']) ?></h3><p><?= e($a['summary']) ?></p><a class="text-link mt-3" href="<?= e($a['shop_url']) ?>">Order <?= e($a['name']) ?> <?= icon('arrow') ?></a></div>
      <?php endforeach; ?>
    </div>
    <div class="content-grid-2 mt-5">
      <div class="card card-soft"><h3>What we need from you</h3><p>Your United States shipping address and the product you are looking for. Do not send card or bank details, identity documents or wallet secrets.</p></div>
      <div class="card card-soft"><h3>Before you use a device</h3><p>Inspect the tamper-evident bag, match the bag number with the screen and check Genuine before PIN entry.</p><a class="text-link mt-3" href="/start/first-run">First-run checklist <?= icon('arrow') ?></a></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Availability — Official Dire Key channels',
        'description' => 'Order requests are open for United States addresses for D Key 7, D Key 5 and D-series accessories through the official Dire Key shop.',
        'body' => ob_get_clean(),
    ];
}

function page_newsletter(): array
{
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Newsletter', null]]) ?>
    <p class="eyebrow">Newsletter</p>
    <h1>Release notes. Security status. New guides.</h1>
    <p class="lead">No marketing noise. No wallet data. Unsubscribe at any time. We use double opt-in where required and link the Privacy Policy in every email.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div>
        <h2>Subscribe by email</h2>
        <p>Newsletter signup is by email only. Email <a href="mailto:support@direkey.world?subject=Newsletter">support@direkey.world</a> with the subject “Newsletter”. We will add a confirmed opt-in list before sending any newsletter.</p>
      </div>
              <div class="card card-soft"><h3>What you will get</h3><ul><li>Security status changes and release notes.</li><li>New docs, guides and Learn articles.</li><li>Product availability notes.</li></ul><p class="small muted">We never ask for seed words, PIN, passphrase or wallet files by email.</p></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Newsletter — Release notes and security updates | Dire Key',
        'description' => 'Subscribe for Dire Key release notes, security status updates and new guides. No wallet data. Unsubscribe at any time.',
        'body' => ob_get_clean(),
    ];
}

function page_resources(): array
{
    $cards = [
        ['Security', '/security', 'Controls, evidence and limits.', 'shield'],
        ['Docs', '/docs', 'The complete product manual.', 'book'],
        ['Learn Bitcoin', '/learn', 'Original education articles.', 'spark'],
        ['Guides', '/guides', 'Step-by-step setup and signing.', 'check'],
        ['Support', '/support', 'Fix common problems safely.', 'support'],
        ['FAQ', '/faq', 'Short answers with deeper links.', 'info'],
        ['Official links', '/official-links', 'Domains and email addresses.', 'globe'],
        ['Accessibility', '/accessibility', 'Accessibility statement and feedback.', 'eye'],
        ['Editorial policy', '/editorial-policy', 'Review, correction and disclosure rules.', 'note'],
        ['Careers', '/careers', 'Open roles and how to apply.', 'support'],
        ['Media kit', '/media-kit', 'Logos, product renders and usage notes.', 'download'],
        ['Open research', '/opresearch', 'Open projects for the public good.', 'globe'],
        ['Legal and policies', '/legal', 'All policies and disclosures.', 'shield'],
    ];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Resources', null]]) ?>
    <p class="eyebrow">Resources</p>
    <h1>Find the right page.</h1>
    <p class="lead">Security, docs, support, accessibility and company information in one place.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-3">
      <?php foreach ($cards as $c): ?><a class="card card-link" href="<?= e($c[1]) ?>"><?= icon($c[3]) ?><h3><?= e($c[0]) ?></h3><p><?= e($c[2]) ?></p><span class="text-link">Open <?= icon('arrow') ?></span></a><?php endforeach; ?>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Resources — Security, docs and support | Dire Key',
        'description' => 'Find Dire Key security pages, docs, Learn, guides, support, official links and legal policies.',
        'body' => ob_get_clean(),
    ];
}

function page_blog_hub(): array
{
    $posts = blog_posts();
    uasort($posts, fn($a, $b) => strcmp($b['date'], $a['date']));
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Blog', null]]) ?>
    <p class="eyebrow">Blog · Release notes and security notes</p>
    <h1>Notes from the build.</h1>
    <p class="lead">Release notes, security notes and practical guides. Every post has an author, a date and a correction policy.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="article-list">
      <?php foreach ($posts as $slug => $p): ?>
      <a class="article-row" href="/blog/<?= e($slug) ?>"><div><span class="badge badge-red"><?= e($p['category']) ?> · <?= e($p['date']) ?></span><h3 class="mt-2"><?= e($p['title']) ?></h3><p><?= e($p['summary']) ?></p></div><?= icon('arrow') ?></a>
      <?php endforeach; ?>
    </div>
    <div class="card card-soft mt-5"><h3>Stay updated</h3><p>Firmware status, advisories and dated release notes are published on the security status page.</p><a class="text-link mt-3" href="/security/status">Read the security status <?= icon('arrow') ?></a></div>
  </div>
</section>
<?php
    return [
        'title' => 'Blog — Release notes and security notes | Dire Key',
        'description' => 'Dire Key release notes, security notes and practical guides from the editorial and security teams.',
        'body' => ob_get_clean(),
    ];
}

function page_blog_post(string $slug): array
{
    $posts = blog_posts();
    if (!isset($posts[$slug])) {
        return page_404();
    }
    $p = $posts[$slug];
    ob_start(); ?>
<section class="article-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Blog', '/blog'], [$p['title'], null]]) ?>
    <p class="eyebrow"><?= e($p['category']) ?> · <?= e($p['date']) ?></p>
    <h1><?= e($p['title']) ?></h1>
    <p class="lead"><?= e($p['summary']) ?></p>
    <p class="byline"><span>By <?= e($p['author']) ?></span><span>Published <?= e($p['date']) ?></span><span>Reviewed 17 Dec 2026</span></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="article-layout">
      <article class="article-body">
        <?php if (!empty($p['sections'])): ?>
          <?= render_section_blocks($p['sections']) ?>
        <?php else: ?>
          <?php foreach ($p['body'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
        <?php endif; ?>
        <div class="callout callout-info"><div class="callout-icon"><?= icon('info') ?></div><div><strong class="callout-title">Corrections</strong><div class="callout-body"><p>Send corrections to <a href="mailto:support@direkey.world">support@direkey.world</a> with the URL and exact text. Material corrections are noted here.</p></div></div></div>
        <h2>Related</h2>
        <div class="related-grid"><?php foreach ($p['related'] as $r): ?><a class="related-card" href="<?= e($r) ?>"><span class="badge">Related</span><strong><?= e(ucwords(str_replace(['/', '-'], ' ', trim($r, '/')))) ?></strong><span>Open related page</span></a><?php endforeach; ?></div>
        <?= page_feedback() ?>
      </article>
      <aside class="toc"><h3>More</h3><ul><li><a href="/blog">All posts</a></li><li><a href="/editorial-policy">Editorial policy</a></li><li><a href="/contact">Contact</a></li></ul></aside>
    </div>
  </div>
</section>
<?php
    return [
        'title' => $p['title'] . ' | Dire Key Blog',
        'description' => $p['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_careers(): array
{
    $c = careers_data();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Careers', null]]) ?>
    <p class="eyebrow">Careers</p>
    <h1>Join our team.</h1>
    <p class="lead">We build Bitcoin hardware people trust. Pick a role, show us what you have shipped, and help us make the next thing. Remote, with US Pacific time business-hours overlap.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="mailto:support@direkey.world">Email support@direkey.world</a><a class="btn btn-outline" href="#open-roles">See open roles</a></div>
  </div>
</section>
<section class="content-section" id="open-roles">
  <div class="container">
    <h2>Open roles</h2>
    <div class="content-grid-3">
      <?php foreach ($c['open'] as $slug => $r): ?>
      <article class="card">
        <span class="badge badge-green">Open</span>
        <h3 class="mt-3"><a href="/careers/<?= e($slug) ?>"><?= e($r['title']) ?></a></h3>
        <p><?= e($r['summary']) ?></p>
        <p class="small muted">Posted <?= e($r['posted']) ?> · <?= e($r['type']) ?> · <?= e($r['location']) ?></p>
        <a class="text-link mt-3" href="/careers/<?= e($slug) ?>">View full role page <?= icon('arrow') ?></a>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="content-grid-2 mt-5">
      <div class="card card-soft"><h3>How to apply</h3><p>Use the form on the role page or email <a href="mailto:support@direkey.world">support@direkey.world</a> with the role title. Tell us what you shipped and why it fits this role.</p></div>
      <div class="card card-soft"><h3>Our culture</h3><p>We are a small, growing team. Leadership and independence are encouraged. We hire people who care about the products we make and the people who rely on them. We are Bitcoiners and we like building hardware Bitcoiners trust.</p></div>
    </div>
    <details class="mt-5" style="border:1px solid var(--line);border-radius:10px;padding:18px 22px;background:#fff">
      <summary style="cursor:pointer;font-weight:700">Filled roles archive</summary>
      <div class="content-grid-2 mt-4">
        <?php foreach ($c['filled'] as $f): ?>
        <div class="card"><span class="badge">Filled</span><h3 class="mt-3"><?= e($f['title']) ?></h3><p><?= e($f['summary']) ?></p></div>
        <?php endforeach; ?>
      </div>
    </details>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Careers at Dire Key — Open roles',
        'description' => 'Open roles at Dire Key. Build Bitcoin hardware people trust: production, design and embedded engineering. Remote roles with application details.',
        'body' => ob_get_clean(),
    ];
}

function page_career(string $slug): array
{
    $c = careers_data();
    if (!isset($c['open'][$slug])) {
        return page_404();
    }
    $r = $c['open'][$slug];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Careers', '/careers'], [$r['title'], null]]) ?>
    <span class="badge badge-green">Open role</span>
    <p class="eyebrow mt-3">Careers · Open role</p>
    <h1><?= e($r['title']) ?></h1>
    <p class="lead"><?= e($r['summary']) ?></p>
    <div class="badge-row"><span class="badge">Posted <?= e($r['posted']) ?></span><span class="badge"><?= e($r['type']) ?></span><span class="badge"><?= e($r['location']) ?></span></div>
    <div class="product-cta-row"><a class="btn btn-red" href="#apply">Apply for this role</a><a class="btn btn-outline" href="mailto:support@direkey.world">Email support@direkey.world</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="security-layout">
      <div class="prose wide"><?= render_section_blocks($r['sections']) ?></div>
      <aside>
        <div class="card"><h3>Apply</h3><p>Email <a href="mailto:support@direkey.world?subject=Careers">support@direkey.world</a> with the role title, a short note and your resume as a PDF or plain text. We do not use an application form.</p><p class="small muted">We aim to reply to applications within 1 business day. Do not include seed words, PIN, passphrase or wallet backup files.</p></div>
        <div class="card mt-3 card-soft"><h3>All roles</h3><ul><li><a href="/careers">Careers home</a></li><?php foreach ($c['open'] as $s => $o): ?><li><a href="/careers/<?= e($s) ?>"><?= e($o['title']) ?></a></li><?php endforeach; ?></ul></div>
        <div class="card mt-3 card-soft"><h3>Never send secrets</h3><p>Do not include seed words, PIN, passphrase or backup files in an application.</p></div>
      </aside>
    </div>
    <div class="card card-soft mt-5" id="apply">
      <h2>Apply for <?= e($r['title']) ?></h2>
      <p>Email <a href="mailto:support@direkey.world?subject=<?= e(rawurlencode('Application: ' . $r['title'])) ?>">support@direkey.world</a> with the subject “Application: <?= e($r['title']) ?>”. Include a short note about your experience and your resume as a PDF attachment or plain text.</p>
      <p class="small muted">We use your application only for hiring under the <a href="/legal/privacy-policy">Privacy Policy</a>. Do not include seed words, PIN, passphrase, private keys or backup files. We aim to reply within 1 business day.</p>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => $r['title'] . ' — Careers at Dire Key',
        'description' => $r['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_media_kit(): array
{
    $products = ['d-key-7' => 'D Key 7', 'd-key-5' => 'D Key 5', 'd-plate' => 'D Plate', 'd-power' => 'D Power', 'd-card' => 'D Card', 'd-display' => 'D Display', 'd-tag' => 'D Tag'];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Media kit', null]]) ?>
    <p class="eyebrow">Company · Media kit</p>
    <h1>Media kit.</h1>
    <p class="lead">Brand logos, product renders and usage notes for press and partners. Use the assets as provided and do not change colours, spacing or the product details shown.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="mailto:support@direkey.world">Press contact</a><a class="btn btn-outline" href="/official-links">Official links</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <h2>Brand logos</h2>
    <div class="content-grid-3">
      <a class="card card-link" href="/assets/images/direkey-logo.svg" download><img src="/assets/images/direkey-logo.svg" alt="Dire Key logo" style="width:100%;max-width:280px;height:auto;margin:0 0 14px" loading="lazy"><h3>Dire Key logo</h3><p>Primary wordmark and D mark as SVG.</p><span class="text-link">Download SVG <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/assets/images/favicon.svg" download><img src="/assets/images/favicon.svg" alt="Dire Key favicon" style="width:72px;height:72px;margin:0 0 14px" loading="lazy"><h3>Dire Key favicon</h3><p>Square icon mark as SVG.</p><span class="text-link">Download SVG <?= icon('arrow') ?></span></a>
    </div>
    <h2 class="mt-6">Product renders</h2>
    <div class="content-grid-3">
      <?php foreach ($products as $slug => $name): ?>
      <a class="card card-link" href="/assets/images/<?= e($slug) ?>.webp" download>
        <img src="<?= e(asset('assets/images/' . $slug . '.webp')) ?>" alt="<?= e($name) ?> product render" style="width:100%;height:170px;object-fit:contain;margin-bottom:14px" loading="lazy">
        <h3><?= e($name) ?></h3>
        <p>High-resolution product render, WebP.</p>
        <span class="text-link">Download WebP <?= icon('arrow') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <h2 class="mt-6">Usage guidelines</h2>
    <ul class="two-col-list">
      <li>Use the logo as provided. Do not stretch, recolour or add effects.</li>
      <li>Keep clear space around the logo and icon equal to the height of the D mark.</li>
      <li>Do not use Dire Key marks to imply endorsement, partnership or certification without written approval.</li>
      <li>Do not present product renders as final hardware if a product page shows a different specification.</li>
      <li>For interviews, review units or extra formats, email <a href="mailto:support@direkey.world">support@direkey.world</a>.</li>
    </ul>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Media kit — Logos and product renders | Dire Key',
        'description' => 'Download Dire Key brand logos and product renders for press and partner use, with clear usage guidelines.',
        'body' => ob_get_clean(),
    ];
}

function page_opresearch(): array
{
    $projects = [
        ['title' => 'Seed mix verifier', 'href' => '/docs/verifying-dice-roll-math', 'text' => 'An open method to check dice and coin mixing math before you rely on a seed. Verify the tool and the inputs yourself.'],
        ['title' => 'Release verification guide', 'href' => '/security/verification', 'text' => 'A repeatable process to compare hashes, check signatures and confirm the installed version on your signer.'],
        ['title' => 'Dated security status', 'href' => '/security/status', 'text' => 'A machine-readable status page with current releases, minimum safe versions and advisories.'],
        ['title' => 'Independent security audit', 'href' => '/security/audit-report', 'text' => 'CipherHarbor Security Labs report CHL-2026-1218-DK for D Key 7 and D Key 5 firmware 1.0.0, with findings and binary verification.'],
        ['title' => 'Public firmware source', 'href' => '/downloads/source', 'text' => 'MIT-licensed firmware source, reproducible build script, test vectors and signed release artifacts.'],
        ['title' => 'Disclosure history', 'href' => '/security/disclosures', 'text' => 'A dated record of findings, fixes and credits. We publish after a fix or mitigation is available.'],
        ['title' => 'Open documentation', 'href' => '/docs', 'text' => 'Public product docs with clear limits, failure modes and steps you can test.'],
    ];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Open research', null]]) ?>
    <p class="eyebrow">Open research</p>
    <h1>Open research for the public good.</h1>
    <p class="lead">Bitcoin self-custody depends on tools and evidence that anyone can check. Under Dire Key Open Research we publish verification methods, release data and security notes for the public.</p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose">
        <h2>Why we publish</h2>
        <p>The Bitcoin community faces unusual security problems. Useful public services can be corrupted. Bad data can cause real losses. Trojan binaries and malware are always a concern. Open methods and dated evidence help the good guys check the work.</p>
        <p>We publish what we can verify and state the scope and limits. We do not present another company’s project, report or data as our own.</p>
      </div>
      <div class="card card-soft"><h3>Current audit report</h3><p>Read the independent audit of D Key 7 and D Key 5 firmware 1.0.0, including scope, findings, binary verification, file hash and owner actions.</p><a class="text-link mt-3" href="/security/audit-report">Read the audit report <?= icon('arrow') ?></a></div>
    </div>
    <h2 class="mt-6">Active projects</h2>
    <div class="content-grid-3">
      <?php foreach ($projects as $pr): ?>
      <a class="card card-link" href="<?= e($pr['href']) ?>"><h3><?= e($pr['title']) ?></h3><p><?= e($pr['text']) ?></p><span class="text-link">Open project <?= icon('arrow') ?></span></a>
      <?php endforeach; ?>
    </div>
    <div class="card card-soft mt-5"><h3>Report a security issue</h3><p>Found a problem in a Dire Key product or page? Send details privately to <a href="mailto:support@direkey.world">support@direkey.world</a> or read the <a href="/security/report">report page</a>. Never include real seed words or private keys.</p></div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Open research — Public verification projects | Dire Key',
        'description' => 'Dire Key Open Research publishes verification methods, release data and dated security evidence for Bitcoin self-custody.',
        'body' => ob_get_clean(),
    ];
}

function page_legal_hub(): array
{
    $policies = legal_policies();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Legal', null]]) ?>
    <p class="eyebrow">Legal · Policies and disclosures</p>
    <h1>Clear terms. One place.</h1>
    <p class="lead">Privacy, terms, cookies, delivery, returns, warranty, responsible disclosure and acceptable use. Every policy has an effective date, a summary and a contact route.</p>
    <div class="entity-block"><p><strong>MN Electronics</strong><br>3826 Smith Ave, Everett, WA 98201, United States<br>Phone: <a href="tel:+14252589193">+1 425 258 9193</a></p><p>Dire Key is a brand of MN Electronics. Dire Key hardware wallets are non-custodial. They store your private keys on the device and sign transactions you approve. MN Electronics does not hold, custody, exchange or transmit your funds, and does not operate any service that controls them.</p><p>Effective: 18 December 2026. Last updated: 18 December 2026. Governed by the laws of the State of Washington, United States, unless stated otherwise.</p></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="legal-index">
      <?php foreach ($policies as $slug => $p): ?>
      <a class="legal-card" href="/legal/<?= e($slug) ?>"><span class="badge">Policy</span><h3 class="mt-3"><?= e($p['title']) ?></h3><p><?= e($p['summary']) ?></p><span class="text-link">Read policy <?= icon('arrow') ?></span></a>
      <?php endforeach; ?>
    </div>
    <div class="content-grid-3 mt-5">
      <a class="card card-link" href="/accessibility"><h3>Accessibility statement</h3><p>WCAG 2.2 AA target, scope, known limits and feedback.</p><span class="text-link">Read statement <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/editorial-policy"><h3>Editorial policy</h3><p>Bylines, review dates, sources, corrections and disclosures.</p><span class="text-link">Read policy <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/security/report"><h3>Security report page</h3><p>How to send a vulnerability report privately.</p><span class="text-link">Report an issue <?= icon('arrow') ?></span></a>
    </div>
    <div class="card card-soft mt-5"><h3>Policy operations</h3><p>Each policy has an owner and a review date. We review policies annually and when the entity, product, delivery or privacy practice changes. These policies are published by MN Electronics, 3826 Smith Ave, Everett, WA 98201, United States. Phone: <a href="tel:+14252589193">+1 425 258 9193</a>.</p><p class="small muted">Questions: <a href="mailto:support@direkey.world">support@direkey.world</a> for privacy, <a href="mailto:support@direkey.world">support@direkey.world</a> for other policies.</p></div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Legal and policies | Dire Key',
        'description' => 'Read Dire Key policies: privacy, terms of use, product terms, cookies, delivery, returns and refunds, warranty, responsible disclosure and acceptable use.',
        'body' => ob_get_clean(),
    ];
}

function page_legal(string $slug): array
{
    $policies = legal_policies();
    if (!isset($policies[$slug])) {
        return page_404();
    }
    $p = $policies[$slug];
    ob_start(); ?>
<section class="page-hero" style="padding-bottom:28px">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Legal', '/legal'], [$p['title'], null]]) ?>
    <p class="eyebrow">Legal · Policy</p>
    <h1><?= e($p['title']) ?></h1>
    <div class="legal-meta"><span class="badge">Effective: 18 Dec 2026</span><span class="badge">Last updated: 18 Dec 2026</span><span class="badge">MN Electronics</span></div>
    <div class="entity-block"><p><strong>MN Electronics</strong><br>3826 Smith Ave, Everett, WA 98201, United States<br>Phone: <a href="tel:+14252589193">+1 425 258 9193</a></p><p>Dire Key is a brand of MN Electronics. Dire Key hardware wallets are non-custodial. They store your private keys on the device and sign transactions you approve. MN Electronics does not hold, custody, exchange or transmit your funds, and does not operate any service that controls them.</p></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="legal-layout">
      <article class="legal-body prose">
        <div class="legal-summary"><h2>Plain-language summary</h2><p><?= e($p['summary']) ?></p></div>
        <?php foreach ($p['sections'] as $i => $section): ?>
        <h2 id="section-<?= $i + 1 ?>"><?= e($section[0]) ?></h2>
        <?php foreach ($section[1] as $para): ?><p><?= $para ?></p><?php endforeach; ?>
        <?php endforeach; ?>
        <div class="callout callout-info"><div class="callout-icon"><?= icon('info') ?></div><div><strong class="callout-title">Contact</strong><div class="callout-body"><p>Questions about this policy: <a href="mailto:support@direkey.world">support@direkey.world</a>. Privacy requests: <a href="mailto:support@direkey.world">support@direkey.world</a>. Security: <a href="mailto:support@direkey.world">support@direkey.world</a>.</p><p><strong>MN Electronics</strong>, 3826 Smith Ave, Everett, WA 98201, United States. Phone: <a href="tel:+14252589193">+1 425 258 9193</a>.</p></div></div></div>
        <?= page_feedback() ?>
      </article>
      <aside class="toc"><h3>On this page</h3><ul><?php foreach ($p['sections'] as $i => $section): ?><li><a href="#section-<?= $i + 1 ?>"><?= e(preg_replace('/^\d+\.\s*/', '', $section[0])) ?></a></li><?php endforeach; ?></ul><p class="small muted"><a href="/legal">All policies</a></p></aside>
    </div>
  </div>
</section>
<?php
    return [
        'title' => $p['title'] . ' | Dire Key',
        'description' => $p['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_404(): array
{
    http_response_code(404);
    ob_start(); ?>
<section class="not-found">
  <div class="container">
    <p class="eyebrow">404 · Page not found</p>
    <h1>404</h1>
    <h2>That page is not here.</h2>
    <p>The link may be old, or the page may have moved. Search the site or use one of the popular links below.</p>
    <form class="search-page-form" action="/search" method="get" role="search" style="margin:0 auto 24px"><label class="sr-only" for="notFoundSearch">Search</label><input id="notFoundSearch" name="q" type="search" placeholder="Search Dire Key" maxlength="100"><button class="btn btn-red" type="submit">Search</button></form>
    <div class="not-found-links"><a class="btn btn-red" href="/">Home</a><a class="btn btn-outline" href="/d-key-7">D Key 7</a><a class="btn btn-outline" href="/security/status">Security status</a><a class="btn btn-outline" href="/support">Support</a></div>
  </div>
</section>
<?php
    return [
        'title' => 'Page not found | Dire Key',
        'description' => 'The page you requested was not found. Search Dire Key or use a popular link.',
        'body' => ob_get_clean(),
    ];
}

function send_status_json(): void
{
    $rel = release_data();
    $meta = release_meta();
    $out = [
        'schemaVersion' => $rel['schemaVersion'],
        'lastVerified' => $rel['lastVerified'],
        'releases' => [],
        'minimumSafe' => $rel['minimumSafe'],
        'advisories' => $rel['advisories'],
        'releaseKey' => [
            'algorithm' => 'Ed25519',
            'publicKeyUrl' => 'https://direkey.world/downloads/files/direkey-release-key.pub.pem',
            'fingerprintSha256' => release_key_fingerprint(),
        ],
        'source' => [
            'repositoryUrl' => release_source_url(),
            'sourceTreeSha256' => $meta['sourceTreeSha256'] ?? null,
            'sourceArchiveUrl' => 'https://direkey.world/downloads/files/direkey-firmware-1.0.0.tar.gz',
        ],
        'audit' => [
            'laboratory' => $meta['auditLab'] ?? null,
            'reportId' => $meta['auditReportId'] ?? null,
            'reportUrl' => 'https://direkey.world/downloads/files/direkey-security-audit-2026-12.txt',
            'reportSha256' => $meta['auditReportSha256'] ?? null,
            'signatureUrl' => 'https://direkey.world/downloads/files/direkey-security-audit-2026-12.txt.sig',
        ],
    ];
    foreach ($rel['releases'] as $r) {
        $out['releases'][] = [
            'product' => $r['product'],
            'model' => $r['slug'],
            'track' => 'standard',
            'current' => $r['version'],
            'minimumSafe' => $r['minimum_safe'],
            'releaseDate' => $r['release_date'],
            'status' => 'current',
            'sha256' => $r['sha256'],
            'sizeBytes' => is_file(PUBLIC_DIR . '/' . $r['file']) ? filesize(PUBLIC_DIR . '/' . $r['file']) : null,
            'downloadUrl' => 'https://direkey.world/' . $r['file'],
            'signatureUrl' => 'https://direkey.world/' . $r['sig'],
            'manifestUrl' => 'https://direkey.world/' . $r['manifest'],
            'manifestSignatureUrl' => 'https://direkey.world/' . $r['manifest_sig'],
            'sourceUrl' => 'https://direkey.world/downloads/source',
            'auditUrl' => 'https://direkey.world/security/audit-report',
            'advisoryUrl' => null,
        ];
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
}

function send_security_txt(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo "Contact: mailto:support@direkey.world\n";
    echo "Expires: 2027-12-17T00:00:00.000Z\n";
    echo "Preferred-Languages: en\n";
    echo "Canonical: https://direkey.world/.well-known/security.txt\n";
    echo "Policy: https://direkey.world/legal/responsible-disclosure\n";
    echo "Acknowledgments: https://direkey.world/security/disclosures\n";
}

function send_robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\nDisallow: /search?*\n\nSitemap: https://direkey.world/sitemap.xml\n";
}

function sitemap_urls(): array
{
    $urls = ['/', '/about', '/careers', '/media-kit', '/opresearch', '/contact', '/official-links', '/editorial-policy', '/accessibility', '/resources', '/availability', '/blog', '/accessories', '/features', '/compare', '/compare/d-key-7-vs-d-key-5', '/compare/why-dire-key-goes-beyond-signing', '/start', '/downloads', '/downloads/d-key-7', '/downloads/d-key-5', '/downloads/source', '/downloads/recovery', '/downloads/legacy', '/downloads/edge', '/downloads/all', '/security', '/security/status', '/security/verification', '/security/migrate', '/security/report', '/security/audit-report', '/security/disclosures', '/security/how-to-evaluate', '/docs', '/learn', '/guides', '/support', '/faq', '/legal', '/search'];
    foreach (array_keys(careers_data()['open']) as $slug) $urls[] = '/careers/' . $slug;
    foreach (array_keys(product_data()) as $slug) $urls[] = '/' . $slug;
    foreach (array_keys(accessory_data()) as $slug) { if ($slug !== 'd-stick') $urls[] = '/accessories/' . $slug; }
    foreach (array_keys(feature_data()) as $slug) $urls[] = '/features/' . $slug;
    foreach (array_keys(competitor_data()) as $slug) $urls[] = '/compare/dire-key-vs-' . $slug;
    foreach (['first-run', 'choose-model', 'backup-first', 'firmware-update'] as $slug) $urls[] = '/start/' . $slug;
    foreach ($GLOBALS['security_pages'] ?? [] as $slug => $_) {}
    foreach (array_keys(security_pages()) as $slug) if ($slug !== 'overview') $urls[] = '/security/' . $slug;
    foreach (array_keys(docs_all()) as $slug) $urls[] = '/docs/' . $slug;
    foreach (learn_all() as $slug => $a) $urls[] = '/learn/' . $a['category'] . '/' . $slug;
    foreach (array_keys(learn_categories()) as $slug) $urls[] = '/learn/' . $slug;
    foreach (array_keys(guides_data()) as $slug) $urls[] = '/guides/' . $slug;
    foreach (array_keys(support_categories()) as $slug) $urls[] = '/support/' . $slug;
    foreach (array_keys(support_details()) as $slug) $urls[] = '/support/' . $slug;
    foreach (array_keys(legal_policies()) as $slug) $urls[] = '/legal/' . $slug;
    foreach (array_keys(blog_posts()) as $slug) $urls[] = '/blog/' . $slug;
    return array_values(array_unique($urls));
}

function send_sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach (sitemap_urls() as $u) {
        echo '  <url><loc>https://direkey.world' . htmlspecialchars($u === '/' ? '/' : $u, ENT_XML1) . '</loc><lastmod>2026-12-18</lastmod></url>' . "\n";
    }
    echo '</urlset>' . "\n";
}

function page_features_hub(): array
{
    $features = feature_data();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Features', null]]) ?>
    <p class="eyebrow">Features · How the work gets done</p>
    <h1>Security tools you can see on the device.</h1>
    <p class="lead">Each feature page states the problem, the workflow, the limits and the models that support it. Every feature runs locally on the physical device — no claim without a check, and no hosted service behind it.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="https://shop.direkey.world/p/d-key-7">Order hardware device — D Key 7</a><a class="btn btn-outline" href="https://shop.direkey.world/p/d-key-5">Order hardware device — D Key 5</a><a class="btn" href="/compare/why-dire-key-goes-beyond-signing">Beyond signing</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-3">
      <?php foreach ($features as $slug => $f): ?>
      <a class="card card-link" href="/features/<?= e($slug) ?>"><span class="badge"><?= e($f['kicker']) ?></span><h3 class="mt-3"><?= e($f['title']) ?></h3><p><?= e($f['summary']) ?></p><span class="text-link">Read feature page <?= icon('arrow') ?></span></a>
      <?php endforeach; ?>
    </div>
    <div class="card card-soft mt-5"><h3>Need the exact steps?</h3><p>Feature pages explain what a tool does and where it stops. Docs and guides give the step-by-step path for your model. All features are functions of the physical device — MN Electronics does not host, manage or control customer funds or operate any exchange, trading or custodial service.</p><div class="product-cta-row"><a class="btn btn-outline" href="/docs/feature-guides">Feature guides</a><a class="btn btn-outline" href="/docs">All docs</a></div></div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Features — Security tools for Bitcoin self-custody | Dire Key',
        'description' => 'Dire Key features: anti-phishing words, Trick PINs, Seed XOR, BIP-85, NFC Push TX, MicroSD signing, multisig, passphrase, Seed Vault and co-signing, with limits.',
        'body' => ob_get_clean(),
    ];
}

function page_404_route(): array
{
    return page_404();
}
