<?php
declare(strict_types=1);

function docs_all(): array
{
    static $all = null;
    if ($all === null) {
        $all = docs_data_a() + docs_data_b();
        $all = array_intersect_key($all, array_flip(docs_order()));
    }
    return $all;
}

function learn_all(): array
{
    static $all = null;
    if ($all === null) {
        $all = learn_data_a() + learn_data_b();
        $allowed = [
            'what-is-bitcoin-self-custody', 'bitcoin-security-threat-models', 'why-use-a-hardware-wallet',
            'what-is-a-hardware-wallet', 'air-gapped-signing', 'bitcoin-multisig', '2-of-3-multisig', 'what-is-a-psbt',
            'how-to-store-seed-phrase', 'paper-vs-metal-seed-backup', 'metal-seed-backup', 'seed-phrase-physical-security',
            'bitcoin-inheritance-planning', 'bitcoin-passphrase', 'bitcoin-backup-mistakes',
            'bitcoin-transaction-security', 'bitcoin-utxo-management', 'bitcoin-address-reuse', 'bitcoin-mempool',
            'bitcoin-transaction-fees', 'bitcoin-transaction-verification',
        ];
        $all = array_intersect_key($all, array_flip($allowed));
    }
    return $all;
}

function docs_order(): array
{
    $order = [];
    foreach (docs_groups() as $group => $slugs) {
        foreach ($slugs as $slug) {
            $order[] = $slug;
        }
    }
    return $order;
}

function docs_neighbors(string $slug): array
{
    $order = docs_order();
    $i = array_search($slug, $order, true);
    if ($i === false) {
        return [null, null];
    }
    return [$order[$i - 1] ?? null, $order[$i + 1] ?? null];
}

function docs_sidebar(string $active = ''): string
{
    $all = docs_all();
    $html = '<aside class="sidebar sidebar-docs"><a class="sidebar-back" href="/docs">' . icon('book') . ' Docs home</a>';
    foreach (docs_groups() as $group => $slugs) {
        $html .= '<h3>' . e($group) . '</h3><ul>';
        foreach ($slugs as $slug) {
            $doc = $all[$slug] ?? null;
            if (!$doc) {
                continue;
            }
            $html .= '<li><a class="' . ($slug === $active ? 'is-active' : '') . '" href="/docs/' . e($slug) . '">' . e($doc['title']) . '</a></li>';
        }
        $html .= '</ul>';
    }
    return $html . '</aside>';
}

function page_docs_hub(): array
{
    $all = docs_all();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Docs', null]]) ?>
    <p class="eyebrow">Documentation · D Key 7 and D Key 5</p>
    <h1>The complete Dire Key manual.</h1>
    <p class="lead">Setup, seed tools, backups, signing, multisig, HSM mode and references. Each page states which models and firmware it applies to.</p>
    <form class="search-page-form" action="/search" method="get" role="search"><label class="sr-only" for="docsSearch">Search docs</label><input id="docsSearch" name="q" type="search" placeholder="Search docs: passphrase, multisig, upgrade…" maxlength="100"><input type="hidden" name="type" value="Docs"><button class="btn btn-red" type="submit">Search docs</button></form>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="sidebar-layout">
      <?= docs_sidebar() ?>
      <div>
        <div class="content-grid-2 mb-5">
          <div class="card card-soft"><h3>New here?</h3><p>Start with the quickstart, then the beginner guide. Do not create a seed before you update firmware.</p><div class="product-cta-row"><a class="btn btn-red" href="/docs/quick">Quickstart</a><a class="btn btn-outline" href="/docs/beginner">Beginner guide</a></div></div>
          <div class="card card-soft"><h3>Looking for a feature?</h3><p>Read the feature guides for Trick PINs, NFC Push TX, anti-phishing words and co-signing.</p><div class="product-cta-row"><a class="btn btn-outline" href="/docs/feature-guides">Feature guides</a><a class="btn btn-outline" href="/docs/advanced">Advanced tools</a></div></div>
        </div>
        <?php foreach (docs_groups() as $group => $slugs): ?>
        <section class="mb-5">
          <h2><?= e($group) ?></h2>
          <div class="content-grid-3">
            <?php foreach ($slugs as $slug): $doc = $all[$slug] ?? null; if (!$doc) continue; ?>
            <a class="card card-link" href="/docs/<?= e($slug) ?>"><span class="badge"><?= e($doc['applies']) ?></span><h3 class="mt-3"><?= e($doc['title']) ?></h3><p><?= e($doc['summary']) ?></p><span class="text-link">Read page <?= icon('arrow') ?></span></a>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endforeach; ?>
        <p class="small muted"><?= count($all) ?> documentation pages, plus redirects for consolidated topics. Last reviewed 17 Dec 2026.</p>
      </div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Docs — Dire Key product manual',
        'description' => 'The complete Dire Key manual for D Key 7 and D Key 5: quickstart, PINs, seed, backups, signing, passphrase, multisig, Seed XOR, BIP-85, HSM, developer tools and references.',
        'body' => ob_get_clean(),
    ];
}

function resolve_related(string $r, array $all): array
{
    if (isset($all[$r])) {
        return ['/docs/' . $r, 'Docs', $all[$r]['title'], $all[$r]['summary']];
    }
    $products = product_data();
    if (isset($products[$r])) {
        return ['/' . $r, 'Product', $products[$r]['name'], $products[$r]['tagline']];
    }
    $features = feature_data();
    if (isset($features[$r])) {
        return ['/features/' . $r, 'Feature', $features[$r]['title'], $features[$r]['summary']];
    }
    $accessories = accessory_data();
    if (isset($accessories[$r])) {
        return ['/accessories/' . $r, 'Accessory', $accessories[$r]['name'], $accessories[$r]['summary']];
    }
    $start = start_data();
    if (isset($start[$r]) && $r !== 'hub_steps') {
        return ['/start/' . $r, 'Start', $start[$r]['title'], $start[$r]['summary']];
    }
    $guides = guides_data();
    if (isset($guides[$r])) {
        return ['/guides/' . $r, 'Guide', $guides[$r]['title'], $guides[$r]['summary']];
    }
    $learn = learn_all();
    if (isset($learn[$r])) {
        return ['/learn/' . $learn[$r]['category'] . '/' . $r, 'Learn', $learn[$r]['title'], $learn[$r]['summary']];
    }
    $aliases = [
        'migrate' => ['/security/migrate', 'Security', 'Migrate a seed', 'When an update is not enough for an affected seed.'],
        'verification' => ['/security/verification', 'Security', 'Verify firmware', 'Check the hash, signature and version on the device.'],
        'backup-first' => ['/start/backup-first', 'Start', 'Backup first', 'Write the seed, add a durable copy and test recovery.'],
        'fingerprint-record-sheet' => ['/security/status', 'Security', 'Security status', 'Firmware status, advisories and verification notes.'],
        'recovery' => ['/security/migrate', 'Security', 'Migrate a seed', 'When a seed must be retired after an advisory.'],
        'legacy' => ['/security/migrate', 'Security', 'Migrate an old seed', 'Read this before you reuse an old seed.'],
        'downloads' => ['/downloads', 'Downloads', 'Signed firmware 1.0.0', 'Firmware images, manifests, SHA-256 hashes, Ed25519 signatures, public source and independent audit report.'],
        'security' => ['/security', 'Security', 'Security overview', 'Controls, evidence and limits.'],
        'quick' => ['/docs/quick', 'Docs', 'Quickstart', 'Go from an unopened box to a tested wallet.'],
    ];
    if (isset($aliases[$r])) {
        return $aliases[$r];
    }
    $label = ucwords(str_replace(['-', '_'], ' ', $r));
    return ['/search?q=' . rawurlencode(str_replace(['-', '_'], ' ', $r)), 'Related', $label, 'Search for this topic.'];
}

function page_doc(string $slug): array
{
    $all = docs_all();
    if (!isset($all[$slug])) {
        return page_404();
    }
    $d = $all[$slug];
    [$prev, $next] = docs_neighbors($slug);
    ob_start(); ?>
<section class="page-hero" style="padding-bottom:28px">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Docs', '/docs'], [$d['group'], '/docs'], [$d['title'], null]]) ?>
  </div>
</section>
<section class="content-section" style="padding-top:32px">
  <div class="container">
    <div class="docs-layout">
      <?= docs_sidebar($slug) ?>
      <article class="docs-content">
        <p class="eyebrow"><?= e($d['group']) ?></p>
        <h1><?= e($d['title']) ?></h1>
        <p class="lead"><?= e($d['summary']) ?></p>
        <div class="docs-meta"><span class="badge">Applies to: <?= e($d['applies']) ?></span><span class="badge">Firmware 1.0.0</span><span class="badge badge-green">Reviewed 17 Dec 2026</span></div>
        <div class="docs-body">
          <h2>What this page covers</h2>
          <ul><?php foreach ($d['points'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?></ul>
          <h2>How it works</h2>
          <p><?= e($d['summary']) ?> This page explains the practical steps for <?= e($d['applies']) ?> on firmware 1.0.0. Read the limits before you use the feature with meaningful funds.</p>
          <p>Use the checklist below in order. Stop at any warning. If a step does not match what you see on the device, do not continue. Check the firmware version and the model-specific guide before you change anything.</p>
          <h2>Step by step</h2>
          <ol class="step-list"><?php foreach ($d['steps'] as $s): $st = is_array($s) ? ($s['title'] ?? $s[0] ?? '') : (string)$s; $sx = is_array($s) ? ($s['text'] ?? $s[1] ?? '') : ''; ?><li><h3><?= e($st) ?></h3><p><?= e($sx) ?></p></li><?php endforeach; ?></ol>
          <?php if (in_array($slug, ['middle-ground', 'airgap-multisig', 'multisig', 'descriptor_export', 'bsms', 'send-receive-btc', 'ready-to-sign'], true)): ?>
          <?= callout('info', 'Third-party wallet software', '<p>Wallet software named on this page is independently developed and operated by its own provider. Dire Key sells only the physical signing device. Dire Key does not own, operate or control that software, and no endorsement or partnership is implied. The provider is responsible for its own software, accounts, services, terms and privacy policy. Review those terms before you use it.</p>') ?>
          <?php endif; ?>
          <div class="callout callout-warning"><div class="callout-icon"><?= icon('warning') ?></div><div><strong class="callout-title">Limits and safety</strong><div class="callout-body"><p><?= e($d['warning']) ?></p></div></div></div>
          <h2>Related pages</h2>
          <?php if (!empty($d['related'])): ?><div class="related-grid"><?php foreach ($d['related'] as $r): [$relUrl, $relType, $relTitle, $relSummary] = resolve_related($r, $all); ?><a class="related-card" href="<?= e($relUrl) ?>"><span class="badge"><?= e($relType) ?></span><strong><?= e($relTitle) ?></strong><span><?= e($relSummary) ?></span></a><?php endforeach; ?></div><?php endif; ?>
        </div>
        <nav class="pager" aria-label="Docs pages">
          <?php if ($prev): ?><a href="/docs/<?= e($prev) ?>"><span>Previous</span><strong><?= e($all[$prev]['title']) ?></strong></a><?php else: ?><span></span><?php endif; ?>
          <?php if ($next): ?><a class="pager-next" href="/docs/<?= e($next) ?>"><span>Next</span><strong><?= e($all[$next]['title']) ?></strong></a><?php endif; ?>
        </nav>
        <?= page_feedback() ?>
      </article>
      <aside class="toc" aria-label="On this page"><h3>On this page</h3><ul><li><a href="#main">What this page covers</a></li><li><a href="#main">How it works</a></li><li><a href="#main">Step by step</a></li><li><a href="#main">Limits and safety</a></li><li><a href="#main">Related pages</a></li></ul><p class="small muted">Need help? <a href="/support">Support</a></p></aside>
    </div>
  </div>
</section>
<?php
    return [
        'title' => $d['title'] . ' — Docs | Dire Key',
        'description' => $d['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_learn_hub(): array
{
    $all = learn_all();
    $cats = learn_categories();
    $counts = array_count_values(array_column($all, 'category'));
    $startPath = [
        'what-is-a-hardware-wallet' => 'hardware-wallets',
        'why-use-a-hardware-wallet' => 'self-custody',
        'air-gapped-signing' => 'hardware-wallets',
        'how-to-store-seed-phrase' => 'seed-phrases',
        'bitcoin-transaction-verification' => 'transaction-security',
    ];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Learn', null]]) ?>
    <p class="eyebrow">Learn · Hardware wallet education</p>
    <h1>Learn the device. Then check the claim.</h1>
    <p class="lead">Four categories and <?= count($all) ?> original articles on hardware wallets, self-custody, seed phrases and transaction security. Education, not financial advice.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="/learn/hardware-wallets/what-is-a-hardware-wallet">Start with hardware wallets</a><a class="btn btn-outline" href="/guides">Practical guides</a><a class="btn" href="/docs">Product docs</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?= section_head('Start here', 'A short path through the essentials.', 'Read these articles in sequence before you move meaningful funds.', 'left') ?>
    <div class="article-list">
      <?php $i = 0; foreach ($startPath as $slug => $cat): if (!isset($all[$slug])) continue; $a = $all[$slug]; $i++; ?>
      <a class="article-row" href="/learn/<?= e($cat) ?>/<?= e($slug) ?>"><div><span class="badge badge-red"><?= e(str_pad((string)$i, 2, '0', STR_PAD_LEFT)) ?> · <?= e($cats[$cat]['title']) ?></span><h3 class="mt-2"><?= e($a['title']) ?></h3><p><?= e($a['summary']) ?></p></div><?= icon('arrow') ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="content-section content-section-soft">
  <div class="container">
    <?= section_head('Browse by category', 'Four categories. One clear path.', 'Every article shows a reviewed date, key takeaways, common mistakes and related reading.', 'left') ?>
    <div class="category-grid">
      <?php foreach ($cats as $slug => $c): ?>
      <a class="category-card" href="/learn/<?= e($slug) ?>"><?= icon($c['icon']) ?><h3><?= e($c['title']) ?></h3><p><?= e($c['description']) ?></p><span class="cat-meta"><span><?= (int)($counts[$slug] ?? 0) ?> articles</span><span>Reviewed Dec 2026</span></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2">
      <div class="prose"><h2>How we write Learn</h2><p>We explain the concept, show where it matters in practice and list common mistakes. We do not give price predictions or tell you what to acquire. Every article is reviewed by the editorial team and dated.</p><p>Education is not financial, legal or tax advice. For product-specific steps, use the <a href="/docs">Docs</a> and <a href="/guides">Guides</a>.</p></div>
      <div class="card card-soft"><h3>Editorial standards</h3><ul><li>Concepts first, jargon second.</li><li>State risks and limits.</li><li>Link to primary sources.</li><li>Review dates are real.</li></ul><a class="text-link mt-3" href="/editorial-policy">Read the editorial policy <?= icon('arrow') ?></a></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Learn — Hardware wallets, seed phrases and security | Dire Key',
        'description' => 'Learn about hardware wallets, self-custody, seed phrases and transaction security with original, dated articles.',
        'body' => ob_get_clean(),
    ];
}

function page_learn_category(string $cat): array
{
    $cats = learn_categories();
    if (!isset($cats[$cat])) {
        return page_404();
    }
    $c = $cats[$cat];
    $articles = array_filter(learn_all(), fn($a) => $a['category'] === $cat);
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Learn', '/learn'], [$c['title'], null]]) ?>
    <p class="eyebrow">Learn · <?= count($articles) ?> articles</p>
    <h1><?= e($c['title']) ?></h1>
    <p class="lead"><?= e($c['description']) ?></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="sidebar-layout">
      <aside class="sidebar"><h3>Categories</h3><ul><?php foreach ($cats as $slug => $other): ?><li><a class="<?= $slug === $cat ? 'is-active' : '' ?>" href="/learn/<?= e($slug) ?>"><?= e($other['title']) ?></a></li><?php endforeach; ?></ul><h3>Related</h3><ul><li><a href="/learn">Learn home</a></li><li><a href="/guides">Guides</a></li><li><a href="/docs">Docs</a></li></ul></aside>
      <div>
        <div class="article-list">
          <?php foreach ($articles as $slug => $a): ?>
          <a class="article-row" href="/learn/<?= e($cat) ?>/<?= e($slug) ?>"><div><h3><?= e($a['title']) ?></h3><p><?= e($a['summary']) ?></p></div><?= icon('arrow') ?></a>
          <?php endforeach; ?>
        </div>
        <div class="card card-soft mt-5"><h3>Need a practical walkthrough?</h3><p>Guides turn the concepts into steps with checkpoints and troubleshooting.</p><a class="text-link mt-3" href="/guides">Open guides <?= icon('arrow') ?></a></div>
      </div>
    </div>
  </div>
</section>
<?php
    return [
        'title' => $c['title'] . ' — Learn | Dire Key',
        'description' => $c['description'],
        'body' => ob_get_clean(),
    ];
}

function page_article(string $cat, string $slug): array
{
    $all = learn_all();
    if (!isset($all[$slug]) || $all[$slug]['category'] !== $cat) {
        return page_404();
    }
    $a = $all[$slug];
    $cats = learn_categories();
    $words = str_word_count(strip_tags(implode(' ', $a['body']) . ' ' . implode(' ', $a['takeaways'])));
    $minutes = max(3, (int)ceil($words / 180));
    $related = array_values(array_filter($a['related'], fn($r) => isset($all[$r])));
    ob_start(); ?>
<section class="article-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Learn', '/learn'], [$cats[$cat]['title'], '/learn/' . $cat], [$a['title'], null]]) ?>
    <p class="eyebrow"><?= e($cats[$cat]['title']) ?> · <?= $minutes ?> min read</p>
    <h1><?= e($a['title']) ?></h1>
    <p class="lead"><?= e($a['summary']) ?></p>
    <p class="byline"><span>By Dire Key Editorial Team</span><span>Reviewed 17 Dec 2026</span><span>Education, not financial advice</span></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="article-layout">
      <article class="article-body">
        <div class="takeaways"><h2>Key takeaways</h2><ul><?php foreach ($a['takeaways'] as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul></div>
        <h2>The short version</h2><p><?= e($a['body'][0] ?? '') ?></p>
        <h2>How it works in practice</h2><p><?= e($a['body'][1] ?? '') ?></p>
        <h2>What to watch for</h2><p><?= e($a['body'][2] ?? '') ?></p>
        <div class="mistakes"><h2>Common mistakes</h2><ul><?php foreach ($a['mistakes'] as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
        <div class="sources"><h2>Further reading</h2><ul><li>Dire Key <a href="/docs">documentation</a> for product-specific steps.</li><li><a href="/security/verification">Verification guide</a> for firmware checks.</li><li><a href="/editorial-policy">Editorial policy</a> for review and correction standards.</li></ul></div>
        <div class="callout callout-info"><div class="callout-icon"><?= icon('info') ?></div><div><strong class="callout-title">Education, not advice</strong><div class="callout-body"><p>This article explains a concept. It is not financial, legal or tax advice. Bitcoin is volatile and self-custody carries risk.</p></div></div></div>
        <div class="related-grid">
          <?php foreach ($related as $r): $ra = $all[$r]; ?><a class="related-card" href="/learn/<?= e($ra['category']) ?>/<?= e($r) ?>"><span class="badge"><?= e($cats[$ra['category']]['title']) ?></span><strong><?= e($ra['title']) ?></strong><span><?= e($ra['summary']) ?></span></a><?php endforeach; ?>
        </div>
        <?= page_feedback() ?>
      </article>
      <aside class="toc" aria-label="On this page"><h3>On this page</h3><ul><li><a href="#main">Key takeaways</a></li><li><a href="#main">The short version</a></li><li><a href="#main">How it works in practice</a></li><li><a href="#main">What to watch for</a></li><li><a href="#main">Common mistakes</a></li><li><a href="#main">Further reading</a></li></ul><p class="small muted">Need a practical guide? <a href="/guides">Open guides</a></p></aside>
    </div>
  </div>
</section>
<?php
    return [
        'title' => $a['title'] . ' — Learn | Dire Key',
        'description' => $a['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_guides_hub(): array
{
    $guides = guides_data();
    $cats = guide_categories();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Guides', null]]) ?>
    <p class="eyebrow">Guides · Step-by-step</p>
    <h1>Practical guides with checkpoints.</h1>
    <p class="lead">Set up a device, sign by QR, NFC or MicroSD, build multisig and test recovery. Each guide states the outcome, time, difficulty and limits.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="/guides/setup/d-key-7-setup">Set up D Key 7</a><a class="btn btn-outline" href="/start">Start checklist</a></div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <?php foreach ($cats as $cat => $label): $items = array_filter($guides, fn($g) => $g['category'] === $cat); if (!$items) continue; ?>
    <section class="mb-6">
      <h2><?= e($label) ?></h2>
      <div class="content-grid-3">
        <?php foreach ($items as $slug => $g): ?>
        <a class="guide-card" href="/guides/<?= e($slug) ?>"><span class="badge"><?= e($g['difficulty']) ?></span><h3><?= e($g['title']) ?></h3><p><?= e($g['summary']) ?></p><span class="guide-meta"><span><?= icon('clock') ?><?= e($g['time']) ?></span><span><?= count($g['steps']) ?> steps</span></span></a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endforeach; ?>
    <p class="small muted">Guides are tested on current firmware. Screenshots use Dire Key branding. No realistic seed words are shown.</p>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Guides — Setup, signing and multisig | Dire Key',
        'description' => 'Step-by-step Dire Key guides: device setup, QR, NFC and MicroSD signing, 2-of-3 multisig and offline seed workflows.',
        'body' => ob_get_clean(),
    ];
}

function page_guide(string $cat, string $slug): array
{
    $guides = guides_data();
    $key = $cat . '/' . $slug;
    if (!isset($guides[$key]) || $guides[$key]['category'] !== $cat) {
        return page_404();
    }
    $g = $guides[$key];
    $cats = guide_categories();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Guides', '/guides'], [$cats[$cat], '/guides'], [$g['title'], null]]) ?>
    <p class="eyebrow">Guide · <?= e($g['difficulty']) ?> · <?= e($g['time']) ?></p>
    <h1><?= e($g['title']) ?></h1>
    <p class="lead"><?= e($g['summary']) ?></p>
    <p class="byline"><span>By Dire Key Editorial Team</span><span>Reviewed 17 Dec 2026</span><span>Applies to: D Key 7, D Key 5</span></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="sidebar-layout">
      <aside class="sidebar"><a class="sidebar-back" href="/guides"><?= icon('book') ?> All guides</a><h3>By the end</h3><p class="small"><?= e($g['outcome']) ?></p><h3>Before you start</h3><ul><?php foreach ($g['prereqs'] as $p): ?><li class="small"><?= e($p) ?></li><?php endforeach; ?></ul><div class="card card-soft mt-3"><h3>Never send</h3><p class="small">Seed words, PIN, passphrase, private keys or backup files.</p></div></aside>
      <div>
        <div class="card card-soft mb-4"><div class="guide-meta"><span><?= icon('clock') ?><?= e($g['time']) ?></span><span><?= icon('check') ?><?= e($g['difficulty']) ?></span><span><?= count($g['steps']) ?> steps</span></div><h2 class="mt-3">By the end, you will have</h2><p><?= e($g['outcome']) ?></p></div>
        <div class="callout callout-danger"><div class="callout-icon"><?= icon('warning') ?></div><div><strong class="callout-title">Before you start</strong><div class="callout-body"><p>Use a private workspace. Never type a seed into a website, chat or any other device.</p></div></div></div>
        <h2>Steps</h2>
        <ol class="step-list">
          <?php foreach ($g['steps'] as $i => $s): ?><li><h3><?= e($s[0]) ?></h3><p><?= e($s[1]) ?></p><?php if (!empty($s[2])): ?><span class="step-outcome"><?= icon('check') ?>Checkpoint: <?= e($s[2]) ?></span><?php endif; ?></li><?php endforeach; ?>
        </ol>
        <h2>Troubleshooting</h2>
        <?= faq_accordion($g['trouble'], 'faq-guide-' . md5($slug)) ?>
        <h2>Next steps</h2>
        <div class="related-grid">
          <?php foreach ($g['next'] as $n): ?><a class="related-card" href="<?= e($n) ?>"><span class="badge">Next</span><strong><?= e(ucwords(str_replace(['/', '-'], ' ', trim($n, '/')))) ?></strong><span>Open the next page</span></a><?php endforeach; ?>
        </div>
        <div class="mt-5"><?= page_feedback() ?></div>
      </div>
    </div>
  </div>
</section>
<?php
    return [
        'title' => $g['title'] . ' — Guide | Dire Key',
        'description' => $g['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_support_hub(): array
{
    $cats = support_categories();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Support', null]]) ?>
    <p class="eyebrow">Support · Self-serve help</p>
    <h1>Fix it safely. Never send secrets.</h1>
    <p class="lead">Start with the task or symptom. Most problems have a short path. If you still need help, contact support with versions and steps, not seed words, PINs or passphrases.</p>
    <div class="product-cta-row"><a class="btn btn-red" href="#support-categories">Browse help</a><a class="btn btn-outline" href="/contact">Contact support</a><a class="btn" href="/faq">FAQ</a></div>
  </div>
</section>
<section class="content-section" id="support-categories">
  <div class="container">
    <?= callout('danger', 'Dire Key support will never ask for secrets', '<p>We never ask for seed words, PIN, passphrase, private keys, backup files, descriptors, xpubs or funded PSBTs. If a message asks for them, stop and report it.</p>') ?>
    <div class="content-grid-4 mb-5">
      <a class="card card-link" href="/start/first-run"><span class="badge badge-red">Quick link</span><h3 class="mt-3">First run</h3><p>Unopened box to tested wallet.</p><span class="text-link">Open checklist <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/security/status"><span class="badge badge-red">Quick link</span><h3 class="mt-3">Firmware status</h3><p>Current release and advisories.</p><span class="text-link">Read status <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="/security/migrate"><span class="badge badge-red">Quick link</span><h3 class="mt-3">Migrate a seed</h3><p>When an update is not enough.</p><span class="text-link">Open guide <?= icon('arrow') ?></span></a>
      <a class="card card-link" href="https://shop.direkey.world/"><span class="badge badge-red">Quick link</span><h3 class="mt-3">Shop</h3><p>Dire Key devices and accessories from the official storefront.</p><span class="text-link">Open the shop <?= icon('arrow') ?></span></a>
    </div>
    <div class="support-grid">
      <?php foreach ($cats as $slug => $c): ?>
      <a class="support-card" href="/support/<?= e($slug) ?>"><?= icon($c['icon']) ?><h3><?= e($c['title']) ?></h3><p><?= e($c['summary']) ?></p><span class="text-link">Open category <?= icon('arrow') ?></span></a>
      <?php endforeach; ?>
    </div>
    <div class="content-grid-2 mt-5">
      <div class="card"><h3>Contact support</h3><p>Email <a href="mailto:support@direkey.world">support@direkey.world</a> or visit the <a href="/contact">contact page</a>. First human response target: 1 business day.</p><p class="small muted">Send model, firmware version, what you expected and what happened. Never send secrets.</p></div>
      <div class="card card-soft"><h3>Security issue?</h3><p>Report vulnerabilities privately to <a href="mailto:support@direkey.world">support@direkey.world</a>. Read the <a href="/security/report">security report page</a> first. Do not post exploit details publicly.</p></div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => 'Support — Help for D Key 7 and D Key 5 | Dire Key',
        'description' => 'Dire Key support: first run, model help, backups, signing, firmware, availability and troubleshooting. Never send seed words, PIN or passphrase.',
        'body' => ob_get_clean(),
    ];
}

function page_support_category(string $cat): array
{
    $cats = support_categories();
    if (!isset($cats[$cat])) {
        return page_404();
    }
    $c = $cats[$cat];
    $details = support_details();
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Support', '/support'], [$c['title'], null]]) ?>
    <p class="eyebrow">Support · Category</p>
    <h1><?= e($c['title']) ?></h1>
    <p class="lead"><?= e($c['summary']) ?></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="sidebar-layout">
      <aside class="sidebar"><a class="sidebar-back" href="/support"><?= icon('book') ?> Support home</a><h3>Categories</h3><ul><?php foreach ($cats as $slug => $other): ?><li><a class="<?= $slug === $cat ? 'is-active' : '' ?>" href="/support/<?= e($slug) ?>"><?= e($other['title']) ?></a></li><?php endforeach; ?></ul></aside>
      <div>
        <h2>Help pages</h2>
        <div class="content-grid-2">
          <?php foreach ($c['details'] as $detailSlug): if (!isset($details[$detailSlug])) continue; $d = $details[$detailSlug]; ?>
          <a class="card card-link" href="/support/<?= e($detailSlug) ?>"><span class="badge">Applies to: <?= e($d['applies']) ?></span><h3 class="mt-3"><?= e($d['title']) ?></h3><p><?= e($d['summary']) ?></p><span class="text-link">Open help page <?= icon('arrow') ?></span></a>
          <?php endforeach; ?>
        </div>
        <h2 class="mt-5">Top questions</h2>
        <?= faq_accordion($c['faqs'], 'faq-support-' . $cat) ?>
        <h2 class="mt-5">Related</h2>
        <div class="badge-row"><?php foreach ($c['related'] as $r): ?><a class="badge" href="<?= e($r) ?>"><?= e(ucwords(str_replace(['/', '-'], ' ', trim($r, '/')))) ?></a><?php endforeach; ?></div>
        <div class="card card-soft mt-4"><h3>Still stuck?</h3><p>Contact support with the model, firmware version, what you tried and the exact error. Never send seed words, PIN, passphrase or backup files.</p><div class="product-cta-row"><a class="btn btn-red" href="/contact">Contact support</a><a class="btn btn-outline" href="/support">All categories</a></div></div>
      </div>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    return [
        'title' => $c['title'] . ' — Support | Dire Key',
        'description' => $c['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_support_detail(string $cat, string $slug): array
{
    $cats = support_categories();
    $details = support_details();
    if (!isset($cats[$cat]) || !isset($details[$slug]) || $details[$slug]['category'] !== $cat) {
        return page_404();
    }
    $d = $details[$slug];
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['Support', '/support'], [$cats[$cat]['title'], '/support/' . $cat], [$d['title'], null]]) ?>
    <p class="eyebrow">Support · <?= e($cats[$cat]['title']) ?></p>
    <h1><?= e($d['title']) ?></h1>
    <p class="lead"><?= e($d['summary']) ?></p>
    <p class="byline"><span>Applies to: <?= e($d['applies']) ?></span><span>Verified <?= e($d['verified']) ?></span></p>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="sidebar-layout">
      <aside class="sidebar"><a class="sidebar-back" href="/support/<?= e($cat) ?>"><?= icon('book') ?> <?= e($cats[$cat]['title']) ?></a><h3>This category</h3><ul><?php foreach ($cats[$cat]['details'] as $ds): if (!isset($details[$ds])) continue; ?><li><a class="<?= $ds === $slug ? 'is-active' : '' ?>" href="/support/<?= e($ds) ?>"><?= e($details[$ds]['title']) ?></a></li><?php endforeach; ?></ul><div class="card card-soft mt-3"><h3>Never send</h3><p class="small"><?= e($d['never']) ?></p></div></aside>
      <div>
        <h2>What you may be seeing</h2>
        <ul><?php foreach ($d['symptoms'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul>
        <h2>Step by step</h2>
        <ol class="step-list"><?php foreach ($d['steps'] as $s): ?><li><h3><?= e($s[0]) ?></h3><p><?= e($s[1]) ?></p></li><?php endforeach; ?></ol>
        <?= callout('warning', 'If it still fails', '<p>' . e($d['if_fails']) . '</p>') ?>
        <div class="content-grid-2 mt-4">
          <div class="card"><h3>What to send support</h3><p><?= e($d['send']) ?></p></div>
          <div class="card card-soft"><h3>What never to send</h3><p><?= e($d['never']) ?></p></div>
        </div>
        <h2 class="mt-5">Questions</h2>
        <?= faq_accordion($d['faqs'], 'faq-support-detail-' . md5($slug)) ?>
        <h2 class="mt-5">Related</h2>
        <div class="related-grid"><?php foreach ($d['related'] as $r): ?><a class="related-card" href="<?= e($r) ?>"><span class="badge">Related</span><strong><?= e(ucwords(str_replace(['/', '-'], ' ', trim($r, '/')))) ?></strong><span>Open related page</span></a><?php endforeach; ?></div>
        <div class="card card-soft mt-5"><h3>Still stuck?</h3><p>Contact support with the details above. Never send secrets.</p><div class="product-cta-row"><a class="btn btn-red" href="/contact">Contact support</a><a class="btn btn-outline" href="/support">Support home</a></div></div>
        <div class="mt-5"><?= page_feedback() ?></div>
      </div>
    </div>
  </div>
</section>
<?php
    return [
        'title' => $d['title'] . ' — Support | Dire Key',
        'description' => $d['summary'],
        'body' => ob_get_clean(),
    ];
}

function page_faq(): array
{
    $data = faq_data();
    $total = 0;
    foreach ($data as $cat) {
        $total += count($cat['items']);
    }
    ob_start(); ?>
<section class="page-hero">
  <div class="container">
    <?= breadcrumbs([['Home', '/'], ['FAQ', null]]) ?>
    <p class="eyebrow">FAQ · <?= $total ?> answers</p>
    <h1>Short answers. Deeper links.</h1>
    <p class="lead">Search by keyword or browse by category. Last reviewed 17 Dec 2026.</p>
    <div class="faq-tools">
      <label class="sr-only" for="faqSearch">Search FAQ</label>
      <input id="faqSearch" type="search" placeholder="Search FAQ: passphrase, PIN, fee, wallet…" maxlength="100" autocomplete="off">
      <button type="button" class="btn btn-outline" data-print><?= icon('print') ?> Print</button>
    </div>
    <div class="faq-cats" role="group" aria-label="FAQ categories">
      <button type="button" class="faq-cat is-active" data-cat="all">All</button>
      <?php foreach ($data as $cat => $c): ?><button type="button" class="faq-cat" data-cat="<?= e($cat) ?>"><?= e($c['title']) ?></button><?php endforeach; ?>
    </div>
  </div>
</section>
<section class="content-section">
  <div class="container">
    <div class="content-grid-2" style="align-items:start">
      <div>
        <?php foreach ($data as $cat => $c): ?>
        <section class="faq-group" data-category="<?= e($cat) ?>">
          <h2><?= e($c['title']) ?></h2>
          <div class="accordion">
            <?php foreach ($c['items'] as $i => $item): $anchor = 'faq-' . $cat . '-' . ($i + 1); ?>
            <div class="accordion-item faq-item" id="<?= e($anchor) ?>">
              <h3 class="accordion-heading"><button class="accordion-trigger" type="button" aria-expanded="false" aria-controls="<?= e($anchor) ?>-panel" id="<?= e($anchor) ?>-button"><span><?= e($item['q']) ?></span><?= icon('chevron') ?></button></h3>
              <div class="accordion-panel" id="<?= e($anchor) ?>-panel" role="region" aria-labelledby="<?= e($anchor) ?>-button" hidden><div class="accordion-content"><?= $item['a'] ?></div></div>
            </div>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endforeach; ?>
        <div class="empty-state" id="faqEmpty" hidden><h2>No matching answer</h2><p>Try a different word or clear the category filter.</p></div>
      </div>
      <aside>
        <div class="card"><h3>Still have a question?</h3><p>Contact support with your model, firmware version and the exact step. Never send seed words, PIN, passphrase or backup files.</p><div class="product-cta-row"><a class="btn btn-red" href="/contact">Contact support</a><a class="btn btn-outline" href="/support">Support home</a></div></div>
        <div class="card mt-3 card-soft"><h3>Popular guides</h3><ul><li><a href="/start/first-run">First run checklist</a></li><li><a href="/start/backup-first">Backup first</a></li><li><a href="/security/verification">Verify firmware</a></li></ul></div>
        <div class="card mt-3 card-soft"><h3>General education</h3><p>Answers about taxes or law are general education. Read the relevant policy and consult a professional.</p></div>
      </aside>
    </div>
    <div class="mt-5"><?= page_feedback() ?></div>
  </div>
</section>
<?php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [],
    ];
    foreach ($data as $c) {
        foreach ($c['items'] as $item) {
            $schema['mainEntity'][] = [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($item['a']))],
            ];
        }
    }
    return [
        'title' => 'FAQ — D Key 7, D Key 5, seed, firmware and devices | Dire Key',
        'description' => 'Answers about Dire Key devices, PIN setup, seed backup, signing, security, firmware and availability.',
        'body' => ob_get_clean(),
        'schema' => $schema,
    ];
}
