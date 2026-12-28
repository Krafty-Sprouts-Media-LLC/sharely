<?php

/**
 * Writes one page showing every look, alignment and count, on a light and a
 * dark page, drawn by the same classes a site uses. For checking a change to
 * the buttons by eye; it is never part of a release.
 *
 * Usage: php tools/gallery.php <file.html>
 *
 * @package KraftySprouts\Sharely
 * @since 1.2.0
 */

declare(strict_types=1);

use KraftySprouts\Sharely\Render\Buttons;
use KraftySprouts\Sharely\Render\Follow;
use KraftySprouts\Sharely\Render\Styles;
use KraftySprouts\Sharely\Sharing\Config;
use KraftySprouts\Sharely\Sharing\SharedItem;

require dirname(__DIR__).'/vendor/autoload.php';

if (! function_exists('__')) {
    /**
     * @param  array<string, string>  $with
     *
     * @since 1.2.0
     */
    function __(string $words, array $with = []): string
    {
        return strtr($words, array_combine(array_map(static fn (string $k): string => ':'.$k, array_keys($with)), $with));
    }
}

$item = new SharedItem('01jz0000000000000000000000', 'https://example.com/roses/', 'Feeding roses in spring');
$counts = ['x' => 12, 'facebook' => 1500, 'linkedin' => 86, 'bluesky' => 48, 'whatsapp' => 310, 'pinterest' => 241];
$rows = static fn (string $ids): array => array_map(static fn (string $id): array => ['network' => $id], explode(' ', $ids));
$usual = ['networks' => $rows('x facebook linkedin bluesky mastodon whatsapp pinterest reddit copy email'), 'heading' => '', 'more_after' => 7, 'min_count' => 0];
$cases = [
    'Classic' => [],
    'Soft' => ['look' => 'soft'],
    'Joined' => ['look' => 'joined'],
    'Outline, pill' => ['look' => 'outline', 'shape' => 'pill'],
    'Quiet' => ['look' => 'quiet'],
    'Your site, circle' => ['look' => 'site', 'shape' => 'circle'],
    'Classic in the text color, as before 1.2.0' => ['colors' => 'plain'],
    'One color, large' => ['colors' => 'custom', 'custom_color' => '#ffcc00', 'size' => 'large', 'more_after' => 4],
    'Names' => ['labels' => 'labels', 'more_after' => 5],
    'Names, soft, small' => ['labels' => 'labels', 'look' => 'soft', 'size' => 'small', 'more_after' => 5],
    'A count on each' => ['show_counts' => true],
    'A count on each, soft circles' => ['show_counts' => true, 'look' => 'soft', 'shape' => 'circle'],
    'A count on each, with names' => ['show_counts' => true, 'labels' => 'labels', 'more_after' => 4],
    'Only a total' => ['show_counts' => true, 'counts_inline' => 'total'],
    'In the middle' => ['align' => 'center', 'heading' => 'Share this'],
    'At the end' => ['align' => 'end', 'heading' => 'Share this'],
    'Spread out' => ['align' => 'spread'],
    'Filling the width' => ['align' => 'fill'],
    'Joined, filling the width' => ['look' => 'joined', 'align' => 'fill'],
];
$every = 'x facebook linkedin bluesky threads mastodon whatsapp telegram reddit pinterest flipboard tumblr buffer line messenger vk hackernews email sms print copy sheet';
$html = '';

foreach ($cases as $name => $settings) {
    $config = Config::fromSettings([...$usual, ...$settings]);
    $html .= '<section><h2>'.$name.'</h2><style>'.Styles::css($config).'</style>'.(new Buttons($config))->inline($item, $counts).'</section>';
}

$all = Config::fromSettings(['networks' => $rows($every), 'heading' => '', 'follow' => array_map(
    static fn (string $id): array => ['network' => $id, 'address' => 'https://example.com/'.$id, 'name' => 'Pixelfed', 'color' => '#6d28d9'],
    explode(' ', 'instagram youtube tiktok twitch discord github medium patreon soundcloud spotify vimeo rss custom'),
)]);
$html .= '<section><h2>Every network</h2><style>'.Styles::css($all).'</style>'.(new Buttons($all))->inline($item, []).Follow::html($all, '').'</section>';
$rails = '';

foreach ([['classic', 'each'], ['soft', 'total'], ['joined', 'none']] as [$look, $show]) {
    $config = Config::fromSettings([...$usual, 'look' => $look, 'floating' => 'left', 'show_counts' => true, 'counts_floating' => $show]);
    $rails .= (new Buttons($config))->floating($item, $counts);
}

$html .= '<section><h2>Floating bar: a count on each, a total, nothing</h2><div class="rails">'.$rails.'</div></section>';
// Script buttons arrive hidden; a page's script shows them.
$html = preg_replace('/(data-sharely-action="[^"]*"[^>]*) hidden>/', '$1>', $html);
$page = <<<HTML
    <!doctype html><html lang="en" data-scheme="light"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Sharely's buttons</title>
    <style>:root{--teme-base:#fff;--teme-contrast:#1c211d;--teme-muted:#5d665f;--teme-rule:#d5dad5;--teme-accent:#1f6b45;--teme-on-accent:#fff}
    :root[data-scheme=dark]{--teme-base:#151816;--teme-contrast:#ecefec;--teme-muted:#a4ada6;--teme-rule:#3a423c;--teme-accent:#6fc99a;--teme-on-accent:#111}
    body{margin:0;padding:24px;background:var(--teme-base);color:var(--teme-contrast);font:18px/1.6 Georgia,serif}main{max-width:1240px;margin:auto;display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,540px),1fr));gap:12px 48px}
    h2{font:600 13px/1.3 system-ui;color:var(--teme-muted);margin:12px 0 0}section .sharely{margin-block:12px}.rails{display:flex;gap:64px}</style>
    <button onclick="document.documentElement.dataset.scheme=document.documentElement.dataset.scheme==='dark'?'light':'dark'">Light or dark</button><main>{$html}</main></html>
    HTML;

file_put_contents($argv[1] ?? 'php://stdout', $page);
