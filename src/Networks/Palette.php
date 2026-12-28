<?php

/**
 * Works out the shades one button color needs on a light and on a dark
 * page, each readable, and writes them as CSS.
 *
 * @package KraftySprouts\Sharely
 * @since 1.2.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Networks;

/**
 * Works out the shades one button color needs on a light and on a dark page.
 * A brand keeps white on its own color, deepened only until white reads: 3 to
 * 1 for an icon alone, 4.5 to 1 beside a name or a number (WCAG AA).
 *
 * Each set of shades is `c`, the color behind an icon; `t`, behind words;
 * `on`, what is drawn on both; and `ink`, the color itself as an icon or
 * words on the page or on a light tint of it.
 *
 * @since 1.2.0
 */
final class Palette
{
    /** The darkest page a light theme is taken to have. @since 1.2.0 */
    public const string LIGHT_PAGE = '#f4f0e8';

    /** The lightest page a dark theme is taken to have. @since 1.2.0 */
    public const string DARK_PAGE = '#26282c';

    /** What is drawn on a light button. @since 1.2.0 */
    private const string BLACK = '#111111';

    /** A black brand's color on a dark page, where black would vanish. @since 1.2.0 */
    private const string PALE = '#eceff1';

    /**
     * The shades for a light page.
     *
     * @param  bool  $chosen  a color a person picked: a light one is kept, with black on it, where a brand's is deepened
     * @return array{c: string, t: string, on: string, ink: string}
     *
     * @since 1.2.0
     */
    public static function light(string $hex, bool $chosen = false): array
    {
        $keep = $chosen && Contrast::luminance($hex) > 0.4;
        $c = $keep ? $hex : Contrast::adjust($hex, '#000000', '#ffffff', 3.0);

        return [
            'c' => $c,
            't' => $keep ? $hex : Contrast::adjust($hex, '#000000', '#ffffff', 4.5),
            'on' => $keep ? self::BLACK : '#ffffff',
            // Read against the tint the stylesheet mixes from `c`.
            'ink' => Contrast::adjust($hex, '#000000', Contrast::mix(self::LIGHT_PAGE, $c, 0.12), 4.5),
        ];
    }

    /**
     * The shades for a dark page: a black brand turns light, any other keeps
     * its color.
     *
     * @param  bool  $chosen  a color a person picked
     * @return array{c: string, t: string, on: string, ink: string}
     *
     * @since 1.2.0
     */
    public static function dark(string $hex, bool $chosen = false): array
    {
        $black = Contrast::luminance($hex) < 0.03;
        $shades = $black ? ['c' => self::PALE, 't' => self::PALE, 'on' => self::BLACK] : self::light($hex, $chosen);

        return [
            ...$shades,
            'ink' => Contrast::adjust($black ? self::PALE : $hex, '#ffffff', Contrast::mix(self::DARK_PAGE, $shades['c'], 0.2), 4.5),
        ];
    }

    /**
     * The rules giving one kind of button its shades: on a light page, on a
     * page the theme or the reader made dark, and on one that follows a
     * device set to dark.
     *
     * @param  string  $selector  a selector without a comma
     *
     * @since 1.2.0
     */
    public static function css(string $selector, string $hex, bool $chosen = false): string
    {
        $dark = self::declarations(array_diff_assoc(self::dark($hex, $chosen), self::light($hex, $chosen)));

        return $selector.'{'.self::declarations(self::light($hex, $chosen)).'}'
            .($dark === '' ? '' : ':root[data-scheme=dark] '.$selector.'{'.$dark.'}'
                .'@media (prefers-color-scheme:dark){:root[data-scheme=auto] '.$selector.'{'.$dark.'}}');
    }

    /**
     * @since 1.2.0
     *
     * @param  array<string, string>  $shades
     */
    private static function declarations(array $shades): string
    {
        $css = '';

        foreach ($shades as $name => $color) {
            $css .= "--sharely-{$name}:{$color};";
        }

        return $css;
    }
}
