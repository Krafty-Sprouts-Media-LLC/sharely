<?php

/**
 * Writes src/Render/Sheet.php from resources/css/buttons.css: the buttons'
 * stylesheet with its spaces and comments taken out, because it is written
 * into every article's page, and as PHP, so drawing a page reads no file.
 *
 * Change resources/css/buttons.css, then run this. A test fails when the two
 * don't match.
 *
 * Usage: php tools/styles.php
 *
 * @package KraftySprouts\Sharely
 * @since 1.3.0
 */

declare(strict_types=1);

/**
 * The stylesheet without what a browser doesn't need. A space before a colon
 * stays: in a selector it means "inside".
 *
 * @since 1.3.0
 */
function sharelyCompact(string $css): string
{
    $css = (string) preg_replace('#/\*.*?\*/#s', '', $css);
    $css = (string) preg_replace('/\s+/', ' ', $css);
    $css = (string) preg_replace('/ ?([{};,>]) ?/', '$1', $css);
    $css = str_replace([': ', ' !important', ';}', '( ', ' )'], [':', '!important', '}', '(', ')'], $css);

    return trim($css);
}

$root = dirname(__DIR__);
$css = sharelyCompact((string) file_get_contents($root.'/resources/css/buttons.css'));

if (str_contains($css, "\nCSS")) {
    fwrite(STDERR, "The stylesheet would end its own PHP string.\n");
    exit(1);
}

$php = <<<PHP
    <?php

    /**
     * The buttons' stylesheet, written by tools/styles.php from
     * resources/css/buttons.css. Don't edit it by hand.
     *
     * @package KraftySprouts\\Sharely
     * @since 1.3.0
     */

    declare(strict_types=1);

    namespace KraftySprouts\\Sharely\\Render;

    /**
     * The buttons' stylesheet, ready to write into a page.
     *
     * @since 1.3.0
     */
    final class Sheet
    {
        /** @since 1.3.0 */
        public const string CSS = <<<'CSS'
    {$css}
    CSS;
    }

    PHP;

if (($argv[1] ?? '') === '--check') {
    exit($php === file_get_contents($root.'/src/Render/Sheet.php') ? 0 : 1);
}

file_put_contents($root.'/src/Render/Sheet.php', $php);
echo strlen($css)." bytes\n";
