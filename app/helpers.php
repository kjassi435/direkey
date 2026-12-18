<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    if (preg_match('~^(https?:|mailto:|tel:|#)~', $path)) {
        return $path;
    }
    $path = '/' . ltrim($path, '/');
    return $path === '/' ? '/' : rtrim($path, '/');
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = PUBLIC_DIR . '/' . $path;
    $version = is_file($file) ? (string)filemtime($file) : '1';
    return '/' . $path . '?v=' . $version;
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = '/' . trim($path, '/');
    return $path === '/' ? '/' : $path;
}

function is_active(string $prefix): bool
{
    $path = current_path();
    if ($prefix === '/') {
        return $path === '/';
    }
    return $path === $prefix || str_starts_with($path, $prefix . '/');
}

function icon(string $name, string $class = ''): string
{
    $paths = [
        'shield' => '<path d="M12 3l7 3v6c0 4.2-3 7.4-7 9-4-1.6-7-4.8-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
        'lock' => '<rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/><path d="M12 14v2"/>',
        'code' => '<path d="M8 8l-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"/>',
        'app' => '<rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M10 18h4"/>',
        'key' => '<circle cx="8" cy="15" r="4"/><path d="M11 12l8-8M16 7l2 2M14 9l2 2"/>',
        'usb' => '<path d="M12 21V5"/><path d="M12 5l-3 3M12 5l3 3"/><circle cx="12" cy="21" r="1.5"/><path d="M5 14l3-3M19 14l-3-3"/>',
        'sd' => '<path d="M7 3h8l3 3v15H7z"/><path d="M10 3v5M13 3v5M16 3v5"/>',
        'nfc' => '<path d="M7 8a7 7 0 010 8M10 6a10 10 0 010 12M13 4a13 13 0 010 16"/><circle cx="4" cy="12" r="1"/>',
        'qr' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM20 14v3M14 20h6"/>',
        'disk' => '<rect x="4" y="5" width="16" height="14" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M8 17h.01M16 7h.01"/>',
        'eye' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'check' => '<path d="M4 12l5 5L20 6"/>',
        'arrow' => '<path d="M4 12h16M14 6l6 6-6 6"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'warning' => '<path d="M12 3l10 18H2L12 3z"/><path d="M12 9v5M12 17h.01"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7h.01"/>',
        'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 20h16"/>',
        'book' => '<path d="M4 5a2 2 0 012-2h13v18H6a2 2 0 01-2-2V5z"/><path d="M8 7h7M8 11h7"/>',
        'wallet' => '<rect x="3" y="6" width="18" height="14" rx="2"/><path d="M3 10h18M16 15h2"/>',
        'support' => '<circle cx="12" cy="12" r="9"/><path d="M9 10a3 3 0 116 0c0 2-3 2-3 4M12 17h.01"/>',
        'compare' => '<path d="M4 5h7v14H4zM13 5h7v14h-7z"/><path d="M7 9h1M16 9h1"/>',
        'chip' => '<rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
        'battery' => '<rect x="3" y="7" width="16" height="10" rx="2"/><path d="M21 10v4M7 10v4M11 10v4"/>',
        'keyboard' => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M6 9h.01M10 9h.01M14 9h.01M18 9h.01M6 13h.01M10 13h.01M14 13h.01M18 13h.01M7 16h10"/>',
        'screen' => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>',
        'camera' => '<rect x="3" y="6" width="18" height="14" rx="2"/><circle cx="12" cy="13" r="4"/><path d="M8 6l1.5-2h5L16 6"/>',
        'note' => '<path d="M6 3h9l4 4v14H6z"/><path d="M15 3v4h4M9 12h6M9 16h6"/>',
        'teleport' => '<path d="M4 8h12M12 4l4 4-4 4M20 16H8M12 12l-4 4 4 4"/>',
        'seed' => '<path d="M12 21c-4-3-7-6-7-11a7 7 0 0114 0c0 5-3 8-7 11z"/><path d="M12 8v6M9 11h6"/>',
        'brick' => '<path d="M3 6h18v12H3zM3 12h18M9 6v6M15 6v6M6 12v6M12 12v6M18 12v6"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'pin' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h.01M12 8h.01M16 8h.01M8 12h.01M12 12h.01M16 12h.01M8 16h.01M12 16h.01M16 16h.01"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M4 7l8 6 8-6"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9M10 6H5v13h13v-5"/>',
        'copy' => '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2h2"/>',
        'print' => '<path d="M6 9V3h12v6M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="7"/>',
        'play' => '<path d="M8 5l11 7-11 7V5z"/>',
        'chevron' => '<path d="M6 9l6 6 6-6"/>',
        'filter' => '<path d="M4 6h16M7 12h10M10 18h4"/>',
        'spark' => '<path d="M12 2l2.5 7.5L22 12l-7.5 2.5L12 22l-2.5-7.5L2 12l7.5-2.5L12 2z"/>',
        'chip2' => '<rect x="4" y="4" width="16" height="16" rx="3"/><rect x="8" y="8" width="8" height="8" rx="1"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M1 9h3M1 15h3M20 9h3M20 15h3"/>',
    ];
    $body = $paths[$name] ?? $paths['info'];
    return '<svg class="icon ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $body . '</svg>';
}

function badge(string $text, string $type = 'neutral'): string
{
    return '<span class="badge badge-' . e($type) . '">' . e($text) . '</span>';
}

function callout(string $type, string $title, string $html): string
{
    $icon = $type === 'danger' || $type === 'warning' ? 'warning' : ($type === 'success' ? 'check' : 'info');
    return '<div class="callout callout-' . e($type) . '" role="' . ($type === 'danger' ? 'alert' : 'note') . '">'
        . '<div class="callout-icon">' . icon($icon) . '</div>'
        . '<div><strong class="callout-title">' . e($title) . '</strong><div class="callout-body">' . $html . '</div></div></div>';
}

function breadcrumbs(array $items): string
{
    $html = '<nav class="breadcrumbs" aria-label="Breadcrumb"><ol>';
    $last = count($items) - 1;
    foreach ($items as $i => [$label, $href]) {
        if ($i === $last || $href === null) {
            $html .= '<li aria-current="page">' . e($label) . '</li>';
        } else {
            $html .= '<li><a href="' . e(url($href)) . '">' . e($label) . '</a></li>';
        }
    }
    return $html . '</ol></nav>';
}

function section_head(string $eyebrow, string $title, string $lead = '', string $align = 'center'): string
{
    return '<div class="section-head section-head-' . e($align) . '">'
        . ($eyebrow !== '' ? '<p class="eyebrow">' . e($eyebrow) . '</p>' : '')
        . '<h2>' . $title . '</h2>'
        . ($lead !== '' ? '<p class="lead">' . e($lead) . '</p>' : '')
        . '</div>';
}

function faq_accordion(array $items, string $id = 'faq'): string
{
    $html = '<div class="accordion" data-accordion id="' . e($id) . '">';
    foreach ($items as $i => $item) {
        $q = $item['q'] ?? $item[0];
        $a = $item['a'] ?? $item[1];
        $anchor = $item['id'] ?? ($id . '-' . ($i + 1));
        $html .= '<div class="accordion-item" id="' . e($anchor) . '">'
            . '<h3 class="accordion-heading"><button class="accordion-trigger" type="button" aria-expanded="false" aria-controls="' . e($anchor) . '-panel" id="' . e($anchor) . '-button">'
            . '<span>' . e($q) . '</span>' . icon('chevron') . '</button></h3>'
            . '<div class="accordion-panel" id="' . e($anchor) . '-panel" role="region" aria-labelledby="' . e($anchor) . '-button" hidden><div class="accordion-content">' . $a . '</div></div>'
            . '</div>';
    }
    return $html . '</div>';
}

function page_feedback(): string
{
    return '<div class="page-feedback" data-feedback><p><strong>Was this page helpful?</strong></p><div class="feedback-actions"><button type="button" class="btn btn-small btn-outline" data-feedback-yes>Yes</button><button type="button" class="btn btn-small btn-outline" data-feedback-no>No</button></div><p class="feedback-note" hidden>Thank you. Your answer helps us improve this page.</p></div>';
}

function byline(string $applies = 'D Key 7, D Key 5', string $updated = '17 Dec 2026'): string
{
    return '<p class="byline"><span>By Dire Key Editorial Team</span><span>Reviewed ' . e($updated) . '</span><span>Applies to: ' . e($applies) . '</span></p>';
}

function product_image(string $slug, string $alt, string $class = '', string $loading = 'lazy'): string
{
    return '<img src="' . e(asset('assets/images/' . $slug . '.webp')) . '" alt="' . e($alt) . '" class="' . e($class) . '" loading="' . e($loading) . '" decoding="async" width="1200" height="900">';
}

function shop_url(string $path = '/'): string
{
    static $shopBase = null;
    if ($shopBase === null) {
        $cfg = site_config();
        $shopBase = isset($cfg['shop_url']) ? $cfg['shop_url'] : '/shop/public';
    }
    $shopBase = rtrim($shopBase, '/');
    $path = ltrim($path, '/');
    return $shopBase . '/' . $path;
}

function release_hash(string $relative): string
{
    $file = PUBLIC_DIR . '/' . ltrim($relative, '/');
    return is_file($file) ? hash_file('sha256', $file) : str_repeat('0', 64);
}

function release_size(string $relative): string
{
    $file = PUBLIC_DIR . '/' . ltrim($relative, '/');
    if (!is_file($file)) {
        return 'Pending';
    }
    $bytes = filesize($file);
    return $bytes >= 1024 ? number_format($bytes / 1024, 1) . ' KB' : $bytes . ' B';
}

function release_key_fingerprint(): string
{
    $file = PUBLIC_DIR . '/downloads/files/direkey-release-key.pub.pem';
    return is_file($file) ? hash_file('sha256', $file) : '';
}

function release_source_url(): string
{
    return 'https://github.com/kjassi435/direkey-firmware';
}

function release_meta(): array
{
    static $meta = null;
    if ($meta === null) {
        $file = PUBLIC_DIR . '/downloads/files/release-meta.json';
        $meta = is_file($file) ? (json_decode((string)file_get_contents($file), true) ?: []) : [];
    }
    return $meta;
}

function json_ld(array $data): string
{
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
}

function ld_organization_schema(): array
{
    $base = rtrim(site_config()['base_url'], '/');
    return [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Dire Key',
        'legalName' => 'MN Electronics',
        'url' => $base . '/',
        'email' => 'support@direkey.world',
        'telephone' => '+1-425-258-9193',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '3826 Smith Ave',
            'addressLocality' => 'Everett',
            'addressRegion' => 'WA',
            'postalCode' => '98201',
            'addressCountry' => 'US',
        ],
    ];
}

function ld_breadcrumb_schema(array $page): ?array
{
    $path = trim(current_path(), '/');
    if ($path === '' || $path === 'search') {
        return null;
    }
    $base = rtrim(site_config()['base_url'], '/');
    $segments = explode('/', $path);
    $labels = [
        'docs' => 'Docs', 'learn' => 'Learn', 'guides' => 'Guides', 'support' => 'Support',
        'security' => 'Security', 'legal' => 'Legal', 'features' => 'Features',
        'accessories' => 'Accessories', 'compare' => 'Compare', 'start' => 'Start',
        'blog' => 'Blog', 'careers' => 'Careers', 'hsm' => 'HSM', 'faq' => 'FAQ',
        'opresearch' => 'Open research', 'media-kit' => 'Media kit',
        'official-links' => 'Official links', 'editorial-policy' => 'Editorial policy',
        'about' => 'About', 'contact' => 'Contact', 'accessibility' => 'Accessibility',
        'resources' => 'Resources', 'availability' => 'Availability',
        'd-key-7' => 'D Key 7', 'd-key-5' => 'D Key 5',
    ];
    $items = [[
        '@type' => 'ListItem',
        'position' => 1,
        'name' => 'Home',
        'item' => $base . '/',
    ]];
    $url = $base;
    $last = count($segments) - 1;
    foreach ($segments as $i => $seg) {
        $url .= '/' . $seg;
        if ($i === $last) {
            $name = (string)($page['title'] ?? $seg);
            $name = preg_replace('/\s*\|\s*Dire Key$/i', '', $name) ?? $name;
            $parts = preg_split('/\s+—\s+/u', $name) ?: [$name];
            $name = trim($parts[0]);
        } else {
            $name = $labels[$seg] ?? ucwords(str_replace('-', ' ', $seg));
        }
        $items[] = [
            '@type' => 'ListItem',
            'position' => $i + 2,
            'name' => $name,
            'item' => $url,
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}

function render_page(array $page): void
{
    $GLOBALS['page'] = $page;
    require APP_DIR . '/templates/layout.php';
}
