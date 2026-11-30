// The Appearance settings pane: a preview of the thread, drawn by its own built script and stylesheet from sample
// comments, that follows the controls before saving, with Reset to Defaults and Copy as CSS.
import type { CommentData, CommentViewerData, ThreadResponse, ViewerResponse } from '@verbb/comments-core';
import '@verbb/plugin-kit-web/components/browser-frame.js';
import './comments-appearance.css';

type Values = {
    theme: string;
    accentColor: string;
    corners: string;
    font: string;
};

type Sample = {
    apiVersion: 1;
    labels: Record<string, string>;
    locale: string;
    ownerBadge: string | null;
    comments: { name: string; text: string; timeAgo: string }[];
};

declare global {
    interface Window {
        /** The preview page's data API: the JSON for a request, or null for one it doesn't answer. */
        commentsAppearanceAnswer?: (url: string) => string | null;
        Comments?: { setTheme?: (theme: 'light' | 'dark' | 'auto' | 'none') => void };
    }
}

// The radius each Corners choice gives, and the system font stack, as `Settings::CORNERS` and `Appearance` have them.
const CORNERS: Record<string, string> = { square: '0', soft: '0.25rem', round: '0.5rem' };
const SYSTEM_FONT = 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';

// The backgrounds the accent as text must read against, and the near-black for text on a pale accent, as
// `Appearance` has them.
const LIGHT_BACKGROUNDS = ['#ffffff', '#f5f6f7'];
const DARK_BACKGROUNDS = ['#17191c', '#1f2226', '#2a2e33'];
const DARK_TEXT = '#1f2328';

/** A 6-digit hex value with its "#", or blank, from Craft's colour input, which drops the "#". */
function hex(value: string): string {
    const clean = value.trim().replace(/^#/, '').toLowerCase();
    return /^[0-9a-f]{6}$/.test(clean) ? `#${clean}` : '';
}

function luminance(color: string): number {
    const channels = [1, 3, 5].map((i) => {
        const value = parseInt(color.slice(i, i + 2), 16) / 255;
        return value <= 0.03928 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4;
    });
    return 0.2126 * channels[0] + 0.7152 * channels[1] + 0.0722 * channels[2];
}

function contrast(first: string, second: string): number {
    const a = luminance(first);
    const b = luminance(second);
    return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
}

/** `amount` of the first colour mixed into the second, in sRGB, as `Appearance::_mix()` does. */
function mix(first: string, second: string, amount: number): string {
    return '#' + [1, 3, 5].map((i) => Math.round(parseInt(first.slice(i, i + 2), 16) * amount + parseInt(second.slice(i, i + 2), 16) * (1 - amount)).toString(16).padStart(2, '0')).join('');
}

/** White or near-black, whichever reads better on the colour, as `Appearance::readableTextColor()` picks it. */
function readableText(color: string): string {
    return contrast('#ffffff', color) >= contrast(DARK_TEXT, color) ? '#ffffff' : DARK_TEXT;
}

/** The accent as text on the light or dark theme, at 4.5:1, as `Appearance::accessibleTextColor()` picks it. */
function accessibleText(color: string, dark: boolean): string {
    const target = dark ? '#ffffff' : '#000000';
    const backgrounds = dark ? DARK_BACKGROUNDS : LIGHT_BACKGROUNDS;

    for (let step = 0; step <= 20; step++) {
        const candidate = mix(target, color, step / 20);
        if (backgrounds.every((background) => contrast(candidate, background) >= 4.5)) return candidate;
    }

    return target;
}

/** The `--comments-appearance-*` properties, matching `Appearance::getProperties()`. */
function properties(values: Values): Record<string, string> {
    const result: Record<string, string> = {};
    const accent = hex(values.accentColor);

    if (accent) {
        result['--comments-appearance-accent'] = accent;
        result['--comments-appearance-on-accent'] = readableText(accent);
        result['--comments-appearance-link'] = accessibleText(accent, false);
        result['--comments-appearance-link-dark'] = accessibleText(accent, true);
        result['--comments-appearance-focus'] = result['--comments-appearance-link'];
        result['--comments-appearance-focus-dark'] = result['--comments-appearance-link-dark'];
    }

    if (values.corners !== 'round' && CORNERS[values.corners] !== undefined) result['--comments-appearance-radius'] = CORNERS[values.corners];
    if (values.font === 'system') result['--comments-appearance-font'] = SYSTEM_FONT;

    return result;
}

/** What Copy as CSS copies, matching `Appearance::getTokenCss()`. */
function tokenCss(values: Values): string {
    const tokens: Record<string, string> = {
        '--comments-appearance-accent': '--comments-color-accent',
        '--comments-appearance-on-accent': '--comments-color-on-accent',
        '--comments-appearance-link': '--comments-color-link',
        '--comments-appearance-focus': '--comments-color-focus',
        '--comments-appearance-radius': '--comments-radius',
        '--comments-appearance-font': '--comments-font-family',
    };
    const light: string[] = [];
    const dark: string[] = [];

    for (const [name, value] of Object.entries(properties(values))) {
        if (tokens[name]) light.push(`${tokens[name]}: ${value};`);
        else if (name.endsWith('-dark')) dark.push(`${tokens[name.slice(0, -5)]}: ${value};`);
    }

    if (!light.length) return '';

    let css = `[data-comments-root] {\n${light.map((line) => `    ${line}\n`).join('')}}`;

    if (dark.length && values.theme === 'dark') {
        css += `\n\n[data-comments-root][data-comments-theme='dark'] {\n${dark.map((line) => `    ${line}\n`).join('')}}`;
    } else if (dark.length && values.theme === 'auto') {
        css += `\n\n@media (prefers-color-scheme: dark) {\n    [data-comments-root][data-comments-theme='auto'] {\n${dark.map((line) => `        ${line}\n`).join('')}    }\n}`;
    }

    return css;
}

/** The sample thread and a guest's view of it, in the data API's own JSON, so the real renderer draws them. */
function answers(sample: Sample): { thread: ThreadResponse; viewer: ViewerResponse } {
    const [first, reply, third] = sample.comments;
    const comment = (uid: string, item: Sample['comments'][number], tone: number, overrides: Partial<CommentData> = {}): CommentData => ({
        uid,
        parentUid: null,
        depth: 0,
        state: 'approved',
        content: { format: 'plain', html: null, text: item.text, gifUrl: null, gifWidth: null, gifHeight: null },
        author: {
            name: item.name,
            initials: item.name.split(/\s+/).map((part) => part.charAt(0)).join('').slice(0, 2).toUpperCase(),
            avatarUrl: null,
            avatarTone: tone,
            isGuest: false,
            badges: [],
            score: null,
        },
        createdAt: '2026-11-30T09:00:00+00:00',
        editedAt: null,
        display: { timeAgo: item.timeAgo, fullDate: item.timeAgo },
        permalink: null,
        fields: [],
        interaction: { upvotes: 0, downvotes: 0 },
        folded: null,
        custom: {},
        replies: { count: 0, items: [], next: null },
        ...overrides,
    });

    const answer = comment('preview-reply', reply, 6, { parentUid: 'preview-first', depth: 1 });
    answer.author!.badges = sample.ownerBadge ? [{ type: 'owner', label: sample.ownerBadge }] : [];
    const comments = [
        comment('preview-first', first, 1, { interaction: { upvotes: 4, downvotes: 0 }, replies: { count: 1, items: [answer], next: null } }),
        comment('preview-third', third, 4, { interaction: { upvotes: 1, downvotes: 0 } }),
    ];
    comments[1].author!.isGuest = true;

    const permissions: CommentViewerData = { canReply: true, canEdit: false, canDelete: false, canVote: true, canDownvote: false, canReport: true, vote: null, reported: false, isAuthor: false, moderation: null, custom: {} };

    return {
        thread: {
            apiVersion: sample.apiVersion,
            status: 'ok',
            threadVersion: 'preview',
            conversation: {
                uid: 'preview', ownerId: 1, siteId: 1, status: 'open', closedNotice: null, commentCount: 3, rootCount: 2,
                sort: 'newest', sorts: ['newest', 'oldest', 'top'], interactionMode: 'like', maxLength: null,
                guestPolicy: { allowed: false, nameAndEmail: 'required', canVote: false, canReport: false }, followAvailable: false, reportReasons: [],
            },
            editor: { authoring: 'plain', maxLength: null, richEditor: null },
            comments,
            page: { next: null, limit: 20 },
            labels: sample.labels,
            locale: sample.locale,
        },
        viewer: {
            apiVersion: sample.apiVersion,
            status: 'ok',
            threadVersion: 'preview',
            viewer: {
                isGuest: true, hasSession: false, name: null, initials: '', avatarUrl: null, avatarTone: 0, badges: [], canComment: false, canVote: false, canReport: false,
                isModerator: false, blocked: false, loginUrl: '#', follow: { available: false, following: false, needsEmail: true },
            },
            editor: {
                draftKey: 'comments-preview',
                guest: { show: false, required: true, name: null, email: null, offerReplyEmails: false },
                fields: { comment: [], reply: [] },
                protection: null,
                richEditor: null,
                gifs: null,
            },
            comments: Object.fromEntries(['preview-first', 'preview-reply', 'preview-third'].map((uid) => [uid, permissions])),
            extraComments: [],
            moderation: null,
            csrf: null,
            custom: {},
        },
    };
}

function mountAppearance(): void {
    const root = document.querySelector<HTMLElement>('[data-comments-appearance]');
    const frame = root?.querySelector<HTMLIFrameElement>('[data-comments-appearance-frame]');
    const source = document.querySelector<HTMLScriptElement>('[data-comments-appearance-doc]');

    if (!root || !frame || !source) return;

    const sample = JSON.parse(root.dataset.preview ?? '{}') as Sample;
    const { thread, viewer } = answers(sample);

    // The preview page asks for these instead of the network. Only reads are answered.
    window.commentsAppearanceAnswer = (url: string): string | null => {
        const action = new URL(url, window.location.href).pathname.split('/').pop();
        if (action === 'thread') return JSON.stringify(thread);
        if (action === 'viewer') return JSON.stringify(viewer);
        return null;
    };

    const field = (name: string): HTMLInputElement | null => root.querySelector<HTMLInputElement>(`[name="settings[${name}]"]`);
    const read = (): Values => ({
        theme: field('theme')?.value ?? 'light',
        accentColor: field('accentColor')?.value ?? '',
        corners: field('corners')?.value ?? 'round',
        font: field('font')?.value ?? 'site',
    });

    const resize = (): void => {
        const doc = frame.contentDocument;
        if (doc?.documentElement) frame.style.height = `${doc.documentElement.scrollHeight}px`;
    };

    const apply = (): void => {
        const doc = frame.contentDocument;
        if (!doc?.body) return;

        const values = read();
        const styled = values.theme !== 'none';
        root.querySelector('[data-comments-appearance-styled]')?.classList.toggle('hidden', !styled);
        root.querySelector('[data-comments-appearance-unstyled]')?.classList.toggle('hidden', styled);

        // None loads only the base stylesheet, as the site does, and Appearance has nothing to change.
        doc.querySelector<HTMLLinkElement>('[data-comments-preview-css="theme"]')!.disabled = !styled;
        doc.querySelector<HTMLLinkElement>('[data-comments-preview-css="base"]')!.disabled = styled;
        const props = Object.entries(properties(values)).map(([name, value]) => `${name}:${value};`).join('');
        doc.querySelector<HTMLStyleElement>('style[data-appearance]')!.textContent = styled && props ? `:root{${props}}` : '';

        // The thread's script switches its theme as a site's own toggle would. Until it's loaded, the root's
        // attribute is what it starts from.
        const theme = values.theme as 'light' | 'dark' | 'auto' | 'none';
        const thread = doc.querySelector<HTMLElement>('[data-comments-root]');
        const preview = frame.contentWindow;
        if (preview?.Comments?.setTheme) preview.Comments.setTheme(theme);
        else if (thread) thread.dataset.commentsTheme = theme;

        // The thread draws no background in the light theme, so the page behind it takes the theme too.
        const dark = theme === 'dark' || (theme === 'auto' && preview?.matchMedia('(prefers-color-scheme: dark)').matches);
        doc.body.dataset.page = dark ? 'dark' : 'light';

        const copy = root.querySelector<HTMLElement>('[data-comments-appearance-copy]');
        if (copy) {
            copy.dataset.css = tokenCss(values);
            copy.classList.toggle('hidden', !styled || !copy.dataset.css);
        }

        resize();
    };

    frame.addEventListener('load', () => {
        apply();
        const Observer = (frame.contentWindow as (Window & typeof globalThis) | null)?.ResizeObserver;
        if (Observer && frame.contentDocument?.body) new Observer(resize).observe(frame.contentDocument.body);
    });
    frame.srcdoc = JSON.parse(source.textContent ?? '""') as string;

    // Craft's button groups and colour inputs change hidden inputs without always firing an event, so the preview
    // reads the form again after any interaction.
    const later = (): void => {
        window.setTimeout(apply, 0);
    };
    root.addEventListener('input', later);
    root.addEventListener('change', later);
    root.addEventListener('click', later);
    root.addEventListener('keyup', later);

    const copyButton = root.querySelector<HTMLElement>('[data-comments-appearance-copy]');
    copyButton?.addEventListener('click', () => {
        const craft = (window as unknown as { Craft?: { cp?: { displaySuccess: (message: string) => void } } }).Craft;
        void navigator.clipboard?.writeText(copyButton.dataset.css ?? '').then(() => craft?.cp?.displaySuccess(copyButton.dataset.copied ?? ''));
    });

    // Reset puts every control back through its own interface, so Craft's widgets stay in step with their inputs.
    root.querySelector('[data-comments-appearance-reset]')?.addEventListener('click', () => {
        const defaults = JSON.parse(root.dataset.defaults ?? '{}') as Partial<Values>;

        for (const name of ['theme', 'corners', 'font'] as const) {
            const button = root.querySelector<HTMLButtonElement>(`#settings-${name} button[data-value="${defaults[name] ?? ''}"]`);
            if (button && !button.classList.contains('active')) button.click();
        }

        const accent = field('accentColor');
        if (accent) {
            accent.value = (defaults.accentColor ?? '').replace(/^#/, '');
            accent.dispatchEvent(new Event('input', { bubbles: true }));
            accent.dispatchEvent(new Event('change', { bubbles: true }));
        }

        later();
    });
}

mountAppearance();
