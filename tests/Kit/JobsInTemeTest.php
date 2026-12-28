<?php

/**
 * Tests for jobs in teme.
 *
 * @package KraftySprouts\Sharely
 * @since 1.0.0
 */

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use KraftySprouts\Sharely\Admin\ImportState;
use KraftySprouts\Sharely\Admin\ReportScreen;
use KraftySprouts\Sharely\Import\NovashareImporter;
use KraftySprouts\Sharely\Routes\Guard;
use KraftySprouts\Sharely\Routes\SiteKeys;
use KraftySprouts\Sharely\Store\State;
use Teme\Testing\PluginUnderTest;
use Teme\Testing\TemeTestCase;

uses(TemeTestCase::class);

function sharelyJobs(object $test): PluginUnderTest
{
    return $test->plugin(__DIR__.'/../..');
}

it('asks only the chosen networks for counts, across the article’s addresses, and keeps the larger number', function (): void {
    $plugin = sharelyJobs($this)->enable();
    $item = $this->publish('Counted roses');
    $http = $this->outbound();
    $http->answer('hn.algolia.com', 200, ['hits' => [['url' => $item->url, 'points' => 42]]]);
    $plugin->changeSettings(['fetch_counts' => true, 'count_networks' => ['hackernews']]);

    expect($plugin->runJob('refresh-counts')->state)->toBe('finished');

    expect((int) DB::table('sharely_counts')->where('item_id', $item->id)->where('network', 'hackernews')->value('count'))->toBeGreaterThanOrEqual(42)
        ->and(collect($http->sent())->pluck('host')->unique()->values()->all())->toBe(['hn.algolia.com']);
});

it('sends nothing out while asking for counts is off', function (): void {
    $plugin = sharelyJobs($this)->enable();
    $this->publish('Quiet roses');
    $http = $this->outbound();

    expect($plugin->runJob('refresh-counts')->state)->toBe('finished');
    $http->assertNothingSent();
});

it('makes a short link with Bitly once a token is saved, sending the token only in a header', function (): void {
    $plugin = sharelyJobs($this)->enable();
    $item = $this->publish('Short roses');
    $http = $this->outbound();
    $http->answer('api-ssl.bitly.com', 200, ['link' => 'https://bit.ly/roses']);
    $plugin->changeSettings(['shortener' => 'bitly', 'bitly_token' => 'made-up-test-token']);

    expect($plugin->runJob('shorten')->state)->toBe('finished')
        ->and(DB::table('sharely_items')->where('id', $item->id)->value('short_url'))->toBe('https://bit.ly/roses');

    $sent = $http->sent('api-ssl.bitly.com')[0];
    expect($sent->url)->not->toContain('made-up-test-token')
        ->and($sent->json()['long_url'])->toBe($item->url);
});

it('saves the Sharing panel’s options for an item, and turning buttons off removes them', function (): void {
    $plugin = sharelyJobs($this)->enable();
    $item = $this->publish('Private roses');

    $run = $plugin->runJob('panel-options', ['itemId' => $item->id, 'values' => ['off' => true, 'share_text' => 'Look at these']]);

    expect($run->state)->toBe('finished')
        ->and((bool) DB::table('sharely_items')->where('id', $item->id)->value('off'))->toBeTrue()
        ->and(DB::table('sharely_items')->where('id', $item->id)->value('share_text'))->toBe('Look at these')
        ->and($this->fetch(parse_url((string) $item->url, PHP_URL_PATH))->getContent())->not->toContain('sharely--inline');
});

it('previews how an item looks on each network for the panel', function (): void {
    $plugin = sharelyJobs($this)->enable();
    $item = $this->publish(str_repeat('A very long title about roses ', 4));

    expect($plugin->runJob('panel-preview', ['itemId' => $item->id])->state)->toBe('finished');

    $preview = (new State)->get('preview:'.$item->id);
    expect($preview['lines'])->not->toBeEmpty()
        ->and(collect($preview['lines'])->firstWhere('network', 'x')['fitTitle'])->not->toBeNull();
});

it('reports share clicks by article and network', function (): void {
    sharelyJobs($this)->enable()->changeSettings([
        'count_clicks' => true,
        'networks' => [['network' => 'x'], ['network' => 'facebook']],
    ]);
    $item = $this->publish('Popular roses');
    $this->fetch('/sharely/go/x/'.$item->id);
    $this->fetch('/sharely/go/facebook/'.$item->id); // the same address, the same article: counted once in ten minutes
    $this->fetch('/sharely/go/x/'.$item->id);

    // Other articles still count: the limit is per article per address.
    $other = $this->publish('Other roses');
    $this->fetch('/sharely/go/facebook/'.$other->id);

    // An old click counts in all time, not in the last 30 days.
    DB::table('sharely_clicks')->insert(['item_id' => $item->id, 'network' => 'x', 'day' => now()->subDays(45)->format('Y-m-d'), 'clicks' => 5]);

    $report = ReportScreen::props(true);

    expect($report['recent']['clicks'])->toBe(2)
        ->and($report['all']['clicks'])->toBe(7)
        ->and($report['days'])->toHaveCount(30)
        ->and(array_sum(array_column($report['days'], 'clicks')))->toBe(2)
        ->and($report['days'][29]['clicks'])->toBe(2)
        ->and($report['all']['networks'][0]['name'])->toBe('X')
        ->and($report['all']['networks'][0]['clicks'])->toBe(6)
        ->and($report['all']['networks'][0]['icon'])->toStartWith('<svg')
        ->and($report['recent']['articles'])->toHaveCount(2)
        ->and($report['all']['articles'][0]['title'])->toBe('Popular roses')
        ->and($report['all']['articles'][0]['networks'])->toBe(['x' => 6]);
});

it('opens the Buttons screen and the report to the right people, and saves through Teme’s own checks', function (): void {
    sharelyJobs($this)->enable();
    $item = $this->publish('Roses to preview on');
    $people = ['administrator' => $this->person('administrator')->id, 'editor' => $this->person('editor')->id];
    // Each request from a session of its own: Teme signs out a session that changes hands.
    $as = fn (string $role) => tap($this)->flushSession()->actingAs(\App\Models\User::query()->findOrFail($people[$role]));

    $screen = $as('administrator')->getJson('/admin/plugin/sharely/page/buttons/data')->assertOk()->json('data');
    expect($screen['article'])->toBe($item->url)
        ->and($screen['values']['look'])->toBe('classic')
        ->and($screen['networks'][0]['name'])->toBe('X');

    $saved = $as('administrator')->postJson('/admin/plugin/sharely/page/buttons/actions/save', ['input' => ['look' => 'soft', 'heading' => 'Pass it on', 'facebook_token' => 'made-up']]);
    expect($saved->json())->toBe(['accepted' => true, 'reason' => '', 'data' => []])
        ->and(app(\Teme\Contracts\Settings\SettingsReader::class)->string('plugin.sharely', 'look'))->toBe('soft')
        ->and($this->fetch((string) parse_url((string) $item->url, PHP_URL_PATH))->getContent())->toContain('sharely--look-soft')->toContain('Pass it on');

    $as('editor')->getJson('/admin/plugin/sharely/page/buttons/data')->assertForbidden();
    $as('editor')->getJson('/admin/plugin/sharely/page/report/data')->assertOk();
    expect($as('editor')->postJson('/admin/plugin/sharely/page/report/actions/count')->json('accepted'))->toBeFalse()
        ->and(app(\Teme\Contracts\Settings\SettingsReader::class)->bool('plugin.sharely', 'count_clicks'))->toBeFalse();
});

it('saves the networks chosen on the Buttons screen, in their order, and never none', function (): void {
    sharelyJobs($this)->enable();
    $item = $this->publish('Roses to share');
    $this->actingAs(\App\Models\User::query()->findOrFail($this->person('administrator')->id));
    $save = fn (array $networks) => $this->postJson('/admin/plugin/sharely/page/buttons/actions/save', ['input' => ['networks' => $networks]])->json('accepted');

    expect($save(['reddit', 'vk', 'x']))->toBeTrue()
        ->and($this->getJson('/admin/plugin/sharely/page/buttons/data')->json('data.values.networks'))->toBe(['reddit', 'vk', 'x']);

    $page = (string) $this->fetch((string) parse_url((string) $item->url, PHP_URL_PATH))->getContent();
    expect($page)->toContain('sharely__btn--vk')->not->toContain('sharely__btn--facebook')
        ->and(strpos($page, 'class="sharely__btn sharely__btn--reddit'))->toBeLessThan(strpos($page, 'class="sharely__btn sharely__btn--vk'));

    expect($save([]))->toBeFalse()
        ->and($this->getJson('/admin/plugin/sharely/page/buttons/data')->json('data.values.networks'))->toBe(['reddit', 'vk', 'x']);
});

it('previews unsaved settings on its own address, for the screen alone', function (): void {
    sharelyJobs($this)->enable();
    $token = (new Guard(new SiteKeys))->previewToken();

    expect($this->fetch('/sharely/preview?v=%7B%7D')->getStatusCode())->toBe(404);

    $answer = $this->fetch('/sharely/preview?t='.$token.'&v='.rawurlencode((string) json_encode(['look' => 'outline', 'floating' => 'left'])));
    expect($answer->getStatusCode())->toBe(200)
        ->and(json_decode((string) $answer->getContent(), true)['inline'])->toContain('sharely--look-outline')
        ->and(json_decode((string) $answer->getContent(), true)['floating'])->toContain('sharely--at-left');
});

it('keeps what an import mapped, and saves it when someone applies it', function (): void {
    $plugin = sharelyJobs($this)->enable();
    (new State)->put(NovashareImporter::PENDING, [
        'writable' => ['inline_position' => 'both', 'heading' => 'Spread the word'],
        'kept' => ['networks' => [['network' => 'x'], ['network' => 'bluesky']]],
        'secrets' => ['bitly_token'],
        'leftOut' => [],
    ]);

    expect(ImportState::now()['state'])->toBe('waiting');

    $run = $plugin->runJob('apply-import');
    $todo = ImportState::now()['todo'];

    expect($run->state)->toBe('finished')
        ->and($todo)->toContain('X, Bluesky')
        ->and($todo)->toContain('Bitly')
        ->and(app(\Teme\Contracts\Settings\SettingsReader::class)->string('plugin.sharely', 'heading'))->toBe('Spread the word');

    // Once read, it is gone: an import isn't a permanent part of the screen.
    ImportState::dismiss();
    expect(ImportState::now()['state'])->toBe('none');
});
