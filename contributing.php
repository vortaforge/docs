<?php
declare(strict_types=1);

require __DIR__ . '/includes/layout.php';

$c = catalog();

render_page(
    'Contribute',
    'contribute',
    'How to contribute to VortaForge: the repository checks, datapack rules and the archive policy.',
    function () use ($c): void {
?>
    <header class="page-head">
      <p class="eyebrow">Contribute</p>
      <h1>Contributing</h1>
      <p class="lead">
        Changes go to <a href="<?= h($c['core']['repo']) ?>">vortaforge/core</a> through a pull request.
        Run the checks locally first; the CI workflow runs the same ones.
      </p>
    </header>

    <section class="section">
      <h2>Before you open a pull request</h2>
      <ol class="steps">
        <li>Run the unit tests: <code>python3 -m unittest discover -s scripts/tests</code>.</li>
        <li>Run the archive check: <code>python3 scripts/repo/check_archive.py</code>.</li>
        <li>If you touched a datapack, run <code>python3 scripts/repo/origin_watermarks.py --check</code>.</li>
        <li>Describe what changed and why. Link the issue if there is one.</li>
      </ol>
      <p class="muted">Gradle builds need Java 21 for the mods and Java 25 for the MacroEngine. Set <code>JAVA_HOME</code> accordingly.</p>
    </section>

    <section class="section">
      <h2>Datapacks</h2>
      <ul class="bullets">
        <li>Every live pack under <code>packs/</code> needs a <code>_vc_origin.mcfunction</code> watermark.</li>
        <li>Vortex checks its own namespace with <code>packs/vortex/scripts/check-namespace.mjs</code>. Keep new names under its prefix.</li>
        <li>New datapack content is checked by the datapack guard in pre-commit and pre-push hooks. Its CI job is disabled for now.</li>
      </ul>
    </section>

    <section class="section callout">
      <h2>Archived code</h2>
      <p>
        Do not change archived projects in place. To revive one, make a new project and register the
        move in <code>archived/archive.json</code>. See the <a href="archive.php">archive page</a> for what
        archived means.
      </p>
    </section>

    <section class="section">
      <h2>Reporting a security issue</h2>
      <p>
        Do not open a public issue. Use GitHub's private vulnerability reporting on the
        <a href="<?= h($c['core']['repo']) ?>/security">core repository</a>.
      </p>
    </section>
<?php
    }
);
