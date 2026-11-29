<?php
declare(strict_types=1);

require __DIR__ . '/includes/layout.php';

$a = catalog()['archive'];

render_page(
    'Archive',
    'archive',
    'The VortaForge archive: old projects kept for reference, frozen and not built.',
    function () use ($a): void {
?>
    <header class="page-head">
      <p class="eyebrow">Archive</p>
      <h1>The archive</h1>
      <p class="lead"><?= h($a['summary']) ?></p>
    </header>

    <section class="facts-band" aria-label="Archive summary">
      <div><span>Archived projects</span><strong><?= (int) $a['count'] ?></strong></div>
      <div><span>Registry</span><strong><code><?= h($a['registry']) ?></code></strong></div>
    </section>

    <section class="section">
      <h2>Why something is archived</h2>
      <ul class="bullets">
<?php foreach ($a['reasons'] as $reason): ?>
        <li><?= h($reason) ?></li>
<?php endforeach; ?>
      </ul>
    </section>

    <section class="section">
      <h2>What archived means</h2>
      <div class="grid two">
        <?php card('Frozen', 'Archived code is not maintained. Its files stay as they were when it was moved.'); ?>
        <?php card('Not built', 'Archived projects are not part of any build or test. Their registry entry is checked for consistency.'); ?>
        <?php card('Reference only', 'Read it, copy ideas from it, but do not revive it in place. Changes to archived/ must update the registry.'); ?>
        <?php card('History kept', 'Git history keeps every earlier state. Nothing archived was lost.'); ?>
      </div>
    </section>

    <section class="section callout">
      <h2>Looking for something specific?</h2>
      <p>
        The registry lists each archived project with its original path, its reason and any successor.
        Start there rather than browsing the folder tree.
      </p>
    </section>
<?php
    }
);
