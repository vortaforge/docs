<?php
declare(strict_types=1);

require __DIR__ . '/includes/layout.php';

$c = catalog();
$modCount = count($c['mods']);
$packCount = count($c['datapacks']);

render_page(
    '',
    'home',
    'Documentation for VortaForge: Fabric mods, the MacroEngine, datapacks and the archive.',
    function () use ($c, $modCount, $packCount): void {
?>
    <section class="hero">
      <p class="eyebrow">Documentation</p>
      <h1>VortaForge, in one place</h1>
      <p class="lead">
        VortaForge is a set of Minecraft server tools kept in one monorepo. Everything here
        describes what is in the repository today, and what it needs to run.
      </p>
      <div class="actions">
        <a class="button primary" href="mods.php">Browse the <?= $modCount ?> mods</a>
        <a class="button" href="<?= h($c['core']['repo']) ?>">Open the source</a>
      </div>
    </section>

    <section class="section">
      <h2>What is here</h2>
      <div class="grid three">
        <?php card('Fabric mods', $modCount . ' server-side mods for Minecraft 1.21.1 on Java 21. Vanilla clients can join.', 'Live'); ?>
        <?php card('MacroEngine', 'A Fabric mod for Minecraft 26.3 (Java 25) with its modules kept under components/.', 'Live'); ?>
        <?php card('Datapacks', $packCount . ' datapacks under packs/: Vortex and VF Macro Backport. Each targets a different version range.', 'Live'); ?>
      </div>
    </section>

    <section class="section">
      <h2>Pick your path</h2>
      <div class="grid three">
        <a class="link-card" href="mods.php">
          <h3>Running a server?</h3>
          <p>Start with the mods. Each one lists its Minecraft and Java versions, commands and config behaviour.</p>
        </a>
        <a class="link-card" href="datapacks.php">
          <h3>Using datapacks?</h3>
          <p>Check the version range first. The two live packs do not target the same Minecraft versions.</p>
        </a>
        <a class="link-card" href="contributing.php">
          <h3>Contributing?</h3>
          <p>Read the rules for datapacks, the archive and the watermark check before opening a pull request.</p>
        </a>
      </div>
    </section>

    <section class="section callout" aria-labelledby="versions-note">
      <h2 id="versions-note">Check the version before you install</h2>
      <p>
        The projects do not share one Minecraft version. Mods target 1.21.1, the MacroEngine
        targets 26.3, Vortex targets a 26.4 snapshot and VF Macro Backport targets 1.16 to 1.20.1.
        Using a pack or mod on the wrong version is the most common cause of a failed start.
      </p>
    </section>
<?php
    }
);
