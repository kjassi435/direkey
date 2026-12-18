<?php
declare(strict_types=1);

/**
 * Build a static copy of the site for Cloudflare Pages.
 *
 * Usage: php scripts/export_static.php [public-base-url] [local-origin]
 */
require dirname(__DIR__) . '/app/bootstrap.php';

$base = rtrim($argv[1] ?? 'https://direkey.world', '/');
$origin = rtrim($argv[2] ?? 'http://127.0.0.1:8080', '/');
$dist = ROOT_DIR . '/dist';
$brand = 'https://direkey.world';

function rrmdir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    foreach (scandir($dir) ?: [] as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . '/' . $item;
        if (is_dir($path) && !is_link($path)) {
            rrmdir($path);
        } else {
            unlink($path);
        }
    }
    rmdir($dir);
}

function copy_tree(string $src, string $dst): void
{
    if (!is_dir($dst) && !mkdir($dst, 0777, true) && !is_dir($dst)) {
        throw new RuntimeException('Cannot create directory: ' . $dst);
    }
    foreach (scandir($src) ?: [] as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $from = $src . '/' . $item;
        $to = $dst . '/' . $item;
        if (is_dir($from)) {
            copy_tree($from, $to);
        } else {
            copy($from, $to);
        }
    }
}

function fetch_url(string $url): array
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 30,
            'ignore_errors' => true,
            'header' => "User-Agent: DireKeyStaticExport/1.0\r\n",
        ],
    ]);
    $body = @file_get_contents($url, false, $context);
    $status = 0;
    foreach ($http_response_header ?? [] as $header) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $m)) {
            $status = (int)$m[1];
        }
    }
    return [$status, $body === false ? '' : $body];
}

function write_asset(string $path, string $contents): void
{
    $dir = dirname($path);
    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
        throw new RuntimeException('Cannot create directory: ' . $dir);
    }
    if (file_put_contents($path, $contents) === false) {
        throw new RuntimeException('Cannot write file: ' . $path);
    }
}

rrmdir($dist);
mkdir($dist, 0777, true);
copy_tree(PUBLIC_DIR . '/assets', $dist . '/assets');
if (is_dir(PUBLIC_DIR . '/downloads')) {
    copy_tree(PUBLIC_DIR . '/downloads', $dist . '/downloads');
}
if (is_file(PUBLIC_DIR . '/_headers')) {
    copy(PUBLIC_DIR . '/_headers', $dist . '/_headers');
}

$rewrite = static function (string $html) use ($brand, $base): string {
    return str_replace($brand, $base, $html);
};

$pages = 0;
$errors = [];
foreach (sitemap_urls() as $path) {
    [$status, $body] = fetch_url($origin . $path);
    if ($status !== 200 || trim($body) === '') {
        $errors[] = $path . ' returned HTTP ' . $status;
        continue;
    }
    if (preg_match('/<(b|br)\s*\/?>?\s*(Warning|Notice|Deprecated|Fatal error):/i', $body)) {
        $errors[] = $path . ' contains a PHP error message';
        continue;
    }
    $relative = $path === '/' ? 'index.html' : ltrim($path, '/') . '.html';
    write_asset($dist . '/' . $relative, $rewrite($body));
    $pages++;
}

$specials = [
    '/sitemap.xml' => 'sitemap.xml',
    '/robots.txt' => 'robots.txt',
    '/status.json' => 'status.json',
    '/security/status.json' => 'security/status.json',
    '/.well-known/security.txt' => '.well-known/security.txt',
    '/security.txt' => 'security.txt',
];
foreach ($specials as $route => $file) {
    [$status, $body] = fetch_url($origin . $route);
    if ($status !== 200 || trim($body) === '') {
        $errors[] = $route . ' returned HTTP ' . $status;
        continue;
    }
    write_asset($dist . '/' . $file, $rewrite($body));
}

[$status404, $body404] = fetch_url($origin . '/404');
if (in_array($status404, [200, 404], true) && trim($body404) !== '') {
    write_asset($dist . '/404.html', $rewrite($body404));
} else {
    $errors[] = '/404 returned HTTP ' . $status404;
}

$searchIndex = search_records();
write_asset(
    $dist . '/assets/search-index.json',
    json_encode($searchIndex, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
);

$redirects = [
    '/mk5' => '/d-key-5',
    '/q' => '/d-key-7',
    '/mk4' => '/d-key-5',
    '/products' => '/compare',
    '/shop' => '/availability',
    '/store' => '/availability',
    '/cart' => '/availability',
    '/checkout' => '/availability',
    '/partners' => '/official-links',
    '/privacy' => '/legal/privacy-policy',
    '/terms' => '/legal/product-terms',
    '/terms-of-use' => '/legal/terms-of-use',
    '/responsible-disclosure' => '/legal/responsible-disclosure',
    '/historical-disclosures' => '/security/disclosures',
    '/about-pushtx' => '/features/nfc-push-tx',
    '/anti-phishing-words' => '/features/anti-phishing-words',
    '/ccc-feature' => '/features/co-signing',
    '/duress-pin' => '/features/trick-pins',
    '/start/q-vs-mk5' => '/start/choose-model',
    '/start/d-key-7-vs-d-key-5' => '/start/choose-model',
    '/start/no-app-lock-in' => '/start',
    '/start/wallet-software' => '/start',
    '/docs/compatible-wallets' => '/start',
    '/docs/wallet-software' => '/docs',
    '/wallet' => '/',
    '/wallet/*' => '/',
    '/support/software' => '/support',
    '/support/software/*' => '/support',
    '/guides/wallets/*' => '/guides',
    '/guides/getting-started/bitcoin-self-custody-guide' => '/guides',
    '/guides/advanced/dire-key-multisig-setup' => '/guides',
    '/learn/bitcoin-basics' => '/learn',
    '/learn/bitcoin-basics/*' => '/learn',
    '/learn/how-bitcoin-works' => '/learn',
    '/learn/how-bitcoin-works/*' => '/learn',
    '/learn/bitcoin-privacy' => '/learn',
    '/learn/bitcoin-privacy/*' => '/learn',
    '/learn/advanced-concepts' => '/learn',
    '/learn/advanced-concepts/*' => '/learn',
    '/learn/self-custody/bitcoin-exchange-failures' => '/learn',
    '/learn/self-custody/bitcoin-custody-options' => '/learn',
    '/learn/self-custody/risks-of-holding-cash-in-a-bank' => '/learn',
    '/learn/hardware-wallets/hot-wallet-vs-cold-wallet' => '/learn',
    '/learn/hardware-wallets/bitcoin-software-wallet' => '/learn',
    '/learn/hardware-wallets/collaborative-custody-bitcoin' => '/learn',
    '/docs/descriptor_export' => '/docs',
    '/docs/bitcoin-core-2of2desc' => '/docs',
    '/docs/paper-wallets' => '/docs',
    '/docs/wif-store' => '/docs',
    '/docs/bsms' => '/docs',
    '/docs/sssp' => '/docs',
    '/docs/cli' => '/docs',
    '/docs/hsm/cli' => '/docs',
    '/docs/community-guides' => '/docs',
    '/docs/how-to-videos' => '/docs',
    '/docs/downloads' => '/downloads',
    '/docs/recovery-cards' => '/docs',
    '/newsletter' => '/contact',
    '/docs/clone-coldcard' => '/docs/clone-dire-key',
    '/docs/coldcard-cosigning' => '/docs/dire-key-cosigning',
    '/docs/coldcard-mk4' => '/docs/legacy-hardware',
    '/docs/coldcard-mk5' => '/docs/d-key-5',
    '/docs/coldcard-q' => '/docs/d-key-7',
    '/docs/learn' => '/docs/feature-guides',
    '/docs/q-quick' => '/docs/d-key-7-quick',
    '/guides/advanced/coldcard-multisig-setup' => '/guides',
    '/guides/secure-trezor-with-coldcard' => '/guides',
    '/guides/setup/coldcard-mk5-setup' => '/guides/setup/d-key-5-setup',
    '/guides/setup/coldcard-q-setup' => '/guides/setup/d-key-7-setup',
    '/guides/using-coldcard/coldcard-microsd-signing' => '/guides/using-dire-key/microsd-signing',
    '/guides/using-coldcard/coldcard-nfc-signing' => '/guides/using-dire-key/nfc-signing',
    '/guides/using-coldcard/coldcard-qr-signing' => '/guides/using-dire-key/qr-signing',
    '/guides/wallets/coldcard-sparrow-wallet-setup' => '/guides',
    '/guides/wallets/secure-keystone-with-coldcard' => '/guides',
    '/guides/wallets/secure-ledger-with-coldcard' => '/guides',
    '/guides/wallets/secure-seedsigner-with-coldcard' => '/guides',
    '/guides/wallets/secure-tangem-with-coldcard' => '/guides',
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
    '/security.txt' => '/.well-known/security.txt',
    '/security/audits' => '/security/audit-report',
];
$lines = [];
foreach ($redirects as $from => $to) {
    $lines[] = $from . ' ' . $to . ' 301';
}
write_asset($dist . '/_redirects', implode("\n", $lines) . "\n");

$fileCount = 0;
$bytes = 0;
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dist, FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
    if ($file->isFile()) {
        $fileCount++;
        $bytes += $file->getSize();
    }
}

if ($errors) {
    fwrite(STDERR, "Export finished with errors:\n - " . implode("\n - ", $errors) . "\n");
    exit(1);
}

echo 'Static export complete: ' . $pages . ' pages, ' . count($searchIndex) . ' search records, ' . $fileCount . ' files, ' . round($bytes / 1048576, 2) . " MB\n";
echo 'Base URL: ' . $base . "\n";
echo 'Output: ' . $dist . "\n";
