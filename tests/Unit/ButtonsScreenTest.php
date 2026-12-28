<?php

/**
 * Tests for the Buttons screen: what its preview draws, what it may save,
 * and who may ask for a preview.
 *
 * @package KraftySprouts\Sharely
 * @since 1.3.0
 */

declare(strict_types=1);

use KraftySprouts\Sharely\Admin\ButtonsScreen;
use KraftySprouts\Sharely\Render\Buttons;
use KraftySprouts\Sharely\Render\Sample;
use KraftySprouts\Sharely\Render\Styles;
use KraftySprouts\Sharely\Routes\Guard;
use KraftySprouts\Sharely\Routes\PreviewRoute;
use KraftySprouts\Sharely\Sharing\Config;
use KraftySprouts\Sharely\Tests\Support\ArrayKeys;
use Teme\Contracts\Routes\PublicRequest;

it('previews with the very buttons and stylesheet a page gets', function (): void {
    $config = Config::fromSettings(['look' => 'soft', 'align' => 'spread', 'show_counts' => true, 'floating' => 'right']);
    $drawn = Sample::draw($config);

    expect($drawn['css'])->toBe(Styles::css($config))
        ->and($drawn['inline'])->toBe((new Buttons($config))->inline(Sample::item(), Sample::COUNTS))
        ->and($drawn['floating'])->toBe((new Buttons($config))->floating(Sample::item(), Sample::COUNTS))
        ->and($drawn['position'])->toBe('above')
        ->and($drawn['edge'])->toBe('right');
});

it('previews nothing where nothing would show', function (): void {
    $drawn = Sample::draw(Config::fromSettings(['inline_position' => 'none', 'floating' => 'none']));

    expect($drawn['inline'])->toBe('')->and($drawn['floating'])->toBe('')->and($drawn['follow'])->toBe('');
});

it('saves only the settings the screen shows, each as its own type', function (): void {
    expect(ButtonsScreen::accepted([
        'look' => 'soft', 'show_counts' => true, 'min_count' => '25', 'heading' => ' Pass it on ', 'custom_color' => '#112233',
        'facebook_token' => 'nope', 'networks' => [['network' => 'x']], 'made_up' => 1, 'colors' => ['brand'],
    ]))->toEqual(['look' => 'soft', 'show_counts' => true, 'min_count' => 25, 'heading' => 'Pass it on', 'custom_color' => '#112233']);
});

it('gives the screen every choice with its words, from the manifest', function (): void {
    $choices = ButtonsScreen::choices();

    expect(array_keys($choices['look']))->toBe(['classic', 'soft', 'joined', 'outline', 'quiet', 'site'])
        ->and($choices['align']['spread'])->toBe('Spread out')
        ->and($choices['inline_position'])->toHaveKey('none');
});

it('draws each look with real buttons for the screen to show', function (): void {
    $looks = ButtonsScreen::looks(Config::fromSettings(['networks' => [['network' => 'reddit'], ['network' => 'x']]]));

    expect(array_keys($looks['html']))->toBe(['classic', 'soft', 'joined', 'outline', 'quiet', 'site'])
        ->and($looks['html']['soft'])->toContain('sharely--look-soft')->toContain('sharely__btn--reddit')
        ->and($looks['html']['site'])->toContain('sharely--accent')
        ->and($looks['css'])->toContain('.sharely__btn--reddit');
});

function askPreview(Guard $guard, array $query): Teme\Contracts\Routes\PublicResponse
{
    return PreviewRoute::answer($guard, new PublicRequest('GET', '/sharely/preview', [], $query, [], '', '127.0.0.1'), ['heading' => 'Saved']);
}

it('answers a preview only to the screen, over the saved settings', function (): void {
    $guard = new Guard(new ArrayKeys);
    $answer = askPreview($guard, ['t' => $guard->previewToken(), 'v' => (string) json_encode(['look' => 'joined'])]);
    $data = json_decode($answer->body, true);

    expect($answer->status)->toBe(200)
        ->and($answer->contentType)->toStartWith('application/json')
        ->and($answer->headers['x-robots-tag'])->toContain('noindex')
        ->and($data['inline'])->toContain('sharely--look-joined')->toContain('Saved');
});

it('refuses a preview with no token, a wrong one, or when the cache is down', function (): void {
    $guard = new Guard(new ArrayKeys);

    expect(askPreview($guard, ['v' => '{}'])->status)->toBe(404)
        ->and(askPreview($guard, ['t' => str_repeat('0', 32), 'v' => '{}'])->status)->toBe(404)
        ->and(askPreview(new Guard(new ArrayKeys(broken: true)), ['t' => '', 'v' => '{}'])->status)->toBe(404);
});

it('previews the saved settings when what is sent makes no sense', function (): void {
    $guard = new Guard(new ArrayKeys);

    expect(askPreview($guard, ['t' => $guard->previewToken(), 'v' => 'not json'])->body)->toContain('sharely--look-classic');
});
