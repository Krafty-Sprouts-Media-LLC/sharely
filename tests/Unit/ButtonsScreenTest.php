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
use KraftySprouts\Sharely\Sharing\Declared;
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
        'facebook_token' => 'nope', 'follow' => ['x'], 'made_up' => 1, 'colors' => ['brand'], 'networks' => 'x',
    ]))->toEqual(['look' => 'soft', 'show_counts' => true, 'min_count' => 25, 'heading' => 'Pass it on', 'custom_color' => '#112233']);
});

it('saves the networks in the order sent, as the rows Teme keeps, each once and only ones Sharely shares to', function (): void {
    expect(ButtonsScreen::accepted([
        'networks' => ['reddit', 'x', 'reddit', 'instagram', 'made-up', 7, 'copy'],
        'phone_networks' => ['sheet', 'whatsapp'],
    ]))->toBe([
        'networks' => [['network' => 'reddit'], ['network' => 'x'], ['network' => 'copy']],
        'phone_networks' => [['network' => 'sheet'], ['network' => 'whatsapp']],
    ]);
});

it('gives the screen every network to choose from, and the ones chosen in their order', function (): void {
    $props = ButtonsScreen::props(['networks' => [['network' => 'vk'], ['network' => 'x']]], '', 'token');

    expect(array_column($props['networks'], 'id'))->toBe(array_keys(Declared::settings()['networks']['fields'][0]['options']))
        ->and($props['networks'][0])->toHaveKeys(['id', 'name', 'icon', 'color'])
        ->and($props['values']['networks'])->toBe(['vk', 'x'])
        // The phones' own set is offered before it is turned on.
        ->and($props['values']['phone_networks'])->toBe(['sheet', 'whatsapp', 'x', 'facebook', 'copy']);
});

it('previews networks that aren’t saved yet, in their order', function (): void {
    $guard = new Guard(new ArrayKeys);
    $body = json_decode(askPreview($guard, ['t' => $guard->previewToken(), 'v' => (string) json_encode(['networks' => ['reddit', 'vk']])])->body, true);

    expect($body['inline'])->toContain('sharely__btn--reddit')->toContain('sharely__btn--vk')->not->toContain('sharely__btn--facebook')
        ->and(strpos($body['inline'], 'sharely__btn--reddit'))->toBeLessThan(strpos($body['inline'], 'sharely__btn--vk'));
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
