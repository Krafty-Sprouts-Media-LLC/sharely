<?php

/**
 * Draws a sample article's buttons for the admin's preview, with the same
 * classes a page uses.
 *
 * @package KraftySprouts\Sharely
 * @since 1.3.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Render;

use KraftySprouts\Sharely\Sharing\Config;
use KraftySprouts\Sharely\Sharing\SharedItem;

/**
 * Draws a sample article's buttons for the admin's preview, with the same
 * classes a page uses, so what someone sees while choosing is what readers
 * get. The counts are made up.
 *
 * @since 1.3.0
 */
final class Sample
{
    /** Made-up counts, so a look with counts can be judged before anyone shares. @since 1.3.0 */
    public const array COUNTS = ['x' => 312, 'facebook' => 1500, 'bluesky' => 148, 'whatsapp' => 910, 'pinterest' => 741, 'linkedin' => 86, 'reddit' => 57];

    /**
     * The pieces of a page these settings draw, each empty where nothing shows.
     *
     * @return array{css: string, inline: string, position: string, floating: string, edge: string, follow: string}
     *
     * @since 1.3.0
     */
    public static function draw(Config $config): array
    {
        $buttons = new Buttons($config);

        return [
            'css' => Styles::css($config),
            'inline' => $config->inlinePosition === 'none' ? '' : $buttons->inline(self::item(), self::COUNTS),
            'position' => $config->inlinePosition,
            'floating' => $config->floating === 'none' ? '' : $buttons->floating(self::item(), self::COUNTS),
            'edge' => $config->floating,
            'follow' => $config->followPlace === 'none' ? '' : Follow::html($config, ''),
        ];
    }

    /** @since 1.3.0 */
    public static function item(): SharedItem
    {
        return new SharedItem('01jz0000000000000000000000', 'https://example.com/', __('A sample article'));
    }
}
