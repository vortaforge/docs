<?php
declare(strict_types=1);

/**
 * Shared shell for every page: head, navigation, footer, and small escaping helpers.
 *
 * Pages call render_page() with their title, the active nav key and a callable
 * that echoes the body. Nothing here touches the network.
 */

const SITE_NAME = 'VortaForge Docs';

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** @return array<string,mixed> */
function catalog(): array
{
    /** @var array<string,mixed>|null $cache */
    static $cache = null;
    if ($cache === null) {
        $cache = require __DIR__ . '/../data/catalog.php';
    }
    return $cache;
}

/** @return list<array{key:string,label:string,href:string}> */
function nav_items(): array
{
    return [
        ['key' => 'home',       'label' => 'Overview',   'href' => 'index.php'],
        ['key' => 'mods',       'label' => 'Mods',       'href' => 'mods.php'],
        ['key' => 'macroengine','label' => 'MacroEngine','href' => 'macroengine.php'],
        ['key' => 'datapacks',  'label' => 'Datapacks',  'href' => 'datapacks.php'],
        ['key' => 'archive',    'label' => 'Archive',    'href' => 'archive.php'],
        ['key' => 'contribute', 'label' => 'Contribute', 'href' => 'contributing.php'],
    ];
}

function render_page(string $title, string $active, string $description, callable $body): void
{
    $fullTitle = $title === '' ? SITE_NAME : $title . ' · ' . SITE_NAME;
    $year = (int) date('Y');
    ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($fullTitle) ?></title>
  <meta name="description" content="<?= h($description) ?>">
  <meta name="color-scheme" content="dark light">
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/site.js" defer></script>
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header class="topbar">
    <a class="brand" href="index.php" aria-label="VortaForge Docs home">
      <span class="brand-mark" aria-hidden="true">VF</span>
      <span>VortaForge <small>Docs</small></span>
    </a>
    <nav aria-label="Primary">
      <ul>
<?php foreach (nav_items() as $item): ?>
        <li><a href="<?= h($item['href']) ?>"<?= $item['key'] === $active ? ' aria-current="page"' : '' ?>><?= h($item['label']) ?></a></li>
<?php endforeach; ?>
      </ul>
    </nav>
    <button type="button" class="theme-toggle" data-theme-toggle aria-label="Toggle colour theme">Theme</button>
  </header>

  <main id="main">
<?php $body(); ?>
  </main>

  <footer class="footer">
    <p>
      Source: <a href="<?= h(catalog()['core']['repo']) ?>">vortaforge/core</a>.
      Facts last checked against the repository on <time datetime="<?= h(catalog()['core']['updated']) ?>"><?= h(catalog()['core']['updated']) ?></time>.
    </p>
    <p class="muted">&copy; <?= $year ?> VortaForge contributors. Licences are in each project.</p>
  </footer>
</body>
</html>
<?php
}

/** A labelled card used on several pages. */
function card(string $heading, string $text, string $tag = ''): void
{
    echo '<article class="card">';
    if ($tag !== '') {
        echo '<span class="tag">' . h($tag) . '</span>';
    }
    echo '<h3>' . h($heading) . '</h3>';
    echo '<p>' . h($text) . '</p>';
    echo '</article>';
}
