<?php

/**
 * Writes src/Networks/Marks.php from the brand marks in resources/icons, so
 * drawing a page reads no file.
 *
 * The marks are Simple Icons' (https://simpleicons.org, CC0-1.0), drawn edge
 * to edge on a 24-unit grid. To add or update one, put its .svg in
 * resources/icons under the network's id and run this again.
 *
 * Usage: php tools/icons.php
 *
 * @package KraftySprouts\Sharely
 * @since 1.2.0
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$rows = '';
$files = glob($root.'/resources/icons/*.svg') ?: [];

foreach ($files as $file) {
    $svg = (string) file_get_contents($file);

    if (! str_contains($svg, 'viewBox="0 0 24 24"') || preg_match_all('/ d="([MmLlHhVvCcSsQqTtAaZz0-9eE.,\s+-]+)"/', $svg, $paths) !== 1) {
        fwrite(STDERR, basename($file)." isn't one plain path on a 24-unit grid.\n");
        exit(1);
    }

    $rows .= "        '".basename($file, '.svg')."' => '{$paths[1][0]}',\n";
}

$php = <<<PHP
    <?php

    /**
     * The networks' own marks as path data, written by tools/icons.php from
     * resources/icons. Don't edit it by hand.
     *
     * @package KraftySprouts\\Sharely
     * @since 1.2.0
     */

    declare(strict_types=1);

    namespace KraftySprouts\\Sharely\\Networks;

    /**
     * The networks' own marks as path data on a 24-unit grid, by network id.
     * They are Simple Icons' (https://simpleicons.org, CC0-1.0); each brand's
     * mark stays its owner's trademark.
     *
     * @since 1.2.0
     */
    final class Marks
    {
        /** @since 1.2.0 */
        public const array ALL = [
    {$rows}    ];
    }

    PHP;

file_put_contents($root.'/src/Networks/Marks.php', $php);
echo count($files)." marks\n";
