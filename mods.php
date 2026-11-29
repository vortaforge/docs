<?php
declare(strict_types=1);

require __DIR__ . '/includes/layout.php';

$c = catalog();
$mods = $c['mods'];
$categories = array_values(array_unique(array_column($mods, 'category')));
sort($categories);

render_page(
    'Mods',
    'mods',
    'The VortaForge Fabric mods: server-side, Minecraft 1.21.1, Java 21. Filter by name or category.',
    function () use ($mods, $categories, $c): void {
?>
    <header class="page-head">
      <p class="eyebrow">Mods</p>
      <h1>Fabric mods</h1>
      <p class="lead">
        <?= count($mods) ?> server-side mods for Minecraft <strong>1.21.1</strong> on Java 21.
        Players need nothing installed on their client. Every mod declares Fabric API as a
        dependency in its <code>fabric.mod.json</code>, so it must be installed on the server.
        Each mod lives in <code>mods/&lt;name&gt;/</code> in the core repository.
      </p>
    </header>

    <section class="toolbar" aria-label="Filter mods">
      <label class="search">
        <span class="sr-only">Search mods</span>
        <input type="search" id="mod-search" placeholder="Search by name, command or purpose" autocomplete="off">
      </label>
      <div class="chips" role="group" aria-label="Category">
        <button type="button" class="chip is-on" data-filter="all" aria-pressed="true">All</button>
<?php foreach ($categories as $cat): ?>
        <button type="button" class="chip" data-filter="<?= h(strtolower($cat)) ?>" aria-pressed="false"><?= h($cat) ?></button>
<?php endforeach; ?>
      </div>
      <p class="muted" id="mod-count" aria-live="polite"></p>
    </section>

    <section class="mod-grid" id="mod-list">
<?php foreach ($mods as $m): ?>
      <article class="mod-card"
               data-category="<?= h(strtolower($m['category'])) ?>"
               data-search="<?= h(strtolower($m['id'] . ' ' . $m['summary'] . ' ' . implode(' ', $m['commands']))) ?>">
        <span class="tag"><?= h($m['category']) ?></span>
        <h2><code><?= h($m['id']) ?></code></h2>
        <p><?= h($m['summary']) ?></p>
        <dl class="facts">
          <div><dt>Minecraft</dt><dd><?= h($m['minecraft']) ?></dd></div>
          <div><dt>Java</dt><dd><?= h($m['java']) ?></dd></div>
          <div><dt>Client</dt><dd>Not needed</dd></div>
        </dl>
<?php if ($m['commands'] !== []): ?>
        <p class="commands"><?= h(implode('  ', $m['commands'])) ?></p>
<?php else: ?>
        <p class="commands muted">No commands</p>
<?php endif; ?>
      </article>
<?php endforeach; ?>
    </section>
    <p class="empty" id="mod-empty" hidden>No mod matches that search.</p>

    <section class="section">
      <h2>Installing a mod</h2>
      <ol class="steps">
        <li>Install Fabric Loader for Minecraft 1.21.1, with Java 21.</li>
        <li>Install Fabric API for the same version, then put the mod jar in <code>mods/</code>. Every mod here depends on it.</li>
        <li>Start the server once. The config file appears under <code>config/</code> with defaults filled in.</li>
        <li>Edit the config and restart. These mods do not reload their configuration live.</li>
      </ol>
    </section>
<?php
    }
);
