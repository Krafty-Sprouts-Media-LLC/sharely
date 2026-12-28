<?php

/**
 * Works out how well two colors read against each other, as WCAG measures
 * it, so a button's text is always the color that reads best on it.
 *
 * @package KraftySprouts\Sharely
 * @since 1.0.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Networks;

/**
 * Works out how well two colors read against each other, as WCAG measures
 * it, so a button's text is always the color that reads best on it.
 *
 * @since 1.0.0
 */
final class Contrast
{
    /**
     * The color, moved toward another only as far as it takes to reach the
     * contrast asked for: unchanged when it reads well already.
     *
     * @param  string  $toward  the color it moves toward, usually black or white
     * @param  string  $against  what it is read against
     *
     * @since 1.2.0
     */
    public static function adjust(string $hex, string $toward, string $against, float $ratio): string
    {
        for ($share = 0; $share < 100; $share += 2) {
            $color = self::mix($hex, $toward, $share / 100);

            if (self::ratio($color, $against) >= $ratio) {
                return $color;
            }
        }

        return $toward;
    }

    /**
     * Two #rrggbb colors mixed, $share of the second from 0 to 1, as CSS's
     * color-mix in srgb does.
     *
     * @since 1.2.0
     */
    public static function mix(string $a, string $b, float $share): string
    {
        $out = '#';

        foreach ([1, 3, 5] as $at) {
            $from = hexdec(substr($a, $at, 2));
            $out .= str_pad(dechex((int) round($from + (hexdec(substr($b, $at, 2)) - $from) * $share)), 2, '0', STR_PAD_LEFT);
        }

        return $out;
    }

    /**
     * The contrast ratio of two #rrggbb colors, from 1 to 21.
     *
     * @since 1.0.0
     */
    public static function ratio(string $a, string $b): float
    {
        $la = self::luminance($a);
        $lb = self::luminance($b);

        return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
    }

    /**
     * How light a #rrggbb color is, from 0 (black) to 1 (white).
     *
     * @since 1.0.0
     */
    public static function luminance(string $hex): float
    {
        $hex = ltrim($hex, '#');
        $sum = 0.0;

        foreach ([0 => 0.2126, 2 => 0.7152, 4 => 0.0722] as $at => $weight) {
            $c = hexdec(substr($hex, $at, 2)) / 255;
            $sum += $weight * ($c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4);
        }

        return $sum;
    }
}
