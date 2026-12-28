<?php

/**
 * The data and the save behind the Buttons screen, where people choose how
 * the share buttons look and where they show, with a preview beside.
 *
 * @package KraftySprouts\Sharely
 * @since 1.3.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Admin;

use KraftySprouts\Sharely\Networks\Icons;
use KraftySprouts\Sharely\Networks\Networks;
use KraftySprouts\Sharely\Networks\Palette;
use KraftySprouts\Sharely\Render\Buttons;
use KraftySprouts\Sharely\Render\Sample;
use KraftySprouts\Sharely\Render\Styles;
use KraftySprouts\Sharely\Sharing\Config;
use KraftySprouts\Sharely\Sharing\Declared;
use KraftySprouts\Sharely\Sharing\Values;

/**
 * The data and the save behind the Buttons screen. Its settings are the ones
 * on Sharely's Settings tab: this only shows them another way, and saves
 * them through the same checks.
 *
 * @since 1.3.0
 */
final class ButtonsScreen
{
    /** The settings the screen shows, each declared in the manifest. @since 1.3.0 */
    public const array KEYS = [
        'look', 'show_as', 'colors', 'custom_color', 'shape', 'align', 'size', 'labels',
        'inline_position', 'floating', 'heading', 'more_after', 'phone_set',
        'show_counts', 'counts_inline', 'counts_floating', 'show_total', 'min_count',
        'count_clicks', 'highlight', 'quote_buttons', 'pin_images',
    ];

    /**
     * What the screen draws from.
     *
     * @param  array<string, mixed>  $saved  the saved settings group
     * @param  string  $article  a published article's address to preview on, or empty for a sample page
     * @param  string  $token  what a preview is asked for with
     * @return array<string, mixed>
     *
     * @since 1.3.0
     */
    public static function props(array $saved, string $article, string $token): array
    {
        $config = Config::fromSettings($saved);

        return [
            'values' => self::values($saved),
            'choices' => self::choices(),
            'looks' => self::looks($config),
            'networks' => self::tiles($config->networks),
            'phoneNetworks' => self::tiles($config->phoneNetworks),
            'article' => $article,
            'token' => $token,
            'words' => Words::buttons(),
        ];
    }

    /**
     * The screen's settings as they are now, each in its own type.
     *
     * @param  array<string, mixed>  $saved
     * @return array<string, bool|int|string>
     *
     * @since 1.3.0
     */
    public static function values(array $saved): array
    {
        $read = new Values($saved);
        $values = [];

        foreach (self::KEYS as $key) {
            $values[$key] = match (Declared::settings()[$key]['type']) {
                'boolean' => $read->bool($key),
                'number' => $read->int($key),
                'select' => $read->choice($key),
                default => $read->string($key),
            };
        }

        return $values;
    }

    /**
     * Only the screen's settings from what was sent, each in its own type;
     * anything else is left out. Teme checks each value again when it saves.
     *
     * @param  array<array-key, mixed>  $sent
     * @return array<string, bool|int|string>
     *
     * @since 1.3.0
     */
    public static function accepted(array $sent): array
    {
        $sent = array_filter(array_intersect_key($sent, array_flip(self::KEYS)), 'is_scalar');

        return array_intersect_key(self::values($sent), $sent);
    }

    /**
     * Each select's choices with their words, by setting.
     *
     * @return array<string, array<string, string>>
     *
     * @since 1.3.0
     */
    public static function choices(): array
    {
        $choices = [];

        foreach (self::KEYS as $key) {
            $options = Declared::settings()[$key]['options'] ?? null;

            if (is_array($options)) {
                $choices[$key] = array_map(static fn (string $label): string => __($label), $options);
            }
        }

        return $choices;
    }

    /**
     * Each look as the site's own first networks would have it.
     *
     * @return array{css: string, html: array<string, string>}
     *
     * @since 1.3.0
     */
    public static function looks(Config $config): array
    {
        $networks = array_map(
            static fn (string $id): array => ['network' => $id],
            array_slice(array_values(array_diff($config->networks, ['copy', 'print', 'sheet', 'sms', 'email'])) ?: ['x', 'facebook', 'whatsapp'], 0, 5),
        );
        $html = [];

        foreach (Declared::options('look') as $look) {
            $html[$look] = (new Buttons(Config::fromSettings([
                'look' => $look, 'networks' => $networks, 'heading' => '', 'size' => 'small',
            ])))->inline(Sample::item(), []);
        }

        return ['css' => Styles::css(Config::fromSettings(['networks' => $networks])), 'html' => $html];
    }

    /**
     * Networks as tiles: a name, an icon and a color white can be read on.
     *
     * @param  list<string>  $ids
     * @return list<array{id: string, name: string, icon: string, color: string}>
     *
     * @since 1.3.0
     */
    public static function tiles(array $ids): array
    {
        return array_map(static function (string $id): array {
            $network = Networks::find($id);

            return [
                'id' => $id,
                'name' => $network?->shortLabel() ?? $id,
                'icon' => Icons::svg($id),
                'color' => Palette::light($network->color ?? '#4b5563')['t'],
            ];
        }, $ids);
    }
}
