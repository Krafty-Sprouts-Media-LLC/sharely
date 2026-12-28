<?php

/**
 * Writes the pages the store's screenshots are taken of, drawn by the same
 * classes a site uses, on a stand-in article (DECISIONS D-20): article.html
 * at 1280 by 860, looks.html at 900 by 760 and phone.html at 520 by 900.
 *
 * Usage: php tools/screens.php <folder>
 *
 * @package KraftySprouts\Sharely
 * @since 1.2.0
 */

declare(strict_types=1);

use KraftySprouts\Sharely\Networks\Icons;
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

$out = rtrim($argv[1] ?? '.', '/\\');
$item = new SharedItem('01jz0000000000000000000000', 'https://example.com/roses/', 'Feeding roses in spring');
$counts = ['x' => 312, 'facebook' => 1500, 'linkedin' => 86, 'bluesky' => 148, 'whatsapp' => 910, 'pinterest' => 741];
$rows = static fn (string $ids): array => array_map(static fn (string $id): array => ['network' => $id], explode(' ', $ids));
$tokens = '--teme-base:#fff;--teme-contrast:#1c211d;--teme-muted:#5d665f;--teme-rule:#d5dad5;--teme-accent:#1f6b45;--teme-on-accent:#fff';
$dark = '--teme-base:#151816;--teme-contrast:#ecefec;--teme-muted:#a4ada6;--teme-rule:#3a423c;--teme-accent:#6fc99a;--teme-on-accent:#111';
$picture = '<svg viewBox="0 0 680 300" role="img" aria-label="A garden bed"><path fill="#dfe9e6" d="M0 0h680v300H0z"/><circle cx="520" cy="82" r="38" fill="#f4c95d"/><path fill="#9dbfae" d="M0 160q120-80 260-30t240-20 180 30v160H0z"/><path fill="#5f9478" d="M0 196q160-50 330-14t350-16v134H0z"/><path fill="#6b4a35" d="M0 232h680v68H0z"/><g fill="#2f7a4f"><circle cx="150" cy="262" r="15"/><circle cx="246" cy="262" r="15"/><circle cx="342" cy="262" r="15"/><circle cx="438" cy="262" r="15"/><circle cx="534" cy="262" r="15"/></g></svg>';
// Script buttons arrive hidden; a page's script shows them.
$page = static fn (string $css, string $body, string $scheme = 'light'): string => '<!doctype html><html lang="en" data-scheme="'.$scheme.'"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Sharely</title><style>:root{'.$tokens.'}:root[data-scheme=dark]{'.$dark.'}'
    .'*{box-sizing:border-box}body{margin:0;background:var(--teme-base);color:var(--teme-contrast);font:19px/1.6 Georgia,serif}'.$css.'</style>'
    .preg_replace('/(data-sharely-action="[^"]*"[^>]*) hidden>/', '$1>', $body).'</html>';
$article = 'header{padding:18px 28px;border-bottom:1px solid var(--teme-rule);font:600 17px/1 system-ui}article{max-width:680px;margin:0 auto;padding:36px 0}h1{margin:0 0 6px;font-size:42px;line-height:1.15;letter-spacing:-.01em}.by{margin:0 0 22px;font:15px/1.4 system-ui;color:var(--teme-muted)}svg[role=img]{display:block;width:100%;border-radius:8px}figure{position:relative;margin:26px 0}p{margin:0 0 18px}.rail{position:fixed;left:28px;top:150px}';

$desktop = Config::fromSettings([
    'networks' => $rows('x facebook bluesky whatsapp pinterest linkedin copy email reddit'), 'more_after' => 7, 'heading' => 'Share this',
    'show_counts' => true, 'counts_inline' => 'total', 'counts_floating' => 'each', 'show_total' => false, 'floating' => 'left',
    'follow_heading' => 'Follow Garden Beds',
    'follow' => array_map(static fn (string $id): array => ['network' => $id, 'address' => 'https://example.com/'.$id], explode(' ', 'instagram youtube pinterest tiktok bluesky')),
]);
$buttons = new Buttons($desktop);
$rail = (new Buttons(Config::fromSettings(['networks' => $rows('x facebook bluesky whatsapp pinterest linkedin copy'), 'show_counts' => true, 'show_total' => false, 'floating' => 'left'])))->floating($item, $counts);
file_put_contents($out.'/article.html', $page($article.Styles::css($desktop), '<header>Garden Beds</header><div class="rail">'.$rail.'</div><article><h1>Feeding roses in spring</h1><p class="by">4 minute read</p>'
    .$buttons->inline($item, $counts).'<figure>'.$picture.'</figure><p>Roses wake hungry. Feed them once the first leaves open, with a balanced feed worked into the soil around each plant.</p>'
    .Follow::html($desktop, '').'</article>'));

$cells = '';
$css = '';

foreach (['Classic' => ['look' => 'classic'], 'Soft' => ['look' => 'soft'], 'Joined' => ['look' => 'joined'], 'Outline' => ['look' => 'outline', 'shape' => 'pill'], 'Quiet' => ['look' => 'quiet'], 'Your site' => ['look' => 'site', 'shape' => 'circle'], 'With counts' => ['show_counts' => true, 'show_total' => false], 'With names' => ['labels' => 'labels', 'networks' => $rows('x facebook bluesky')]] as $name => $settings) {
    $config = Config::fromSettings(['networks' => $rows('x facebook bluesky whatsapp pinterest linkedin'), 'heading' => '', 'min_count' => 0, ...$settings]);
    $css .= Styles::css($config);
    $cells .= '<section><h2>'.$name.'</h2>'.(new Buttons($config))->inline($item, $counts).'</section>';
}

$half = static fn (string $scheme): string => htmlspecialchars($page('body{padding:28px 32px}section{height:86px}section .sharely{margin:0}h2{margin:0 0 8px;font:600 13px/1.2 system-ui;color:var(--teme-muted)}'.$css, $cells, $scheme));
file_put_contents($out.'/looks.html', '<!doctype html><meta charset="utf-8"><style>body{margin:0;display:flex}iframe{border:0;width:450px;height:760px}</style><iframe srcdoc="'.$half('light').'"></iframe><iframe srcdoc="'.$half('dark').'"></iframe>');

$phone = Config::fromSettings(['networks' => $rows('sheet whatsapp facebook x copy'), 'heading' => 'Share this', 'look' => 'joined', 'align' => 'fill']);
$bar = Config::fromSettings(['networks' => $rows('sheet whatsapp facebook x copy'), 'heading' => '', 'floating' => 'bottom']);
$inside = $page($article.'body{font-size:17px}article{padding:24px 18px}h1{font-size:30px}.bar{position:fixed;inset:auto 0 0;padding:10px;background:var(--teme-base);border-top:1px solid var(--teme-rule)}.pin{position:absolute;top:10px;left:10px;display:grid;place-items:center;width:36px;height:36px;border-radius:99px;background:#fff;color:#e60023}.pin svg{width:32px;height:32px}'.Styles::css($phone),
    '<header>Garden Beds</header><article><h1>Feeding roses in spring</h1><p class="by">4 minute read</p>'.(new Buttons($phone))->inline($item, []).'<figure>'.$picture.'<span class="pin">'.Icons::svg('pinterest').'</span></figure><p>Roses wake hungry. Feed them once the first leaves open, with a balanced feed worked into the soil around each plant.</p><p>Water well before and after feeding, so the roots take it up rather than burn.</p></article><div class="bar">'
    .str_replace('sharely--floating', 'sharely--floating sharely--bar', (new Buttons($bar))->floating($item, [])).'</div>');
file_put_contents($out.'/phone.html', '<!doctype html><meta charset="utf-8"><style>body{margin:0;height:900px;display:grid;place-items:center;background:#e9eeea}iframe{border:10px solid #1c211d;border-radius:44px;width:410px;height:850px;background:#fff}</style><iframe srcdoc="'.htmlspecialchars($inside).'"></iframe>');
