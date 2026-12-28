/**
 * The share report: how many clicks, on which networks and articles, over the last 30 days or all time.
 * Its numbers come from Sharely's own daily counts (src/Admin/ReportScreen.php).
 */
import { createElement as h, useState } from 'react';
import {
    Button,
    EmptyState,
    Input,
    Notice,
    PageHeader,
    Panel,
    Segmented,
    SegmentedItem,
    toast,
    usePluginPage,
} from '@teme/kit';

const number = (n) => new Intl.NumberFormat(document.documentElement.lang || 'en').format(n);
const fill = (words, values) =>
    Object.entries(values).reduce((text, [key, value]) => text.split(':' + key).join(value), words);
const day = (value) =>
    new Date(value + 'T12:00:00').toLocaleDateString(document.documentElement.lang || 'en', {
        month: 'short',
        day: 'numeric',
    });
// The icons are Sharely's own SVG, never anything a person typed.
const icon = (svg) => ({ dangerouslySetInnerHTML: { __html: svg } });

export default function Report() {
    const { props, act, reload } = usePluginPage();
    const [period, setPeriod] = useState('recent');
    const [find, setFind] = useState('');
    const [busy, setBusy] = useState(false);
    const words = props.words;

    if (!words) {
        return null;
    }

    const turnOn = async () => {
        setBusy(true);
        const answer = await act('count').catch(() => ({ accepted: false, reason: '' }));
        setBusy(false);
        toast(answer.accepted ? words.onNow : answer.reason || words.failed);
        if (answer.accepted) {
            reload();
        }
    };
    const header = (actions) =>
        h(PageHeader, { title: words.title, description: words.about, actions });

    if (props.all.clicks === 0) {
        return h(
            'div',
            { className: 'grid gap-6', 'data-test': 'sharely-report-empty' },
            header(null),
            props.counting
                ? h(EmptyState, { kind: 'nothing-yet', title: words.emptyTitle }, words.emptyText)
                : h(
                      Panel,
                      { style: { display: 'grid', gap: 12, padding: 24, maxWidth: 620 } },
                      h('h2', { className: 'text-lead font-semibold' }, words.offTitle),
                      h('p', { className: 'text-body text-ink-2' }, words.offText),
                      h(
                          'div',
                          null,
                          h(Button, { onClick: turnOn, disabled: busy }, words.offButton),
                      ),
                  ),
        );
    }

    const shown = props[period];
    const names = Object.fromEntries(props.all.networks.map((network) => [network.id, network]));
    const most = Math.max(...props.days.map((one) => one.clicks), 1);
    const top = shown.networks[0];
    const articles = shown.articles.filter((article) =>
        article.title.toLowerCase().includes(find.trim().toLowerCase()),
    );
    const change = shown.change === null ? null : Math.round(shown.change * 100);
    const compared =
        change === null
            ? null
            : change === 0
              ? words.same
              : fill(change > 0 ? words.up : words.down, { percent: Math.abs(change) });
    const figure = (label, value, under, asWords) =>
        h(
            Panel,
            { className: 'shs-figure shs-third' },
            h('p', null, label),
            h('strong', asWords ? { 'data-words': '' } : null, value),
            under && h('p', null, under),
        );

    return h(
        'div',
        { className: 'grid gap-6', 'data-test': 'sharely-report' },
        header(
            h(
                Segmented,
                { value: period, onValueChange: setPeriod, 'aria-label': words.period },
                h(SegmentedItem, { value: 'recent' }, words.recent),
                h(SegmentedItem, { value: 'all' }, words.all),
            ),
        ),
        !props.counting &&
            h(
                Notice,
                {
                    tone: 'warn',
                    action: h(
                        Button,
                        { size: 'sm', variant: 'neutral', onClick: turnOn, disabled: busy },
                        words.offButton,
                    ),
                },
                words.offNote,
            ),
        h(
            'div',
            { className: 'shs-report' },
            figure(words.clicks, number(shown.clicks), compared),
            h(
                Panel,
                { className: 'shs-figure shs-third', 'data-net': '' },
                top &&
                    h('span', {
                        className: 'shs-mark',
                        style: { '--c': top.color },
                        'aria-hidden': true,
                        ...icon(top.icon),
                    }),
                h(
                    'div',
                    null,
                    h('p', null, words.topNetwork),
                    h('strong', { 'data-words': '' }, top ? top.name : '–'),
                ),
            ),
            shown.articles[0]
                ? figure(
                      words.topArticle,
                      shown.articles[0].title,
                      number(shown.articles[0].clicks) + ' ' + words.clicks.toLowerCase(),
                      true,
                  )
                : figure(words.topArticle, '–', null, true),
            h(
                Panel,
                { className: 'shs-wide' },
                h('h2', null, words.perDay),
                h(
                    'div',
                    { className: 'shs-days', 'aria-hidden': true },
                    props.days.map((one) =>
                        h(
                            'div',
                            {
                                key: one.day,
                                'data-tip': fill(words.dayClicks, {
                                    day: day(one.day),
                                    count: number(one.clicks),
                                }),
                            },
                            h('i', { style: { height: (one.clicks / most) * 100 + '%' } }),
                        ),
                    ),
                ),
                h(
                    'div',
                    { className: 'shs-axis', 'aria-hidden': true },
                    [0, 14, 29].map((at) => h('span', { key: at }, day(props.days[at].day))),
                ),
                h(
                    'ul',
                    { className: 'sr-only' },
                    props.days.map((one) =>
                        h(
                            'li',
                            { key: one.day },
                            fill(words.dayClicks, { day: day(one.day), count: number(one.clicks) }),
                        ),
                    ),
                ),
            ),
            h(
                Panel,
                { className: 'shs-narrow' },
                h('h2', null, words.where),
                h(
                    'ul',
                    { className: 'shs-where' },
                    shown.networks
                        .slice(0, 8)
                        .map((network) =>
                            h(
                                'li',
                                { key: network.id, style: { '--c': network.color } },
                                h('span', { 'aria-hidden': true, ...icon(network.icon) }),
                                h('span', null, network.name),
                                h('i', {
                                    style: { width: (network.clicks / top.clicks) * 100 + '%' },
                                }),
                                h('b', null, number(network.clicks)),
                            ),
                        ),
                ),
            ),
            h(
                Panel,
                null,
                h(
                    'div',
                    { className: 'shs-heading' },
                    h('h2', null, words.articles),
                    shown.articles.length > 5 &&
                        h(Input, {
                            type: 'search',
                            value: find,
                            onChange: (event) => setFind(event.target.value),
                            placeholder: words.find,
                            'aria-label': words.find,
                            style: { maxWidth: 260 },
                        }),
                ),
                h(
                    'table',
                    { className: 'shs-table' },
                    h(
                        'thead',
                        null,
                        h(
                            'tr',
                            null,
                            h('th', null, words.article),
                            h('th', null, words.networks),
                            h('th', null, words.clicks),
                        ),
                    ),
                    h(
                        'tbody',
                        null,
                        articles.length === 0
                            ? h('tr', null, h('td', { colSpan: 3 }, words.noneFound))
                            : articles.map((article) => {
                                  const mix = Object.entries(article.networks).filter(
                                      ([id]) => names[id],
                                  );
                                  const said = mix
                                      .map(([id, clicks]) => names[id].name + ' ' + number(clicks))
                                      .join(', ');

                                  return h(
                                      'tr',
                                      { key: article.url + article.title },
                                      h(
                                          'td',
                                          null,
                                          h(
                                              'a',
                                              {
                                                  href: article.url,
                                                  target: '_blank',
                                                  rel: 'noopener',
                                              },
                                              article.title || article.url,
                                          ),
                                      ),
                                      h(
                                          'td',
                                          null,
                                          h(
                                              'div',
                                              {
                                                  className: 'shs-mix',
                                                  role: 'img',
                                                  'aria-label': said,
                                                  title: said,
                                              },
                                              mix.map(([id, clicks]) =>
                                                  h('i', {
                                                      key: id,
                                                      style: {
                                                          flex: clicks,
                                                          '--c': names[id].color,
                                                      },
                                                  }),
                                              ),
                                          ),
                                      ),
                                      h('td', null, number(article.clicks)),
                                  );
                              }),
                    ),
                ),
            ),
        ),
        props.reported > 0 &&
            h('p', { className: 'shs-help' }, words.reported + ': ' + number(props.reported)),
        h('p', { className: 'shs-help' }, words.meaning),
    );
}
