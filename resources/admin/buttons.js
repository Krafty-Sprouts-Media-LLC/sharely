/**
 * The Buttons screen: what the share buttons look like and where they show, with a preview beside.
 *
 * The preview is one of the site's own articles in a frame that can run no script, with Sharely's pieces taken
 * out and drawn again from the choices as they are now. The server draws them, at /sharely/preview, with the
 * classes a page uses, so the preview can't drift from what readers see (src/Render/Sample.php).
 */
import {
    createElement as h,
    useCallback,
    useEffect,
    useId,
    useLayoutEffect,
    useRef,
    useState,
} from 'react';
import {
    Button,
    Input,
    Notice,
    PageHeader,
    Panel,
    Segmented,
    SegmentedItem,
    Switch,
    toast,
    usePluginPage,
} from '@teme/kit';

const WIDTHS = { computer: 1180, phone: 390 };
const SETTINGS = '/admin/plugin/sharely/settings';
const EMPTY = { inline: '', floating: '', follow: '', css: '', position: 'none', edge: 'none' };

/** Real buttons in a tile, apart from the admin's own styles. The markup is the server's. */
function Drawn({ css, html }) {
    const at = useRef(null);

    useLayoutEffect(() => {
        const root = at.current.shadowRoot ?? at.current.attachShadow({ mode: 'open' });
        root.innerHTML = `
            <style>
                ${css}
                .sharely { --sharely-h: 1.625rem !important; --sharely-gap: 0.3rem !important; margin: 0 !important; }
                .sharely__list { flex-wrap: nowrap !important; }
            </style>
            ${html}`;
    }, [css, html]);

    return h('div', { ref: at, className: 'shs-look', 'aria-hidden': true, inert: true });
}

/** A few lines standing for a page, with the buttons' places picked out. */
function sketch(...marks) {
    return h(
        'svg',
        {
            className: 'shs-sketch',
            viewBox: '0 0 96 40',
            'aria-hidden': true,
            fill: 'currentColor',
        },
        h(
            'g',
            { className: 'faint' },
            [
                [18, 2, 40],
                [18, 16, 60],
                [18, 23, 60],
                [18, 30, 44],
            ].map(([x, y, width]) => h('rect', { key: y, x, y, width, height: 3, rx: 1 })),
        ),
        marks.map(([x, y, width, height], at) =>
            h('rect', { key: at, x, y, width, height, rx: 1.5 }),
        ),
    );
}

/** Three buttons between two lines of text. */
function row(...marks) {
    return h(
        'svg',
        {
            className: 'shs-sketch',
            viewBox: '0 0 96 40',
            'aria-hidden': true,
            fill: 'currentColor',
        },
        h(
            'g',
            { className: 'faint' },
            h('rect', { x: 4, y: 4, width: 88, height: 3, rx: 1 }),
            h('rect', { x: 4, y: 33, width: 88, height: 3, rx: 1 }),
        ),
        marks.map(([x, width]) => h('rect', { key: x, x, y: 13, width, height: 14, rx: 3 })),
    );
}

const corner = (radius, width = 26) =>
    h(
        'svg',
        {
            className: 'shs-sketch',
            viewBox: '0 0 96 40',
            'aria-hidden': true,
            fill: 'currentColor',
        },
        h('rect', { x: 48 - width / 2, y: 7, width, height: 26, rx: radius }),
    );
const ABOVE = [18, 8, 34, 5];
const BELOW = [18, 35, 34, 5];
const PICTURES = {
    inline_position: {
        above: sketch(ABOVE),
        below: sketch(BELOW),
        both: sketch(ABOVE, BELOW),
        none: sketch(),
    },
    floating: {
        none: sketch(),
        left: sketch([5, 8, 6, 24]),
        right: sketch([85, 8, 6, 24]),
        bottom: sketch([4, 35, 88, 5]),
    },
    shape: { square: corner(0), rounded: corner(6), pill: corner(13, 52), circle: corner(13) },
    align: {
        start: row([4, 14], [21, 14], [38, 14]),
        center: row([24, 14], [41, 14], [58, 14]),
        end: row([44, 14], [61, 14], [78, 14]),
        spread: row([4, 14], [41, 14], [78, 14]),
        fill: row([4, 27], [34.5, 27], [65, 27]),
    },
};

/** One choice out of several, each a tile with a picture; arrow keys move between them, as in any set of radios. */
function Tiles({ name, label, options, value, onChange, draw, width }) {
    const id = useId();

    return h(
        'fieldset',
        { className: 'shs-group' },
        h('legend', { className: 'shs-name', style: { marginBottom: 10 } }, label),
        h(
            'div',
            { className: 'shs-tiles', style: width && { '--shs-tile': width } },
            Object.entries(options).map(([key, words]) =>
                h(
                    'label',
                    { key, className: 'shs-tile', 'data-test': `sharely-${name}-${key}` },
                    draw(key),
                    h('input', {
                        type: 'radio',
                        name: id + name,
                        value: key,
                        checked: value === key,
                        onChange: () => onChange(key),
                    }),
                    h('span', null, words),
                ),
            ),
        ),
    );
}

/** One choice out of a few words. */
function Choice({ label, options, value, onChange }) {
    return h(
        'div',
        { className: 'shs-group' },
        h('span', { className: 'shs-name' }, label),
        Object.keys(options).length > 3
            ? h(
                  'select',
                  {
                      className: 'h-9 rounded-md border border-edge bg-surface px-3',
                      'aria-label': label,
                      value,
                      onChange: (event) => onChange(event.target.value),
                  },
                  Object.entries(options).map(([key, words]) =>
                      h('option', { key, value: key }, words),
                  ),
              )
            : h(
                  'div',
                  null,
                  h(
                      Segmented,
                      { 'aria-label': label, value, onValueChange: onChange },
                      Object.entries(options).map(([key, words]) =>
                          h(SegmentedItem, { key, value: key }, words),
                      ),
                  ),
              ),
    );
}

function OnOff({ label, help, value, onChange }) {
    const id = useId();

    return h(
        'div',
        { className: 'shs-switch' },
        h('label', { htmlFor: id, className: 'shs-name' }, label),
        help && h('p', { className: 'shs-help', id: id + 'help' }, help),
        h(Switch, {
            id,
            checked: value,
            onCheckedChange: onChange,
            'aria-describedby': help ? id + 'help' : undefined,
        }),
    );
}

function Amount({ label, help, value, onChange, max }) {
    const id = useId();

    return h(
        'div',
        { className: 'shs-group' },
        h('label', { htmlFor: id, className: 'shs-name' }, label),
        h(Input, {
            id,
            type: 'number',
            min: 0,
            max,
            value,
            style: { maxWidth: 120 },
            onChange: (event) =>
                onChange(Math.max(0, Math.min(max, Math.round(Number(event.target.value) || 0)))),
        }),
        help && h('p', { className: 'shs-help' }, help),
    );
}

function Networks({ label, networks }) {
    return h(
        'div',
        { className: 'shs-group' },
        h('span', { className: 'shs-name' }, label),
        h(
            'ul',
            {
                className: 'shs-tiles',
                style: { '--shs-tile': '7.5rem', margin: 0, padding: 0, listStyle: 'none' },
            },
            networks.map((network) =>
                h(
                    'li',
                    { key: network.id, className: 'shs-net', style: { '--c': network.color } },
                    h('span', {
                        'aria-hidden': true,
                        dangerouslySetInnerHTML: { __html: network.icon },
                    }),
                    network.name,
                ),
            ),
        ),
    );
}

/** A page to preview on while the site has no article with buttons, or it can't be read. */
const samplePage = (words) => `<!doctype html>
    <html data-scheme="light">
        <meta charset="utf-8">
        <style>
            :root {
                --teme-base: #fff;
                --teme-contrast: #1b1d1f;
                --teme-muted: #5c6165;
                --teme-rule: #d9dcdf;
                --teme-accent: #2456c7;
                --teme-on-accent: #fff;
            }
            :root[data-scheme='dark'] {
                --teme-base: #16181a;
                --teme-contrast: #eceef0;
                --teme-muted: #a5abb0;
                --teme-rule: #3a3f44;
                --teme-accent: #8ab0ff;
                --teme-on-accent: #111;
            }
            body { margin: 0; background: var(--teme-base); color: var(--teme-contrast); font: 18px/1.65 Georgia, serif; }
            main { max-width: 680px; margin: auto; padding: 56px 20px 120px; }
            h1 { margin: 0 0 20px; font-size: 38px; line-height: 1.15; }
        </style>
        <main>
            <h1>${words.sampleTitle}</h1>
            <div data-sharely-host>${`<p>${words.sampleText}</p>`.repeat(4)}</div>
        </main>
    </html>`;

/**
 * Takes Sharely's own pieces out of the page in the frame and leaves a place for each new one; null when the
 * page has none to go by.
 */
function prepare(page, savedPosition) {
    const place = () => page.createElement('div');
    const sample = page.querySelector('[data-sharely-host]');
    let first = page.querySelector('.sharely--inline');

    while (first && first.parentElement.children.length === 1) {
        first = first.parentElement;
    }

    const host = sample ?? first?.parentElement;

    if (!host) {
        return null;
    }

    const spots = {
        top: place(),
        end: place(),
        edge: place(),
        style: page.createElement('style'),
        page,
    };
    first && savedPosition !== 'below' ? first.before(spots.top) : host.prepend(spots.top);
    page.querySelectorAll('.sharely--floating').forEach((bar) =>
        (bar.closest('aside') ?? bar).remove(),
    );
    page.querySelectorAll('.sharely').forEach((piece) => piece.remove());
    page.querySelectorAll('style').forEach(
        (style) => style.textContent.startsWith('.sharely-vh') && style.remove(),
    );
    host.append(spots.end);
    page.body.append(spots.edge);
    // Nothing in the preview leads anywhere; only a menu opens.
    const still = page.createElement('style');
    still.textContent = 'a,button,input,form{pointer-events:none!important}';
    page.head.append(still, spots.style);

    return spots;
}

function put(spots, drawn, phone, dark) {
    // Buttons that wait for a script are shown: no script runs here.
    const shown = (html) => html.replace(/(data-sharely-action="[^"]*"[^>]*) hidden>/g, '$1>');
    const above = drawn.position === 'above' || drawn.position === 'both';
    const below = drawn.position === 'below' || drawn.position === 'both';
    const side = drawn.edge === 'left' || drawn.edge === 'right';
    spots.style.textContent = drawn.css;
    spots.top.innerHTML = above ? shown(drawn.inline) : '';
    spots.end.innerHTML = (below ? shown(drawn.inline) : '') + drawn.follow;
    // As Teme does, a side rail shows only where there is room for it.
    spots.edge.innerHTML =
        side && phone
            ? ''
            : shown(
                  drawn.edge === 'bottom'
                      ? drawn.floating.replace(
                            'sharely--floating',
                            'sharely--floating sharely--bar',
                        )
                      : drawn.floating,
              );
    spots.edge.style.cssText = side
        ? `position:fixed;z-index:50;${drawn.edge}:24px;top:50%;translate:0 -50%`
        : 'position:fixed;z-index:50;inset:auto 0 0;padding:10px;background:var(--teme-base,#fff);border-top:1px solid var(--teme-rule,#ddd)';
    spots.edge.hidden = spots.edge.innerHTML === '';

    if (spots.canSwitch) {
        spots.page.documentElement.dataset.scheme = dark ? 'dark' : 'light';
    }
}

function Preview({ words, values, article, token, savedPosition, onExpired }) {
    const stage = useRef(null);
    const frame = useRef(null);
    const spots = useRef(null);
    const drawn = useRef(EMPTY);
    const [device, setDevice] = useState('computer');
    const [dark, setDark] = useState(() => document.documentElement.classList.contains('dark'));
    const [onArticle, setOnArticle] = useState(article !== '');
    const [ready, setReady] = useState(false);
    const [canSwitch, setCanSwitch] = useState(true);
    const [failed, setFailed] = useState(false);
    const [size, setSize] = useState({ width: 0, height: 0 });
    const phone = device === 'phone';
    const look = useRef({ phone, dark });
    look.current = { phone, dark };

    // Answers nothing: as an effect, whatever it answered would be called to clean up.
    const redraw = useCallback(() => {
        if (spots.current) {
            put(spots.current, drawn.current, look.current.phone, look.current.dark);
        }
    }, []);

    useLayoutEffect(() => {
        const watch = new ResizeObserver(([entry]) =>
            setSize({ width: entry.contentRect.width, height: entry.contentRect.height }),
        );
        watch.observe(stage.current);

        return () => watch.disconnect();
    }, []);

    const loaded = () => {
        const page = frame.current?.contentDocument;
        const found = page?.body && prepare(page, savedPosition);

        if (!found) {
            // The article can't be read, or draws no buttons to go by.
            if (onArticle) {
                setOnArticle(false);
            }

            return;
        }

        // A theme that is always light, or always dark, has nothing to switch.
        found.canSwitch = !onArticle || page.documentElement.dataset.scheme === 'auto';
        setCanSwitch(found.canSwitch);
        spots.current = found;
        redraw();
        page.scrollingElement.scrollTop = Math.max(
            0,
            found.top.getBoundingClientRect().top + page.scrollingElement.scrollTop - 220,
        );
        setReady(true);
    };

    const asked = JSON.stringify(values);

    useEffect(() => {
        const stop = new AbortController();
        const wait = setTimeout(async () => {
            try {
                const answer = await fetch(
                    `/sharely/preview?t=${token}&v=${encodeURIComponent(asked)}`,
                    { signal: stop.signal },
                );

                if (answer.status === 404) {
                    // The day's token has turned over: ask the page for a new one.
                    onExpired();
                }
                if (!answer.ok) {
                    throw new Error(String(answer.status));
                }

                drawn.current = await answer.json();
                setFailed(false);
                redraw();
            } catch (error) {
                if (error.name !== 'AbortError') {
                    setFailed(true);
                }
            }
        }, 120);

        return () => {
            clearTimeout(wait);
            stop.abort();
        };
    }, [asked, token, redraw, onExpired]);

    useEffect(redraw, [redraw, phone, dark]);

    const width = WIDTHS[device];
    const scale = size.width ? Math.min(1, size.width / width) : 1;

    return h(
        Panel,
        { className: 'shs-preview', 'aria-label': words.preview },
        h(
            'div',
            { className: 'shs-bar' },
            h('h2', null, words.preview),
            h(
                Segmented,
                { 'aria-label': words.preview, value: device, onValueChange: setDevice },
                h(SegmentedItem, { value: 'computer' }, words.computer),
                h(SegmentedItem, { value: 'phone' }, words.phone),
            ),
            canSwitch &&
                h(
                    Segmented,
                    {
                        'aria-label': words.light + ', ' + words.dark,
                        value: dark ? 'dark' : 'light',
                        onValueChange: (value) => setDark(value === 'dark'),
                    },
                    h(SegmentedItem, { value: 'light' }, words.light),
                    h(SegmentedItem, { value: 'dark' }, words.dark),
                ),
        ),
        h(
            'div',
            { ref: stage, className: 'shs-stage' },
            h('iframe', {
                key: onArticle ? 'article' : 'sample',
                ref: frame,
                title: words.preview,
                // The page may be read and changed from here, and can run nothing of its own.
                sandbox: 'allow-same-origin',
                ...(onArticle ? { src: article } : { srcDoc: samplePage(words) }),
                onLoad: loaded,
                'data-waiting': ready ? undefined : '',
                style: {
                    width,
                    height: size.height / scale,
                    transform: `scale(${scale}) translateX(-50%)`,
                },
            }),
        ),
        h(
            'p',
            { className: 'shs-foot', role: failed ? 'status' : undefined },
            failed ? words.previewFailed : onArticle ? words.onArticle : words.onSample,
        ),
    );
}

export default function Buttons() {
    const { props, act, reload } = usePluginPage();
    const [saved, setSaved] = useState(props.values);
    const [values, setValues] = useState(props.values);
    const [part, setPart] = useState('look');
    const [busy, setBusy] = useState(false);
    const [refused, setRefused] = useState('');
    const words = props.words;
    const changed = JSON.stringify(values) !== JSON.stringify(saved);

    useEffect(() => {
        const warn = (event) => changed && event.preventDefault();
        window.addEventListener('beforeunload', warn);

        return () => window.removeEventListener('beforeunload', warn);
    }, [changed]);

    if (!words) {
        return null;
    }

    const set = (key) => (value) => setValues((now) => ({ ...now, [key]: value }));
    const run = async (action, input, said) => {
        setBusy(true);
        setRefused('');
        const answer = await act(action, input).catch(() => ({ accepted: false, reason: '' }));
        setBusy(false);

        if (answer.accepted) {
            toast(said);
        } else {
            setRefused(answer.reason || words.saveFailed);
        }

        return answer.accepted;
    };
    const save = async () => (await run('save', values, words.saved)) && setSaved(values);
    const tiles = (key, extra) =>
        h(Tiles, {
            key,
            name: key,
            label: words[key],
            options: props.choices[key],
            value: values[key],
            onChange: set(key),
            draw: (option) => PICTURES[key][option],
            ...extra,
        });
    const choice = (key) =>
        h(Choice, {
            key,
            label: words[key],
            options: props.choices[key],
            value: values[key],
            onChange: set(key),
        });
    const onOff = (key, help) =>
        h(OnOff, {
            key,
            label: words[key],
            help: help && words[help],
            value: values[key],
            onChange: set(key),
        });
    const headingId = 'sharely-heading';

    const parts = {
        look: () => [
            tiles('look', {
                width: '9.5rem',
                draw: (look) => h(Drawn, { css: props.looks.css, html: props.looks.html[look] }),
            }),
            choice('show_as'),
            values.look !== 'site' && choice('colors'),
            values.look !== 'site' &&
                values.colors === 'custom' &&
                h(
                    'label',
                    { key: 'custom', className: 'shs-group' },
                    h('span', { className: 'shs-name' }, words.custom_color),
                    h('input', {
                        type: 'color',
                        className: 'shs-color',
                        value: values.custom_color,
                        onChange: (event) => set('custom_color')(event.target.value),
                    }),
                ),
            tiles('shape'),
            tiles('align'),
            choice('size'),
            choice('labels'),
        ],
        networks: () => [
            h(Networks, {
                key: 'all',
                label: props.phoneNetworks.length ? words.computersWithPhones : words.computers,
                networks: props.networks,
            }),
            values.phone_set &&
                props.phoneNetworks.length > 0 &&
                h(Networks, { key: 'phones', label: words.phones, networks: props.phoneNetworks }),
            h(
                'p',
                { key: 'change' },
                h(
                    'a',
                    { href: SETTINGS, className: 'text-accent-ink underline' },
                    words.changeNetworks,
                ),
            ),
            onOff('phone_set'),
            h(Amount, {
                key: 'more',
                label: words.more_after,
                help: words.moreHelp,
                value: values.more_after,
                onChange: set('more_after'),
                max: 24,
            }),
        ],
        place: () => [
            tiles('inline_position', { width: '9.5rem' }),
            h(
                'div',
                { key: 'floating', className: 'shs-group' },
                tiles('floating', { width: '9.5rem' }),
                h('p', { className: 'shs-help' }, words.floatingHelp),
            ),
            h(
                'div',
                { key: 'heading', className: 'shs-group' },
                h('label', { htmlFor: headingId, className: 'shs-name' }, words.heading),
                h(Input, {
                    id: headingId,
                    value: values.heading,
                    maxLength: 80,
                    onChange: (event) => set('heading')(event.target.value),
                }),
                h('p', { className: 'shs-help' }, words.headingHelp),
            ),
        ],
        extras: () => [
            onOff('show_counts', 'showCountsHelp'),
            values.show_counts && choice('counts_inline'),
            values.show_counts && choice('counts_floating'),
            values.show_counts && onOff('show_total'),
            values.show_counts &&
                h(Amount, {
                    key: 'min',
                    label: words.min_count,
                    value: values.min_count,
                    onChange: set('min_count'),
                    max: 100000,
                }),
            onOff('count_clicks', 'countClicksHelp'),
            onOff('highlight', 'highlightHelp'),
            onOff('quote_buttons', 'quoteHelp'),
            onOff('pin_images', 'pinHelp'),
        ],
    };

    return h(
        'div',
        { className: 'grid gap-5', 'data-test': 'sharely-buttons' },
        h(PageHeader, { title: words.title, description: words.about }),
        props.import.state === 'waiting' &&
            h(
                Notice,
                {
                    tone: 'info',
                    action: h(
                        Button,
                        {
                            size: 'sm',
                            disabled: busy,
                            onClick: async () =>
                                (await run('import', {}, words.importQueued)) && reload(),
                        },
                        words.importApply,
                    ),
                },
                words.importWaiting,
            ),
        props.import.state === 'done' &&
            h(
                Notice,
                {
                    tone: 'info',
                    action: h(
                        Button,
                        {
                            size: 'sm',
                            variant: 'neutral',
                            disabled: busy,
                            onClick: async () =>
                                (await run('dismiss', {}, words.saved)) && reload(),
                        },
                        words.dismiss,
                    ),
                },
                words.importDone.replace(':list', props.import.todo),
            ),
        refused !== '' && h(Notice, { tone: 'danger' }, refused),
        h(
            'div',
            { className: 'shs-studio' },
            h(
                Panel,
                { 'aria-label': words.parts },
                h(
                    'div',
                    { className: 'shs-tabs' },
                    h(
                        Segmented,
                        { 'aria-label': words.parts, value: part, onValueChange: setPart },
                        Object.keys(parts).map((key) =>
                            h(SegmentedItem, { key, value: key }, words[key + 'Part']),
                        ),
                    ),
                ),
                h('div', { className: 'shs-pane' }, parts[part]()),
            ),
            h(Preview, {
                words,
                values,
                article: props.article,
                token: props.token,
                savedPosition: props.values.inline_position,
                onExpired: reload,
            }),
        ),
        changed &&
            h(
                'div',
                { className: 'shs-save', role: 'region', 'aria-label': words.unsaved },
                h('span', null, words.unsaved),
                h(
                    Button,
                    { variant: 'neutral', disabled: busy, onClick: () => setValues(saved) },
                    words.discard,
                ),
                h(
                    Button,
                    { disabled: busy, onClick: save, 'data-test': 'sharely-save' },
                    words.save,
                ),
            ),
    );
}
