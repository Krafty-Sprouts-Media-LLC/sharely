<?php

/**
 * Answers /sharely/preview: a sample article's buttons drawn with settings
 * that aren't saved yet, for the admin's Buttons screen alone.
 *
 * @package KraftySprouts\Sharely
 * @since 1.3.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Routes;

use KraftySprouts\Sharely\Admin\ButtonsScreen;
use KraftySprouts\Sharely\Render\Sample;
use KraftySprouts\Sharely\Sharing\Config;
use KraftySprouts\Sharely\Store\State;
use Teme\Contracts\Routes\PublicRequest;
use Teme\Contracts\Routes\PublicResponse;
use Teme\Contracts\Routes\PublicRoute;

/**
 * Answers /sharely/preview: a sample article's buttons drawn with settings
 * that aren't saved yet, over the saved ones. It is a route because an
 * admin page's own action may answer only 4 KB, and drawn buttons are more.
 * Only the Buttons screen has the token it asks for; anyone else gets not
 * found. It reads no article, stores nothing, and every value is checked as
 * a saved one is.
 *
 * @since 1.3.0
 */
final class PreviewRoute implements PublicRoute
{
    /** @since 1.3.0 */
    public function handle(PublicRequest $request): PublicResponse
    {
        return self::answer(new Guard(new SiteKeys), $request, (array) (new State)->get(State::SETTINGS, []));
    }

    /**
     * @param  array<string, mixed>  $saved  the saved settings the sent ones go over
     *
     * @since 1.3.0
     */
    public static function answer(Guard $guard, PublicRequest $request, array $saved): PublicResponse
    {
        $token = $request->query['t'] ?? '';

        if (! is_string($token) || ! $guard->validPreviewToken($token)) {
            return Answers::notFound();
        }

        $sent = is_string($request->query['v'] ?? null) ? json_decode($request->query['v'], true, 8) : null;
        $config = Config::fromSettings([...$saved, ...ButtonsScreen::accepted(is_array($sent) ? $sent : [])]);

        return new PublicResponse(200, 'application/json; charset=utf-8', (string) json_encode(Sample::draw($config), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), Answers::NOINDEX);
    }
}
