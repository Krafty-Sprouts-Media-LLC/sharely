<?php

/**
 * The numbers behind the share report: clicks over the last 30 days and all
 * time, a day, by network and by article.
 *
 * @package KraftySprouts\Sharely
 * @since 1.3.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Admin;

use DateTimeImmutable;
use KraftySprouts\Sharely\Store\Db;

/**
 * The numbers behind the share report, all from Sharely's own daily counts:
 * a click on a share button, never whether the person then posted. It only
 * reads.
 *
 * @since 1.3.0
 */
final class ReportScreen
{
    /** The most articles the report lists. @since 1.3.0 */
    public const int ARTICLES = 50;

    /**
     * What the screen draws from.
     *
     * @param  bool  $counting  whether share clicks are being counted
     * @return array<string, mixed>
     *
     * @since 1.3.0
     */
    public static function props(bool $counting): array
    {
        $since = self::day(29);
        $recent = self::period($since);
        $before = (int) Db::table('sharely_clicks')->where('day', '>=', self::day(59))->where('day', '<', $since)->sum('clicks');

        return [
            'counting' => $counting,
            'recent' => [...$recent, 'change' => $before > 0 ? round(($recent['clicks'] - $before) / $before, 4) : null],
            'all' => [...self::period(null), 'change' => null],
            'days' => self::days($since),
            'reported' => (int) Db::table('sharely_counts')->sum('count'),
            'words' => Words::report(),
        ];
    }

    /**
     * The clicks since a day, or of all time: how many, on which networks,
     * and on which articles, each most first.
     *
     * @return array{clicks: int, networks: list<array<string, mixed>>, articles: list<array<string, mixed>>}
     *
     * @since 1.3.0
     */
    private static function period(?string $since): array
    {
        $clicks = [];

        foreach (Db::clicksSince($since)->selectRaw('network, sum(clicks) as n')->groupBy('network')->orderByDesc('n')->orderBy('network')->get() as $row) {
            $clicks[(string) $row->network] = (int) $row->n;
        }

        $networks = array_map(
            static fn (array $tile): array => [...$tile, 'clicks' => $clicks[$tile['id']]],
            ButtonsScreen::tiles(array_keys($clicks)),
        );

        return ['clicks' => array_sum($clicks), 'networks' => $networks, 'articles' => self::articles($since)];
    }

    /**
     * @since 1.3.0
     *
     * @return list<array{title: string, url: string, clicks: int, networks: array<string, int>}>
     */
    private static function articles(?string $since): array
    {
        $articles = [];

        foreach (Db::clicksSince($since)->join('sharely_items as i', 'i.id', '=', 'sharely_clicks.item_id')
            ->selectRaw('i.id, i.title, i.url, sum(clicks) as n')->groupBy('i.id', 'i.title', 'i.url')
            ->orderByDesc('n')->orderBy('i.id')->limit(self::ARTICLES)->get() as $row) {
            $articles[(string) $row->id] = ['title' => (string) $row->title, 'url' => (string) $row->url, 'clicks' => (int) $row->n, 'networks' => []];
        }

        foreach (Db::clicksSince($since)->whereIn('item_id', array_keys($articles))
            ->selectRaw('item_id, network, sum(clicks) as n')->groupBy('item_id', 'network')->orderByDesc('n')->orderBy('network')->get() as $row) {
            $articles[(string) $row->item_id]['networks'][(string) $row->network] = (int) $row->n;
        }

        return array_values($articles);
    }

    /**
     * Every day since one, with its clicks, days without any included.
     *
     * @return list<array{day: string, clicks: int}>
     *
     * @since 1.3.0
     */
    private static function days(string $since): array
    {
        $clicks = [];

        foreach (Db::clicksSince($since)->selectRaw('day, sum(clicks) as n')->groupBy('day')->get() as $row) {
            $clicks[substr((string) $row->day, 0, 10)] = (int) $row->n;
        }

        return array_map(static fn (int $ago): array => ['day' => self::day($ago), 'clicks' => $clicks[self::day($ago)] ?? 0], range(29, 0));
    }

    /** @since 1.3.0 */
    private static function day(int $ago): string
    {
        return (new DateTimeImmutable("-{$ago} days"))->format('Y-m-d');
    }
}
