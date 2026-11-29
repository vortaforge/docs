<?php
declare(strict_types=1);

require __DIR__ . '/includes/layout.php';

$me = catalog()['macroengine'];

render_page(
    'MacroEngine',
    'macroengine',
    'The VortaForge MacroEngine: a Fabric mod for Minecraft 26.3 with separately built modules.',
    function () use ($me): void {
?>
    <header class="page-head">
      <p class="eyebrow">MacroEngine</p>
      <h1>The MacroEngine</h1>
      <p class="lead"><?= h($me['summary']) ?></p>
    </header>

    <section class="facts-band" aria-label="Requirements">
      <div><span>Minecraft</span><strong><?= h($me['minecraft']) ?></strong></div>
      <div><span>Java</span><strong><?= h($me['java']) ?></strong></div>
      <div><span>Loader</span><strong><?= h($me['loader']) ?></strong></div>
      <div><span>Also needs</span><strong>Fabric API</strong></div>
      <div><span>Modules</span><strong><code><?= h($me['modules_dir']) ?>/</code></strong></div>
    </section>

    <section class="section">
      <h2>How it is organised</h2>
      <div class="grid two">
        <?php card('The core', 'The mod in mods/macroengine owns the engine, the hook slots and the public calling convention.'); ?>
        <?php card('The modules', 'Each module lives in its own folder under components/macroengine-modules/, with its own build file and checks.'); ?>
      </div>
    </section>

    <section class="section">
      <h2>Building</h2>
      <p>The MacroEngine needs Java 25. A Java 21 toolchain will not build it.</p>
      <pre><code>cd mods/macroengine
./gradlew build</code></pre>
      <p class="muted">
        The module checks are in <code>components/macroengine-modules/tools/</code>. They run offline
        and do not start a Minecraft server.
      </p>
    </section>

    <section class="section callout">
      <h2>Relation to the datapacks</h2>
      <p>
        <a href="datapacks.php">Vortex</a> was migrated from the earlier macroEngine datapack (v26.3) and
        targets a Minecraft 26.4 snapshot. This Fabric mod targets Minecraft 26.3. They are separate
        projects with separate versions, so check the version range before using either.
      </p>
    </section>
<?php
    }
);
