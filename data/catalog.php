<?php
declare(strict_types=1);

/**
 * The single source of facts shown on the site.
 *
 * Every number and version shown on a page comes from here, so a change in the
 * core repository is one edit in one file. Keep entries short and factual; the
 * pages add the prose.
 */

return [
    'core' => [
        'repo'    => 'https://github.com/vortaforge/core',
        'updated' => '2026-11-29',
    ],

    /* Fabric mods shipped from core/mods/. All are server-side. */
    'mods' => [
        [
            'id'       => 'afk-manager',
            'summary'  => 'Detects idle players, announces it and can kick them after a timeout.',
            'minecraft'=> '1.21.1',
            'java'     => '21',
            'commands' => ['/afk'],
            'category' => 'Players',
        ],
        [
            'id'       => 'chat-guard',
            'summary'  => 'Drops public chat messages from players who are flooding the chat. Spam control, not moderation.',
            'minecraft'=> '1.21.1',
            'java'     => '21',
            'commands' => [],
            'category' => 'Chat',
        ],
        [
            'id'       => 'death-point',
            'summary'  => 'Tells a player where they died; /deathpos shows that location again later.',
            'minecraft'=> '1.21.1',
            'java'     => '21',
            'commands' => ['/deathpos'],
            'category' => 'Players',
        ],
        [
            'id'       => 'home-manager',
            'summary'  => 'Named homes per player. Homes are private to the player who set them.',
            'minecraft'=> '1.21.1',
            'java'     => '21',
            'commands' => ['/sethome', '/home', '/homes', '/delhome'],
            'category' => 'Travel',
        ],
        [
            'id'       => 'join-throttle',
            'summary'  => 'Limits how often one address may log in within a time window. Not a security boundary.',
            'minecraft'=> '1.21.1',
            'java'     => '21',
            'commands' => [],
            'category' => 'Security',
        ],
        [
            'id'       => 'lag-report',
            'summary'  => 'A read-only first look at where a slow server spends its time. Not a profiler.',
            'minecraft'=> '1.21.1',
            'java'     => '21',
            'commands' => ['/lag'],
            'category' => 'Operations',
        ],
        [
            'id'       => 'tpa',
            'summary'  => 'Consent-based teleport requests. Nobody moves until the target accepts.',
            'minecraft'=> '1.21.1',
            'java'     => '21',
            'commands' => ['/tpa', '/tpaccept', '/tpdeny', '/tpcancel'],
            'category' => 'Travel',
        ],
    ],

    /* Datapacks live under core/packs/. */
    'datapacks' => [
        [
            'id'        => 'vortex',
            'name'      => 'Vortex',
            'version'   => '0.5.0',
            'minecraft' => '26.4-snapshot-10',
            'format'    => '128',
            'kind'      => 'Library datapack (plus a resource pack in vortex-rp/)',
            'summary'   => 'Functions, storage paths and hook tags for other datapacks. Does nothing useful on its own.',
            'path'      => 'packs/vortex',
            'note'      => 'Targets a development snapshot. Expect changes until a stable release.',
        ],
        [
            'id'        => 'vf-macro-backport',
            'name'      => 'VF Macro Backport',
            'version'   => '1.6.2',
            'minecraft' => '1.16 to 1.20.1',
            'format'    => '10',
            'kind'      => 'Datapack',
            'summary'   => 'Brings a command engine, /return simulation, execute-if-function simulation and a /trigger menu to versions without function macros.',
            'path'      => 'packs/vf-macro-backport',
            'note'      => 'Macro substitution is limited on these versions. See COMPAT.md in the pack.',
        ],
    ],

    /* Engine and its modules, under core/mods/macroengine and core/components/macroengine-modules. */
    'macroengine' => [
        'minecraft'   => '26.3',
        'java'        => '25',
        'loader'      => 'Fabric Loader 0.20.1',
        'modules_dir' => 'components/macroengine-modules',
        'summary'     => 'A Fabric mod that runs the macro engine core. Modules plug into hook slots and are built as separate artifacts.',
    ],

    /* Projects moved out of the live tree into archived/. */
    'archive' => [
        'count'      => 32,
        'registry'   => 'archived/archive.json',
        'summary'    => 'Old projects kept for reference. They are frozen, not maintained and not built.',
        'reasons'    => [
            'Datapack-era tooling and generators, kept as history.',
            'Standalone repositories folded into the core monorepo.',
            'Reference copies whose code paths must stay dead.',
        ],
    ],
];
