<?php
declare(strict_types=1);

/**
 * Smoke test: every page renders, emits no PHP warnings, has one h1 and a valid
 * title, links only to pages that exist, and the catalog is internally consistent.
 *
 * Run: php tests/smoke.php   (exit 0 = pass)
 */

$root = dirname(__DIR__);
$pages = ['index.php', 'mods.php', 'macroengine.php', 'datapacks.php', 'archive.php', 'contributing.php'];
$failures = [];
$fail = static function (string $msg) use (&$failures): void { $failures[] = $msg; };

// 1. Every page renders to a complete document with no PHP diagnostics.
foreach ($pages as $page) {
    $file = $root . '/' . $page;
    if (!is_file($file)) { $fail("missing page $page"); continue; }

    $cmd = escapeshellarg(PHP_BINARY) . ' -d display_errors=1 -d error_reporting=-1 ' . escapeshellarg($file) . ' 2>&1';
    $html = (string) shell_exec($cmd);

    if (preg_match('/(Warning|Notice|Deprecated|Fatal error|Parse error):/', $html)) {
        $fail("$page emitted a PHP diagnostic");
    }
    if (!str_starts_with($html, '<!doctype html>')) { $fail("$page does not start with a doctype"); }
    if (substr_count($html, '<h1') !== 1) { $fail("$page must have exactly one h1"); }
    if (!preg_match('#<title>[^<]+</title>#', $html)) { $fail("$page has no title"); }
    if (!str_contains($html, '</html>')) { $fail("$page is truncated"); }

    // 2. Internal links point at pages or assets that exist.
    preg_match_all('/href="([^"#?]+)"/', $html, $m);
    foreach (array_unique($m[1]) as $href) {
        if (preg_match('#^(https?:|mailto:)#', $href)) { continue; }
        if (!is_file($root . '/' . $href)) { $fail("$page links to missing $href"); }
    }
}

// 3. Catalog consistency.
$catalog = require $root . '/data/catalog.php';
$ids = array_column($catalog['mods'], 'id');
if (count($ids) !== count(array_unique($ids))) { $fail('duplicate mod ids in catalog'); }
foreach ($catalog['mods'] as $mod) {
    if (!preg_match('/^[a-z][a-z0-9-]*$/', $mod['id'])) { $fail("bad mod id {$mod['id']}"); }
    if (!str_starts_with($mod['summary'], strtoupper($mod['summary'][0]))) { $fail("summary of {$mod['id']} should start with a capital"); }
    foreach ($mod['commands'] as $cmd) {
        if (!preg_match('#^/[a-z]+$#', $cmd)) { $fail("odd command '$cmd' in {$mod['id']}"); }
    }
}
foreach ($catalog['datapacks'] as $pack) {
    if (!str_starts_with($pack['path'], 'packs/')) { $fail("pack {$pack['id']} must live under packs/"); }
}
if (!is_int($catalog['archive']['count']) || $catalog['archive']['count'] < 1) { $fail('archive count must be a positive int'); }

// 4. Escaping: a value with markup must come out escaped.
require_once $root . '/includes/layout.php';
if (h('<script>x</script>') !== '&lt;script&gt;x&lt;/script&gt;') { $fail('h() does not escape'); }

if ($failures !== []) {
    fwrite(STDERR, "FAIL\n - " . implode("\n - ", $failures) . "\n");
    exit(1);
}
echo 'OK: ' . count($pages) . " pages, " . count($catalog['mods']) . " mods, " . count($catalog['datapacks']) . " datapacks\n";
