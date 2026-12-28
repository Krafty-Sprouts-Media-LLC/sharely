<?php

/**
 * Answers one small inline SVG per network or interface glyph.
 *
 * @package KraftySprouts\Sharely
 * @since 1.0.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Networks;

/**
 * Answers one small inline SVG per network or interface glyph: each
 * network's own mark, and glyphs drawn for Sharely for what isn't a brand,
 * such as email or copy. They take their color from the text around them
 * (currentColor).
 *
 * @since 1.0.0
 */
final class Icons
{
    /**
     * The opening tag every icon shares: decorative, hidden from screen
     * readers, never a tab stop.
     *
     * @since 1.0.0
     */
    private const string OPEN = '<svg class="sharely-icon" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true" focusable="false">';

    /**
     * The id drawn for any id Sharely has no mark for.
     *
     * @since 1.0.0
     */
    private const string FALLBACK = 'share';

    /** @var array<string, string>|null */
    private static ?array $marks = null;

    /**
     * The icon for a network or glyph id; the share glyph for an unknown id.
     *
     * @since 1.0.0
     */
    public static function svg(string $id): string
    {
        $marks = self::marks();

        return self::OPEN.($marks[$id] ?? $marks[self::FALLBACK]).'</svg>';
    }

    /**
     * The inner markup of every icon, by id.
     *
     * @return array<string, string>
     *
     * @since 1.0.0
     */
    private static function marks(): array
    {
        if (self::$marks !== null) {
            return self::$marks;
        }

        return self::$marks = [
            ...array_map(self::fill(...), Marks::ALL),
            // An envelope.
            'email' => self::line('M4 4.5h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-11a2 2 0 0 1 2-2zM2.5 7l9.5 6.5L21.5 7'),
            // A speech bubble with three dots.
            'sms' => '<path fill-rule="evenodd" d="M4 3h16a3 3 0 0 1 3 3v9.5a3 3 0 0 1-3 3h-8.5L6 22.5v-4H4a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3z'
                .self::circle(7.2, 10.8, 1.5).self::circle(12, 10.8, 1.5).self::circle(16.8, 10.8, 1.5).'"/>',
            // A printer with a sheet in and a sheet out.
            'print' => self::line('M6 8.5V2h12v6.5M6 18H4a2 2 0 0 1-2-2v-5.5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2V16a2 2 0 0 1-2 2h-2M6 14h12v8H6z'),
            // Two joined links of a chain.
            'copy' => self::line('M10 13.5a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7.1-7.1L11.700 5.600M14 10.500a5 5 0 0 0-7.500-.500l-3 3a5 5 0 0 0 7.100 7.100l1.700-1.700'),
            // An open box with an arrow rising out of it.
            'sheet' => self::line('M7.5 10H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1.5M12 15.5V2M7.5 6.500L12 2l4.500 4.500'),
            // A globe, for a profile somewhere Sharely doesn't know.
            'custom' => self::line(self::circle(12, 12, 10).'M2 12h20M12 2c5.500 5.500 5.500 14.500 0 20M12 2c-5.500 5.500-5.500 14.500 0 20'),
            // Three dots in a row.
            'more' => self::fill(self::circle(4, 12, 2.2).self::circle(12, 12, 2.2).self::circle(20, 12, 2.2)),
            // Three joined nodes.
            'share' => self::line('M6 12l12-7M6 12l12 7').self::fill(self::circle(18, 5, 2.8).self::circle(6, 12, 2.8).self::circle(18, 19, 2.8)),
            // An even cross.
            'close' => self::line('M6 6l12 12M18 6L6 18', 2.2),
            // A push pin.
            'pin' => self::fill('M8.5 3h7v1.5l-1.5 1V10l3 3v1.5H7V13l3-3V5.5l-1.5-1zM11.2 14.5h1.6l-.8 6.5z'),
            // A check mark.
            'check' => self::line('M4 12.500l5.500 5.500L20.500 6', 2.6),
        ];
    }

    /**
     * A filled path.
     *
     * @since 1.0.0
     */
    private static function fill(string $d): string
    {
        return '<path d="'.$d.'"/>';
    }

    /**
     * A stroked path with round ends and corners.
     *
     * @since 1.0.0
     */
    private static function line(string $d, float $width = 2.0): string
    {
        return '<path fill="none" stroke="currentColor" stroke-width="'.$width.'" stroke-linecap="round" stroke-linejoin="round" d="'.$d.'"/>';
    }

    /**
     * A circle as path data, drawn as two half arcs.
     *
     * @since 1.0.0
     */
    private static function circle(float $cx, float $cy, float $r): string
    {
        return 'M'.round($cx - $r, 2).' '.$cy.'a'.$r.' '.$r.' 0 1 0 '.round(2 * $r, 2).' 0a'.$r.' '.$r.' 0 1 0 '.round(-2 * $r, 2).' 0z';
    }
}
