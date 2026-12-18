<?php
declare(strict_types=1);

/**
 * Forbidden-string compliance gate for Dire Key (PRD §8.2).
 * Run after building: php scripts/check_compliance.php
 * Scans source (app, shop/public, public) and the built site (dist).
 * HTML placeholder="..." attributes and CSS ::placeholder are allowed;
 * the word "placeholder" in page copy is not.
 */

$root = dirname(__DIR__);
$banned = [
    'local preview',
    'This preview',
    'placeholder',
    'PREVIEW',
    'added by release engineering',
    'does not process transactions',
    'does not send or store',
    'All sales are final',
    'no refunds',
    'Third-party report',
    'Audited Seed Generation',
    '@direkey.com',
    'data-local-form',
    'DK-RELEASE-2026-PREVIEW',
    'In stock',
    'No social accounts',
    'is not included',
    'are not included',
    'Not available on D Key 5',
    '259bb2b2',
];

$dirs = ['app', 'shop/public', 'public', 'dist'];
$exts = ['php', 'html', 'htm', 'js', 'mjs', 'json', 'xml', 'txt', 'md', 'css', 'toml'];
$hits = [];

foreach ($dirs as $dir) {
    $base = $root . DIRECTORY_SEPARATOR . $dir;
    if (!is_dir($base)) {
        continue;
    }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if (!$file->isFile()) {
            continue;
        }
        $ext = strtolower($file->getExtension());
        if (!in_array($ext, $exts, true)) {
            continue;
        }
        $rel = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
        if (str_starts_with($rel, 'public/downloads/')) {
            continue;
        }
        $lines = file($file->getPathname(), FILE_IGNORE_NEW_LINES) ?: [];
        foreach ($lines as $i => $line) {
            $check = $line;
            // Input hints are HTML syntax, not a claim.
            $check = preg_replace('/\bplaceholder\s*=\s*"[^"]*"/i', '', $check);
            $check = preg_replace('/::placeholder\b/i', '', $check);
            foreach ($banned as $needle) {
                $isCaseSensitive = in_array($needle, ['PREVIEW', 'DK-RELEASE-2026-PREVIEW'], true);
                $found = $isCaseSensitive
                    ? str_contains($check, $needle)
                    : stripos($check, $needle) !== false;
                if ($found) {
                    $hits[] = $rel . ':' . ($i + 1) . ' [' . $needle . '] ' . trim(substr($line, 0, 160));
                }
            }
        }
    }
}

if ($hits) {
    fwrite(STDERR, "Compliance check FAILED (" . count($hits) . " hits):\n");
    foreach ($hits as $hit) {
        fwrite(STDERR, "  " . $hit . "\n");
    }
    exit(1);
}

echo "Compliance check passed: 0 forbidden-string hits in app, shop/public, public and dist.\n";
