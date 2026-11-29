# VortaForge Docs

The documentation site for VortaForge: the Fabric mods, the MacroEngine, the live
datapacks and the archive. Facts shown on the pages come from one file,
[`data/catalog.php`](data/catalog.php), which is kept in step with
[vortaforge/core](https://github.com/vortaforge/core).

## What it is

- **PHP pages** (`*.php`) render the site on request. Shared head, navigation and
  footer live in [`includes/layout.php`](includes/layout.php).
- **Progressive JavaScript** ([`assets/site.js`](assets/site.js)) adds the theme
  toggle and the live mod filter. Every page works without it.
- **One stylesheet** ([`assets/style.css`](assets/style.css)). No external fonts,
  scripts or CDNs, so the site is self-contained.

GitHub Pages cannot run PHP, so this repository is not deployed there. Serve it
with any PHP 8.1+ host, or locally:

```bash
php -S 127.0.0.1:8080
```

then open <http://127.0.0.1:8080/>.

## Pages

| Page | Covers |
|---|---|
| `index.php` | Overview, what is live, which version to check |
| `mods.php` | The Fabric mods, with search and category filter |
| `macroengine.php` | The MacroEngine mod (26.3) and its modules |
| `datapacks.php` | Vortex and VF Macro Backport, with version ranges |
| `archive.php` | What the archive is and what "archived" means |
| `contributing.php` | Checks to run, datapack rules, security reporting |

## Updating facts

1. Change the value in `data/catalog.php`.
2. Update the `updated` date in the same file.
3. Run the checks below.

Do not copy facts into page prose unless they also appear in the catalog.

## Checks

```bash
php tests/smoke.php
find . -name '*.php' -not -path './.git/*' -print0 | xargs -0 -n1 php -l
node --check assets/site.js
```

`tests/smoke.php` renders every page and fails on PHP warnings, a missing
`<h1>`, a truncated document, a link to a missing file, or an inconsistent catalog.
CI runs the same three steps on every push and pull request
([`.github/workflows/ci.yml`](.github/workflows/ci.yml)).

## Scope

This site describes the repository. It does not run Minecraft, start a server,
or test a pack in a world. Those steps are manual and belong to the person
installing the mod or pack.
