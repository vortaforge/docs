<?php
declare(strict_types=1);

require __DIR__ . '/includes/layout.php';

$c = catalog();
$packs = $c['datapacks'];

render_page(
    'Datapacks',
    'datapacks',
    'The live VortaForge datapacks: Vortex and VF Macro Backport, with the Minecraft versions each one targets.',
    function () use ($packs, $c): void {
?>
    <header class="page-head">
      <p class="eyebrow">Datapacks</p>
      <h1>Datapacks</h1>
      <p class="lead">
        Two datapacks are live in <code>packs/</code> of the core repository. They target
        different Minecraft versions, so read the range before you install either one.
      </p>
    </header>

    <section class="pack-list" aria-label="Live datapacks">
<?php foreach ($packs as $p): ?>
      <article class="pack-card" id="<?= h($p['id']) ?>">
        <div class="pack-head">
          <h2><?= h($p['name']) ?></h2>
          <span class="tag">v<?= h($p['version']) ?></span>
        </div>
        <p><?= h($p['summary']) ?></p>
        <dl class="facts">
          <div><dt>Minecraft</dt><dd><?= h($p['minecraft']) ?></dd></div>
          <div><dt>Pack format</dt><dd><?= h($p['format']) ?></dd></div>
          <div><dt>Kind</dt><dd><?= h($p['kind']) ?></dd></div>
          <div><dt>Path</dt><dd><code><?= h($p['path']) ?>/</code></dd></div>
        </dl>
        <p class="note">
          <strong>Note:</strong> <?= h($p['note']) ?>
        </p>
      </article>
<?php endforeach; ?>
    </section>

    <section class="section">
      <h2>Installing a datapack</h2>
      <ol class="steps">
        <li>Confirm your server's Minecraft version is in the range above. A pack built for another version will not load correctly.</li>
        <li>Copy the pack folder into <code>&lt;world&gt;/datapacks/</code>. The folder must contain <code>pack.mcmeta</code>.</li>
        <li>Run <code>/reload</code> on a local or test world. Do not test on a public server.</li>
      </ol>
      <p class="muted">
        VF Macro Backport ships an <code>install.sh</code> that copies the pack into a world. It keeps any
        existing install as a timestamped backup and never deletes anything. Run it with <code>--dry-run</code> first.
      </p>
    </section>

    <section class="section callout">
      <h2>Two rules for every pack</h2>
      <p>
        Each live pack carries a <code>_vc_origin.mcfunction</code> watermark that says where it came from.
        A pack without one fails the repository check. A pack may only be bypassed from that check when its
        <code>pack.mcmeta</code> records a reason in the <code>vortaforge</code> block.
      </p>
    </section>
<?php
    }
);
