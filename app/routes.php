<?php
declare(strict_types=1);

function redirect_to(string $path, int $code = 301): never
{
    $query = $_SERVER['QUERY_STRING'] ?? '';
    $target = $path . ($query !== '' ? '?' . $query : '');
    header('Location: ' . $target, true, $code);
    exit;
}

function dispatch(string $uri): void
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (!in_array($method, ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        http_response_code(405);
        render_page([
            'title' => 'Method not allowed | Dire Key',
            'description' => 'This route accepts GET requests only.',
            'body' => '<section class="not-found"><div class="container"><p class="eyebrow">405</p><h1>Method not allowed.</h1><p>This site is a read-only product and documentation site. Use a link or the search page.</p><a class="btn btn-red" href="/">Go to home</a></div></section>',
        ]);
        return;
    }

    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    $query = [];
    parse_str((string)parse_url($uri, PHP_URL_QUERY), $query);

    // Normalize duplicate slashes and trailing slash.
    $clean = '/' . trim(preg_replace('#/+#', '/', $path), '/');
    if ($path !== '/' && $clean !== $path) {
        redirect_to($clean);
    }

    // Special static endpoints.
    if ($clean === '/sitemap.xml') {
        send_sitemap();
        return;
    }
    if ($clean === '/status.json' || $clean === '/security/status.json') {
        send_status_json();
        return;
    }
    if ($clean === '/.well-known/security.txt' || $clean === '/security.txt') {
        send_security_txt();
        return;
    }
    if ($clean === '/robots.txt') {
        send_robots();
        return;
    }
    if ($clean === '/assets/search-index.json') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(search_records(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return;
    }

    // Legacy redirects.
    $redirects = [
        '/mk5' => '/d-key-5',
        '/q' => '/d-key-7',
        '/mk4' => '/d-key-5',
        '/products' => '/compare',
        '/store' => 'https://shop.direkey.world/',
        '/partners' => '/official-links',
        '/privacy' => '/legal/privacy-policy',
        '/terms' => '/legal/product-terms',
        '/terms-of-use' => '/legal/terms-of-use',
        '/responsible-disclosure' => '/legal/responsible-disclosure',
        '/historical-disclosures' => '/security/disclosures',
        '/security/audits' => '/security/audit-report',
        '/about-pushtx' => '/features/nfc-push-tx',
        '/anti-phishing-words' => '/features/anti-phishing-words',
        '/ccc-feature' => '/features/co-signing',
        '/duress-pin' => '/features/trick-pins',
        '/start/q-vs-mk5' => '/start/choose-model',
        '/start/d-key-7-vs-d-key-5' => '/start/choose-model',
        '/start/no-app-lock-in' => '/start/wallet-software',
        '/docs/compatible-wallets' => '/wallet',
        '/docs/downloads' => '/downloads',
        '/docs/recovery-cards' => '/docs',
        '/docs/clone-coldcard' => '/docs/clone-dire-key',
        '/docs/coldcard-cosigning' => '/docs/dire-key-cosigning',
        '/docs/coldcard-mk4' => '/docs/legacy-hardware',
        '/docs/coldcard-mk5' => '/docs/d-key-5',
        '/docs/coldcard-q' => '/docs/d-key-7',
        '/docs/learn' => '/docs/feature-guides',
        '/docs/q-quick' => '/docs/d-key-7-quick',
        '/guides/advanced/coldcard-multisig-setup' => '/guides/advanced/dire-key-multisig-setup',
        '/guides/secure-trezor-with-coldcard' => '/guides/wallets/secure-trezor-with-dire-key',
        '/guides/setup/coldcard-mk5-setup' => '/guides/setup/d-key-5-setup',
        '/guides/setup/coldcard-q-setup' => '/guides/setup/d-key-7-setup',
        '/guides/using-coldcard/coldcard-microsd-signing' => '/guides/using-dire-key/microsd-signing',
        '/guides/using-coldcard/coldcard-nfc-signing' => '/guides/using-dire-key/nfc-signing',
        '/guides/using-coldcard/coldcard-qr-signing' => '/guides/using-dire-key/qr-signing',
        '/guides/wallets/coldcard-sparrow-wallet-setup' => '/guides/wallets/dire-key-sparrow-wallet-setup',
        '/guides/wallets/secure-keystone-with-coldcard' => '/guides/wallets/secure-keystone-with-dire-key',
        '/guides/wallets/secure-ledger-with-coldcard' => '/guides/wallets/secure-ledger-with-dire-key',
        '/guides/wallets/secure-seedsigner-with-coldcard' => '/guides/wallets/secure-seedsigner-with-dire-key',
        '/guides/wallets/secure-tangem-with-coldcard' => '/guides/wallets/secure-tangem-with-dire-key',
        '/support/getting-started/start-with-coldcard' => '/support/getting-started/start-with-dire-key',
        '/support/troubleshooting/troubleshoot-coldcard' => '/support/troubleshooting/troubleshoot-dire-key',
        '/compare/coldcard-q-vs-mk5' => '/compare/d-key-7-vs-d-key-5',
        '/compare/why-coldcard-goes-beyond-signing' => '/compare/why-dire-key-goes-beyond-signing',
        '/compare/coldcard-vs-bitbox02' => '/compare/dire-key-vs-bitbox02',
        '/compare/coldcard-vs-bitkey' => '/compare/dire-key-vs-bitkey',
        '/compare/coldcard-vs-keystone-3-pro' => '/compare/dire-key-vs-keystone-3-pro',
        '/compare/coldcard-vs-ledger-flex' => '/compare/dire-key-vs-ledger-flex',
        '/compare/coldcard-vs-ledger-nano-x' => '/compare/dire-key-vs-ledger-nano-x',
        '/compare/coldcard-vs-tangem' => '/compare/dire-key-vs-tangem',
        '/compare/coldcard-vs-trezor-safe-7' => '/compare/dire-key-vs-trezor-safe-7',
        '/resources/accessibility' => '/accessibility',
        '/resources/accessibility/website-accessibility' => '/accessibility',
        '/resources/security' => '/security',
        '/resources/security/coldcard-security-and-verification' => '/security',
        '/resources/security/how-to-evaluate-a-bitcoin-hardware-wallet-after-a-security-incident' => '/security/how-to-evaluate',
        '/resources/security/report-a-security-issue' => '/security/report',
        '/support/orders' => '/support/delivery',
        '/support/orders/orders-and-shipping' => '/support/delivery/availability-and-support',
        '/legal/terms-of-sale' => '/legal/product-terms',
        '/legal/privacy' => '/legal/privacy-policy',
        '/legal/terms' => '/legal/terms-of-use',
        '/legal/cookies' => '/legal/cookie-policy',
        '/legal/delivery' => '/legal/delivery-policy',
        '/legal/returns' => '/legal/returns-refunds',
        '/legal/disclosure' => '/legal/responsible-disclosure',
        '/newsletter' => '/contact',
        '/wallet' => '/',
        '/start/wallet-software' => '/start',
        '/start/no-app-lock-in' => '/start',
        '/support/software' => '/support',
        '/support/software/wallet-software' => '/support',
        '/docs/compatible-wallets' => '/start',
        '/docs/wallet-software' => '/docs',
        '/guides/getting-started/bitcoin-self-custody-guide' => '/guides',
        '/learn/bitcoin-basics' => '/learn',
        '/learn/how-bitcoin-works' => '/learn',
        '/learn/bitcoin-privacy' => '/learn',
        '/learn/advanced-concepts' => '/learn',
        '/learn/self-custody/bitcoin-exchange-failures' => '/learn',
        '/learn/self-custody/bitcoin-custody-options' => '/learn',
        '/learn/self-custody/risks-of-holding-cash-in-a-bank' => '/learn',
        '/learn/hardware-wallets/hot-wallet-vs-cold-wallet' => '/learn',
        '/learn/hardware-wallets/bitcoin-software-wallet' => '/learn',
        '/learn/hardware-wallets/collaborative-custody-bitcoin' => '/learn',
    ];
    if (isset($redirects[$clean])) {
        redirect_to($redirects[$clean]);
    }
    if (str_starts_with($clean, '/wallet/')) {
        redirect_to('/');
    }
    if (str_starts_with($clean, '/guides/wallets/')) {
        redirect_to('/guides');
    }

    // AJAX search for the header overlay.
    if ($clean === '/search' && isset($query['ajax'])) {
        header('Content-Type: application/json; charset=utf-8');
        $q = trim((string)($query['q'] ?? ''));
        $results = array_map(fn($r) => [
            'title' => $r['title'],
            'url' => $r['url'],
            'type' => $r['type'],
            'summary' => $r['summary'],
        ], search_query($q, ''));
        echo json_encode(['query' => $q, 'results' => $results], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return;
    }

    // Exact routes.
    $exact = [
        '/' => fn() => page_home(),
        '/d-key-7' => fn() => page_product('d-key-7'),
        '/d-key-5' => fn() => page_product('d-key-5'),
        '/accessories' => fn() => page_accessories_hub(),
        '/features' => fn() => page_features_hub(),
        '/compare' => fn() => page_compare_hub(),
        '/start' => fn() => page_start_hub(),
        '/security' => fn() => page_security_overview(),
        '/security/status' => fn() => page_security_status(),
        '/downloads' => fn() => page_download('home'),
        '/docs' => fn() => page_docs_hub(),
        '/learn' => fn() => page_learn_hub(),
        '/guides' => fn() => page_guides_hub(),
        '/support' => fn() => page_support_hub(),
        '/faq' => fn() => page_faq(),
        '/about' => fn() => page_company('about'),
        '/careers' => fn() => page_careers(),
        '/media-kit' => fn() => page_media_kit(),
        '/opresearch' => fn() => page_opresearch(),
        '/contact' => fn() => page_contact(),
        '/official-links' => fn() => page_official_links(),
        '/editorial-policy' => fn() => page_company('editorial-policy'),
        '/accessibility' => fn() => page_company('accessibility'),
        '/resources' => fn() => page_resources(),
        '/availability' => fn() => page_availability(),
        '/blog' => fn() => page_blog_hub(),
        '/legal' => fn() => page_legal_hub(),
        '/search' => fn() => page_search(),
    ];
    if (isset($exact[$clean])) {
        render_page($exact[$clean]());
        return;
    }

    // Dynamic routes.
    $routes = [
        '#^/docs/([a-z0-9_/-]+)$#' => fn($m) => page_doc($m[1]),
        '#^/learn/([a-z0-9-]+)$#' => fn($m) => page_learn_category($m[1]),
        '#^/learn/([a-z0-9-]+)/([a-z0-9-]+)$#' => fn($m) => page_article($m[1], $m[2]),
        '#^/guides/([a-z0-9-]+)/([a-z0-9-]+)$#' => fn($m) => page_guide($m[1], $m[2]),
        '#^/features/([a-z0-9-]+)$#' => fn($m) => page_feature($m[1]),
        '#^/accessories/([a-z0-9-]+)$#' => fn($m) => page_accessory($m[1]),
        '#^/compare/([a-z0-9-]+)$#' => function ($m) {
            $slug = $m[1];
            if (str_starts_with($slug, 'dire-key-vs-')) {
                $slug = substr($slug, strlen('dire-key-vs-'));
            }
            return page_compare_detail($slug);
        },
        '#^/start/([a-z0-9-]+)$#' => fn($m) => page_start($m[1]),
        '#^/security/([a-z0-9-]+)$#' => fn($m) => page_security($m[1]),
        '#^/downloads/([a-z0-9-]+)$#' => fn($m) => page_download($m[1]),
        '#^/support/([a-z0-9-]+)$#' => fn($m) => page_support_category($m[1]),
        '#^/support/([a-z0-9-]+)/([a-z0-9-]+)$#' => fn($m) => page_support_detail($m[1], $m[1] . '/' . $m[2]),
        '#^/blog/([a-z0-9-]+)$#' => fn($m) => page_blog_post($m[1]),
        '#^/careers/([a-z0-9-]+)$#' => fn($m) => page_career($m[1]),
        '#^/legal/([a-z0-9-]+)$#' => fn($m) => page_legal($m[1]),
    ];

    foreach ($routes as $pattern => $handler) {
        if (preg_match($pattern, $clean, $m)) {
            render_page($handler($m));
            return;
        }
    }

    render_page(page_404());
}
