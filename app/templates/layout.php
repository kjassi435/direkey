<?php
/** @var array $page */
$site = site_config();
$title = $page['title'] ?? $site['name'];
$description = $page['description'] ?? $site['description'];
$canonical = $page['canonical'] ?? (rtrim($site['base_url'], '/') . current_path());
$bodyClass = $page['body_class'] ?? '';
$schema = $page['schema'] ?? null;
$organizationSchema = ld_organization_schema();
$breadcrumbSchema = ld_breadcrumb_schema($page);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Dire Key">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:image" content="<?= e(rtrim($site['base_url'], '/') . '/assets/images/d-key-7.webp') ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="#ffffff">
  <link rel="icon" href="<?= e(asset('assets/images/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preload" href="<?= e(asset('assets/fonts/archivo-500.ttf')) ?>" as="font" type="font/ttf" crossorigin>
  <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
  <?php if ($schema): ?><?= json_ld($schema) ?><?php endif; ?>
  <?= json_ld($organizationSchema) ?>
  <?php if ($breadcrumbSchema): ?><?= json_ld($breadcrumbSchema) ?><?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>">
  <a class="skip-link" href="#main">Skip to main content</a>
  <?php require APP_DIR . '/templates/header.php'; ?>
  <main id="main" tabindex="-1">
    <?= $page['body'] ?? '' ?>
  </main>
  <?php require APP_DIR . '/templates/footer.php'; ?>
  <div class="cookie-banner" id="cookieBanner" role="dialog" aria-label="Cookie preferences" aria-live="polite" hidden>
    <div class="cookie-inner">
      <div>
        <strong>Cookies on Dire Key</strong>
        <p>We use essential storage to run this site. Optional analytics and advertising stay off until you allow them. <a href="/legal/cookie-policy">Read the cookie policy</a>.</p>
      </div>
      <div class="cookie-actions">
        <button type="button" class="btn btn-small btn-outline" data-cookie="reject">Reject all non-essential</button>
        <button type="button" class="btn btn-small btn-outline" data-cookie="customize" aria-expanded="false" aria-controls="cookieCustomize">Customize</button>
        <button type="button" class="btn btn-small btn-outline" data-cookie="accept">Accept all</button>
      </div>
      <div class="cookie-customize" id="cookieCustomize" hidden>
        <label><input type="checkbox" data-cookie-toggle="analytics"> Analytics</label>
        <label><input type="checkbox" data-cookie-toggle="advertising"> Advertising and remarketing</label>
        <button type="button" class="btn btn-small btn-red" data-cookie="save">Save choices</button>
        <p class="small muted">No analytics or advertising tags are active on this site today. Your choices apply if we add them. Essential storage is always on.</p>
      </div>
    </div>
  </div>
  <script src="<?= e(asset('assets/js/site.js')) ?>" defer></script>
</body>
</html>
