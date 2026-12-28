<?php

/**
 * Tests for styles.
 *
 * @package KraftySprouts\Sharely
 * @since 1.0.0
 */

declare(strict_types=1);

use KraftySprouts\Sharely\Networks\Contrast;
use KraftySprouts\Sharely\Networks\Network;
use KraftySprouts\Sharely\Networks\Networks;
use KraftySprouts\Sharely\Networks\Palette;
use KraftySprouts\Sharely\Render\Styles;
use KraftySprouts\Sharely\Sharing\Config;

it('leaves a color alone when it already reads well, and deepens one that doesn’t', function (): void {
    expect(Contrast::adjust('#0a66c2', '#000000', '#ffffff', 4.5))->toBe('#0a66c2')
        ->and(Contrast::adjust('#25d366', '#000000', '#ffffff', 3.0))->not->toBe('#25d366')
        ->and(Contrast::ratio('#ffffff', Contrast::adjust('#25d366', '#000000', '#ffffff', 3.0)))->toBeBetween(3.0, 3.3);
});

it('keeps white icons and names readable on every network’s color', function (string $color): void {
    $shades = Palette::light($color);

    expect($shades['on'])->toBe('#ffffff')
        ->and(Contrast::ratio('#ffffff', $shades['c']))->toBeGreaterThanOrEqual(3.0)
        ->and(Contrast::ratio('#ffffff', $shades['t']))->toBeGreaterThanOrEqual(4.5);
})->with(array_map(static fn (Network $n): string => $n->color, Networks::all()));

it('turns black brands light on a dark page, and leaves the others their color', function (): void {
    expect(Palette::dark('#000000')['on'])->toBe('#111111')
        ->and(Contrast::ratio(Palette::dark('#000000')['c'], '#26282c'))->toBeGreaterThan(7)
        ->and(Palette::dark('#0866ff')['c'])->toBe(Palette::light('#0866ff')['c']);
});

it('keeps the colored icons of the soft and outlined looks readable on light and dark pages', function (string $color): void {
    foreach (['#ffffff', Palette::LIGHT_PAGE] as $page) {
        $shades = Palette::light($color);
        // The stylesheet tints the page with the button's own color, `c`.
        expect(Contrast::ratio($shades['ink'], Contrast::mix($page, $shades['c'], 0.12)))->toBeGreaterThanOrEqual(4.5);
    }

    foreach (['#000000', Palette::DARK_PAGE] as $page) {
        $shades = Palette::dark($color);
        expect(Contrast::ratio($shades['ink'], Contrast::mix($page, $shades['c'], 0.2)))->toBeGreaterThanOrEqual(4.5);
    }
})->with(array_map(static fn (Network $n): string => $n->color, Networks::all()));

it('keeps a light color someone chose, and writes on it in black', function (): void {
    expect(Palette::light('#ffcc00', chosen: true))->toMatchArray(['c' => '#ffcc00', 't' => '#ffcc00', 'on' => '#111111']);
});

it('gives every network shown its color, for light and dark pages', function (): void {
    $css = Styles::css(Config::fromSettings(['networks' => [['network' => 'x'], ['network' => 'linkedin']]]));

    expect($css)->toContain('.sharely--brand .sharely__btn--linkedin{--sharely-c:#0a66c2;--sharely-t:#0a66c2;--sharely-on:#ffffff;')
        ->toContain(':root[data-scheme=dark] .sharely--brand .sharely__btn--x{')
        ->toContain('@media (prefers-color-scheme:dark){:root[data-scheme=auto] .sharely--brand .sharely__btn--x{')
        ->not->toContain('sharely__btn--reddit');
});

it('colors every button with the one color someone chose', function (): void {
    $css = Styles::css(Config::fromSettings(['colors' => 'custom', 'custom_color' => '#ffcc00']));

    expect($css)->toContain('.sharely--custom .sharely__btn{--sharely-c:#ffcc00;--sharely-t:#ffcc00;--sharely-on:#111111;');
});

it('gives each custom profile its own color', function (): void {
    $css = Styles::css(Config::fromSettings(['follow' => [
        ['network' => 'custom', 'address' => 'https://a.example', 'name' => 'A', 'color' => '#6d28d9'],
        ['network' => 'custom', 'address' => 'https://b.example', 'name' => 'B', 'color' => '#0f766e'],
    ]]));

    expect($css)->toContain('.sharely--brand .sharely__btn--custom-1{--sharely-c:#6d28d9;')
        ->toContain('.sharely--brand .sharely__btn--custom-2{--sharely-c:#0f766e;');
});

it('has rules for every look, alignment and shape the settings offer', function (): void {
    $css = Styles::css(Config::fromSettings([]));

    foreach (['look-soft', 'look-joined', 'look-outline', 'look-quiet', 'align-center', 'align-end', 'align-spread', 'align-fill', 'square', 'pill', 'circle'] as $class) {
        expect($css)->toContain('.sharely--'.$class);
    }
});

it('stretches a joined strip instead of spreading it apart, on phones too', function (): void {
    $css = Styles::css(Config::fromSettings([]));
    $stretch = '.sharely--look-joined:is(.sharely--align-spread,.sharely--align-fill) :is(.sharely__list--main,.sharely__list--phone)>.sharely__item{flex:1 1 0!important}';

    expect($css)->toContain($stretch);
});

it('writes names in an interface font, not the theme’s article font', function (): void {
    expect(Styles::css(Config::fromSettings([])))->toContain('font-family:system-ui');
});

it('draws with the theme’s tokens, so it fits any theme', function (): void {
    $css = Styles::css(Config::fromSettings([]));

    expect($css)->toContain('var(--teme-accent')
        ->toContain('var(--teme-on-accent')
        ->toContain('var(--teme-contrast')
        ->toContain('var(--teme-space-2');
});

it('switches between the main and phone sets at the chosen width', function (): void {
    $css = Styles::css(Config::fromSettings(['phone_set' => true, 'phone_networks' => [['network' => 'sms']], 'phone_width' => 700]));

    expect($css)->toContain('@media (max-width:699.98px){.sharely__set--main{display:none}}')
        ->toContain('@media (min-width:700px){.sharely__set--phone{display:none}}');
});

it('shows focus, respects reduced motion and hides itself in print', function (): void {
    $css = Styles::css(Config::fromSettings([]));

    expect($css)->toContain(':focus-visible')
        ->toContain('@media (prefers-reduced-motion:reduce)')
        ->toContain('@media print{.sharely');
});

it('writes the rules in resources/css/buttons.css, and nothing else', function (): void {
    exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg(dirname(__DIR__, 2).'/tools/styles.php').' --check', $out, $status);

    expect($status)->toBe(0, 'Run php tools/styles.php: src/Render/Sheet.php is out of date.');
});

it('never closes its style element early', function (): void {
    expect(Styles::css(Config::fromSettings([])))->not->toContain('</style');
});
