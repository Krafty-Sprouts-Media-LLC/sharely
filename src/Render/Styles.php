<?php

/**
 * Sharely's stylesheet, drawn with the active theme's tokens (its accent,
 * text color, rules, spacing and type steps) so the buttons fit any theme,
 * with each network's color and the phone width from the settings.
 *
 * @package KraftySprouts\Sharely
 * @since 1.0.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Render;

use KraftySprouts\Sharely\Networks\Networks;
use KraftySprouts\Sharely\Networks\Palette;
use KraftySprouts\Sharely\Sharing\Config;

/**
 * Sharely's stylesheet, drawn with the active theme's tokens (its accent,
 * text color, rules, spacing and type steps) so the buttons fit any theme,
 * with each network's color and the phone width from the settings.
 *
 * The rules themselves are in resources/css/buttons.css; Sheet holds them
 * ready to write into a page. This class adds what the settings decide.
 *
 * @since 1.0.0
 */
final class Styles
{
    /**
     * The CSS for the buttons the settings show, plus the extra files of the
     * scripts named (highlight, pins, dialog).
     *
     * @param  list<string>  $extras
     *
     * @since 1.0.0
     */
    public static function css(Config $config, array $extras = []): string
    {
        $css = Sheet::CSS;

        foreach (array_unique([...$config->allNetworks(), ...$config->highlightNetworks, ...array_column($config->follow, 'network')]) as $id) {
            $network = Networks::find($id);

            if ($network !== null) {
                $css .= Palette::css('.sharely--brand .sharely__btn--'.$id, $network->color);
            }
        }

        if ($config->colors === 'custom') {
            $css .= Palette::css('.sharely--custom .sharely__btn', $config->customColor, chosen: true);
        }

        $custom = 0;

        foreach ($config->follow as $profile) {
            if ($profile['network'] === 'custom') {
                $css .= Palette::css('.sharely--brand .sharely__btn--custom-'.(++$custom), (string) ($profile['color'] ?? ''), chosen: true);
            }
        }

        if ($config->phoneNetworks !== []) {
            $w = $config->phoneWidth;
            $css .= '@media (max-width:'.($w - 0.02).'px){.sharely__set--main{display:none}}'
                .'@media (min-width:'.$w.'px){.sharely__set--phone{display:none}}';
        }

        foreach ($extras as $extra) {
            $file = dirname(__DIR__, 2).'/resources/css/'.basename($extra).'.css';

            if (is_file($file)) {
                $css .= (string) file_get_contents($file);
            }
        }

        return str_ireplace('</style', '<\/style', $css);
    }
}
