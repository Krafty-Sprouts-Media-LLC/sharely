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
 * A button's shades come from its color (`--sharely-c`, `-t`, `-on` and
 * `-ink`, see Palette); its look only says how they are used, as the ground
 * (`--sharely-bg`), what is on it (`--sharely-fg`) and the line around it.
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
        $css = self::base();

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

    /** @since 1.0.0 */
    private static function base(): string
    {
        return <<<'CSS'
.sharely-vh{position:absolute!important;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0}
.sharely{--sharely-gap:var(--teme-space-2,.5rem);--sharely-h:2.5rem;--sharely-radius:.5rem;--sharely-tint:12%;margin-block:var(--teme-space-4,1.5rem);font-size:.875rem;line-height:1.2}
:root[data-scheme=dark] .sharely{--sharely-tint:20%}
@media (prefers-color-scheme:dark){:root[data-scheme=auto] .sharely{--sharely-tint:20%}}
.sharely--small{--sharely-h:2rem;font-size:.8125rem}.sharely--large{--sharely-h:3rem;font-size:1rem}
.sharely--square{--sharely-radius:0}.sharely--pill,.sharely--circle{--sharely-radius:999px}
.sharely__heading{margin:0 0 var(--teme-space-2,.5rem);font-family:var(--teme-font-heading,inherit);font-size:var(--teme-step-0,1rem);font-weight:700;color:var(--teme-contrast,inherit)}
.sharely__row{display:flex;align-items:center;gap:var(--teme-space-3,.75rem)}
.sharely__list{display:flex;flex-wrap:wrap;gap:var(--sharely-gap);margin:0;padding:0;list-style:none}
.sharely__item{display:flex;margin:0;padding:0}
.sharely__item:has(>[hidden]){display:none}
.sharely__btn{--sharely-c:var(--teme-contrast,#1f2937);--sharely-t:var(--sharely-c);--sharely-on:var(--teme-base,#fff);--sharely-ink:var(--teme-contrast,#1f2937);--sharely-fill:var(--sharely-c);--sharely-bg:var(--sharely-fill);--sharely-fg:var(--sharely-on);--sharely-line:transparent;position:relative;box-sizing:border-box;display:inline-flex;align-items:center;justify-content:center;gap:.5em;min-width:max(var(--sharely-h),24px);min-height:max(var(--sharely-h),24px);margin:0;padding:0;border:0;border-radius:var(--sharely-radius);background:var(--sharely-bg);box-shadow:inset 0 0 0 1.5px var(--sharely-line);color:var(--sharely-fg);font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",sans-serif;font-size:inherit;font-weight:600;line-height:1;text-decoration:none;white-space:nowrap;cursor:pointer;-webkit-tap-highlight-color:transparent;transition:background-color .16s ease,color .16s ease,box-shadow .16s ease,transform .14s cubic-bezier(.2,0,0,1)}
.sharely__btn[hidden]{display:none}
.sharely__btn:active{transform:scale(.96)}
.sharely__btn:focus-visible{outline:3px solid var(--teme-contrast,#111);outline-offset:2px;z-index:2}
.sharely-icon{width:1.25em;height:1.25em;flex:none;fill:currentColor}
.sharely__btn .sharely-icon{width:calc(var(--sharely-h)*.45);height:calc(var(--sharely-h)*.45)}
.sharely__btn:is(.sharely__btn--email,.sharely__btn--sms,.sharely__btn--print,.sharely__btn--copy,.sharely__btn--sheet,.sharely__btn--more) .sharely-icon{width:calc(var(--sharely-h)*.5);height:calc(var(--sharely-h)*.5)}
.sharely__btn .sharely-icon--done{display:none}
.sharely__btn.is-done .sharely-icon:not(.sharely-icon--done){display:none}.sharely__btn.is-done .sharely-icon--done{display:block}
.sharely--accent .sharely__btn{--sharely-c:var(--teme-accent,#2563eb);--sharely-on:var(--teme-on-accent,#fff);--sharely-ink:color-mix(in srgb,var(--teme-accent,#2563eb) 80%,var(--teme-contrast,#111))}
.sharely--labels .sharely__btn{--sharely-fill:var(--sharely-t);padding:0 1em 0 .8em}
.sharely--labels .sharely__btn .sharely-icon{width:calc(var(--sharely-h)*.42);height:calc(var(--sharely-h)*.42)}
.sharely__count{font-size:.875em;font-variant-numeric:tabular-nums}
.sharely--counted .sharely__btn{--sharely-fill:var(--sharely-t)}
.sharely--counted.sharely--icons .sharely__btn{flex-direction:column;gap:.1875rem;min-width:calc(var(--sharely-h) + .5rem);min-height:calc(var(--sharely-h) + .75rem)}
.sharely--counted.sharely--icons .sharely__count{font-size:.6875rem}
.sharely--counted.sharely--icons:is(.sharely--pill,.sharely--circle){--sharely-radius:1rem}
.sharely--look-soft .sharely__btn{--sharely-bg:color-mix(in srgb,var(--sharely-c) var(--sharely-tint),var(--teme-base,#fff));--sharely-fg:var(--sharely-ink)}
.sharely--look-outline .sharely__btn{--sharely-bg:transparent;--sharely-fg:var(--sharely-ink);--sharely-line:color-mix(in srgb,var(--sharely-ink) 45%,transparent)}
.sharely--look-quiet .sharely__btn{--sharely-bg:transparent;--sharely-fg:color-mix(in srgb,var(--teme-contrast,#111) 78%,var(--teme-base,#fff))}
.sharely--look-classic.sharely--plain .sharely__btn{--sharely-bg:transparent;--sharely-fg:var(--sharely-ink);--sharely-line:var(--teme-rule,currentColor)}
.sharely .sharely__btn--more{--sharely-c:var(--teme-contrast,#1f2937);--sharely-t:var(--sharely-c);--sharely-on:var(--teme-base,#fff);--sharely-ink:var(--teme-contrast,#1f2937);list-style:none}
.sharely--look-classic:not(.sharely--plain) .sharely__btn--more,.sharely--look-joined .sharely__btn--more{--sharely-bg:color-mix(in srgb,var(--teme-contrast,#111) 12%,var(--teme-base,#fff));--sharely-fg:var(--teme-contrast,#111)}
.sharely__btn--more::-webkit-details-marker{display:none}
@media (hover:hover){.sharely__btn:hover{background:color-mix(in srgb,var(--sharely-bg) 80%,#707070)}:is(.sharely--look-soft,.sharely--look-outline) .sharely__btn:hover{background:var(--sharely-fill);color:var(--sharely-on);box-shadow:none}.sharely--look-quiet .sharely__btn:hover{background:color-mix(in srgb,var(--sharely-c) var(--sharely-tint),var(--teme-base,#fff));color:var(--sharely-ink)}.sharely--look-classic.sharely--plain .sharely__btn:hover{background:none;box-shadow:inset 0 0 0 1.5px var(--teme-contrast,#111)}}
.sharely--look-joined :is(.sharely__list--main,.sharely__list--phone){--sharely-gap:0px}
.sharely--look-joined :is(.sharely__list--main,.sharely__list--phone)>.sharely__item .sharely__btn{border-radius:0;min-width:calc(var(--sharely-h)*1.25)}
.sharely--look-joined .sharely__btn:active{transform:none}
@media (max-width:30rem){.sharely--look-joined.sharely--icons.sharely--inline :is(.sharely__list--main,.sharely__list--phone){flex-wrap:nowrap}.sharely--look-joined.sharely--icons.sharely--inline :is(.sharely__list--main,.sharely__list--phone)>.sharely__item{flex:0 1 calc(var(--sharely-h)*1.25);min-width:0}.sharely--look-joined.sharely--icons.sharely--inline :is(.sharely__list--main,.sharely__list--phone)>.sharely__item :is(.sharely__btn,.sharely__more){min-width:0;width:100%}.sharely--look-joined.sharely--icons.sharely--inline .sharely__row>:not(.sharely__total){flex:1;min-width:0}}
.sharely--look-joined :is(.sharely__list--main,.sharely__list--phone)>.sharely__item:first-child .sharely__btn{border-start-start-radius:var(--sharely-radius);border-end-start-radius:var(--sharely-radius)}
.sharely--look-joined :is(.sharely__list--main,.sharely__list--phone)>.sharely__item:last-child .sharely__btn{border-start-end-radius:var(--sharely-radius);border-end-end-radius:var(--sharely-radius)}
.sharely--look-joined.sharely--floating:not(.sharely--bar) .sharely__list>.sharely__item:first-child .sharely__btn{border-radius:var(--sharely-radius) var(--sharely-radius) 0 0}
.sharely--look-joined.sharely--floating:not(.sharely--bar) .sharely__list>.sharely__item:last-child .sharely__btn{border-radius:0 0 var(--sharely-radius) var(--sharely-radius)}
.sharely--align-center :is(.sharely__row,.sharely__list){justify-content:center}.sharely--align-center .sharely__heading{text-align:center}
.sharely--align-end :is(.sharely__row,.sharely__list){justify-content:flex-end}.sharely--align-end .sharely__heading{text-align:end}
:is(.sharely--align-spread,.sharely--align-fill) .sharely__row>:not(.sharely__total){flex:1}
.sharely--align-spread .sharely__list{justify-content:space-between}
.sharely--look-joined:is(.sharely--align-spread,.sharely--align-fill) :is(.sharely__list--main,.sharely__list--phone)>.sharely__item{flex:1 1 0!important}.sharely--look-joined:is(.sharely--align-spread,.sharely--align-fill) :is(.sharely__list--main,.sharely__list--phone)>.sharely__item :is(.sharely__btn,.sharely__more){width:100%}
.sharely--align-fill .sharely__list>.sharely__item{flex:1 1 auto}.sharely--align-fill .sharely__btn,.sharely--align-fill .sharely__more{width:100%}
.sharely--icons .sharely__label,.sharely--circle .sharely__label{display:none;position:absolute;bottom:calc(100% + .375rem);left:50%;z-index:30;padding:.375rem .5rem;border-radius:.375rem;background:var(--teme-contrast,#111);color:var(--teme-base,#fff);font-size:.75rem;font-weight:500;translate:-50% 0;pointer-events:none}
.sharely--circle .sharely__btn{padding:0}
@media (hover:hover){:is(.sharely--icons,.sharely--circle) .sharely__btn:hover>.sharely__label{display:block;animation:sharely-name .12s .25s both}}
:is(.sharely--icons,.sharely--circle) .sharely__btn:focus-visible>.sharely__label{display:block}
@keyframes sharely-name{from{opacity:0}}
.sharely--floating .sharely__label{bottom:auto;top:50%;left:calc(100% + .5rem);translate:0 -50%}
.sharely--at-right .sharely__label{left:auto;right:calc(100% + .5rem)}
.sharely--bar .sharely__label{top:auto;bottom:calc(100% + .375rem);left:50%;translate:-50% 0}
.sharely__more{position:relative}
.sharely__more[open]>.sharely__list{position:absolute;z-index:20;inset-inline-start:0;top:calc(100% + .5rem);width:max-content;min-width:12rem;gap:.125rem;padding:.375rem;flex-direction:column;flex-wrap:nowrap;background:var(--teme-base,#fff);border:1px solid var(--teme-rule,#ddd);border-radius:.75rem;box-shadow:0 .5rem 1.5rem rgb(0 0 0/.18)}
.sharely__item--late .sharely__more[open]>.sharely__list{inset-inline:auto 0}
.sharely .sharely__more>.sharely__list .sharely__btn{--sharely-bg:transparent;--sharely-fg:var(--sharely-ink);--sharely-line:transparent;flex-direction:row;width:100%;min-height:2.5rem;gap:.75em;justify-content:flex-start;padding:0 .75rem;border-radius:.5rem}
.sharely .sharely__more[open]>.sharely__list .sharely__btn:hover{background:color-mix(in srgb,var(--sharely-c) var(--sharely-tint),var(--teme-base,#fff));color:var(--sharely-ink)}
.sharely .sharely__more[open]>.sharely__list .sharely__label{display:block;position:static;padding:0;background:none;color:var(--teme-contrast,#111);font-size:.875rem;translate:none;animation:none}
.sharely .sharely__more[open]>.sharely__list .sharely__count{margin-inline-start:auto;color:var(--teme-contrast,#111);font-size:.75rem}
@media (max-width:30rem){.sharely__more[open]>.sharely__list,.sharely__item--late .sharely__more[open]>.sharely__list{position:fixed;inset:auto 1rem 1rem;z-index:1000;width:auto;max-height:70vh;overflow:auto}}
.sharely__btn--one{list-style:none;padding:0 1.1em 0 .9em!important}.sharely__btn--one::-webkit-details-marker{display:none}
.sharely .sharely__btn--one>.sharely__label{display:inline!important;position:static;padding:0;background:none;color:inherit;font-size:inherit;font-weight:600;translate:none;animation:none!important}
.sharely--counted.sharely--icons .sharely__btn--one{flex-direction:row;gap:.5em;min-height:var(--sharely-h)}
.sharely__total{flex:none;display:grid;gap:.1875rem;margin:0;color:var(--teme-muted,inherit);font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",sans-serif;font-size:.75rem;line-height:1;text-align:center}
.sharely__total-number{color:var(--teme-contrast,inherit);font-size:1.25rem;font-weight:700;font-variant-numeric:tabular-nums}
.sharely--floating{margin:0}
.sharely--floating .sharely__row,.sharely--floating .sharely__list{flex-direction:column;flex-wrap:nowrap;align-items:center}
.sharely--bar .sharely__row,.sharely--bar .sharely__list{flex-direction:row;justify-content:center}
.sharely-follow{--sharely-h:2.5rem}
@media (prefers-reduced-motion:reduce){.sharely__btn{transition:none;animation:none}.sharely__btn:active{transform:none}.sharely__label{animation:none!important}}
@media print{.sharely,.sharely-follow{display:none!important}}
CSS;
    }
}
