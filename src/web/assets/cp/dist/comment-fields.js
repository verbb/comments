import { i as e, n as t, o as n, r, t as i } from "./chunks/lit-html.js";
import { n as a, r as o, t as s } from "./chunks/directive.js";
import { t as c } from "./chunks/repeat.js";
// packages/comments-browser/dist/css/comments.css?inline
var l = "[data-comments-region=live],[data-comments-root] .comments__visually-hidden{clip-path:inset(50%);white-space:nowrap;border:0;block-size:1px;inline-size:1px;margin:-1px;padding:0;position:absolute;overflow:hidden}[data-comments-root] .protect-honeypot{clip-path:inset(50%)!important;white-space:nowrap!important;width:1px!important;height:1px!important;position:absolute!important;overflow:hidden!important}:where([data-comments-root]){display:block}[data-comments-root] verbb-comments-host{display:contents}[data-comments-root] [hidden]{display:none!important}[data-comments-root]:not([data-comments-phase=ready]){box-sizing:border-box;min-block-size:var(--comments-reserve,10rem);align-content:start}[data-comments-root].comments--reserve-1:not([data-comments-phase=ready]){min-block-size:var(--comments-reserve,16rem)}[data-comments-root].comments--reserve-2:not([data-comments-phase=ready]){min-block-size:var(--comments-reserve,24rem)}[data-comments-root].comments--reserve-3:not([data-comments-phase=ready]){min-block-size:var(--comments-reserve,32rem)}[data-comments-root].comments--reserve-4:not([data-comments-phase=ready]){min-block-size:var(--comments-reserve,40rem)}[data-comments-root] [data-comments-placeholder][aria-hidden=true]{visibility:hidden}[data-comments-root] :where(button,summary,a)[aria-busy=true]:not([data-editor-root] *){cursor:progress;-webkit-text-fill-color:transparent;position:relative}[data-comments-root] :where(button,summary,a)[aria-busy=true]:not([data-editor-root] *)>*{visibility:hidden}[data-comments-root] :where(button,summary,a)[aria-busy=true]:not([data-editor-root] *):after{content:\"\";box-sizing:border-box;border:1.5px solid;-webkit-text-fill-color:currentColor;border-inline-end-color:#0000;border-radius:50%;block-size:1em;inline-size:1em;margin:auto;animation:.7s linear infinite comments-spin;position:absolute;inset:0}[data-comments-root] ol[aria-busy=true]{opacity:.55;transition:opacity .15s}@keyframes comments-spin{to{transform:rotate(360deg)}}[data-comments-root] [data-comments-control][aria-disabled=true]{cursor:not-allowed}[data-comments-root] svg[aria-hidden=true]{flex:none}[data-comments-collapsed]>:not(.comments__frame-box,verbb-editor),[data-comments-collapsed]>.comments__frame-box>:not(textarea,label){display:none!important}[data-comments-collapsed]>.comments__frame-box>textarea{resize:none}form[data-comments-editor-mounted] :is(.comments__frame-head,.comments__frame-box,.comments__frame-foot){display:none!important}[data-comments-root] verbb-editor{display:block}[data-comments-root] form:not([data-comments-editor-mounted]) verbb-editor{display:none!important}[data-comments-root] verbb-editor:not(:defined){display:none!important}[data-comments-root] details.comments__menu{position:relative}[data-comments-root] .comments__menu>summary{list-style:none}[data-comments-root] .comments__menu>summary::-webkit-details-marker{display:none}[data-comments-root] .comments__menu-items{z-index:10;display:grid;position:absolute;inset-inline-start:0}[data-comments-theme=none] .comments__menu-items{color:canvastext;background:canvas;border:1px solid graytext;min-inline-size:12em;padding:.25em}[data-comments-theme=none] .comments__author-meta{flex-wrap:wrap;align-items:baseline;gap:.25em .5em;display:flex}[data-comments-report-dialog]{box-sizing:border-box;inline-size:min(28rem,100vw - 2rem)}[data-comments-report-dialog]::backdrop{background:#00000073}[data-comments-region=toast]{z-index:20;pointer-events:none;justify-content:center;display:flex;position:sticky;inset-block-end:1rem}[data-comments-region=toast]>:empty{display:none!important}[data-comments-region=toast]>*{pointer-events:auto}@media (prefers-reduced-motion:reduce){[data-comments-root] :where(button,summary,a)[aria-busy=true]:after{animation-duration:1.6s}[data-comments-root] *{scroll-behavior:auto!important;transition:none!important;animation:none!important}}.comments__gif-area:empty{display:none}.comments__gif-preview{flex-wrap:wrap;align-items:flex-start;margin:0;display:flex}.comments__gif-preview-image{block-size:auto;max-block-size:12rem;inline-size:auto;max-inline-size:min(100%,12rem);display:block}.comments__gif-results{overscroll-behavior:contain;grid-template-columns:repeat(auto-fill,minmax(6.5rem,1fr));max-block-size:16rem;display:grid;overflow-y:auto}.comments__gif-result{cursor:pointer;background:0 0;border:0;inline-size:100%;padding:0;display:block}.comments__gif-result-image{object-fit:cover;block-size:6rem;inline-size:100%;display:block}.comments__field-thumb,.comments__upload-thumb{object-fit:cover;flex:none;max-block-size:4rem;max-inline-size:4rem;display:block}.comments__upload-thumb{border-radius:.375rem;block-size:3.25rem;inline-size:3.25rem}@layer comments-tokens{[data-comments-root]{--comments-font-family:var(--comments-appearance-font,var(--verbb-font,inherit));--comments-font-size:1rem;--comments-line-height:1.5;--comments-color-text:var(--verbb-text,#1f2328);--comments-color-muted:var(--verbb-text-muted,#5a6068);--comments-color-link:var(--comments-appearance-link,#0b57d0);--comments-color-border:var(--verbb-border,#d6d9dd);--comments-color-control-border:#8b9198;--comments-color-surface:var(--verbb-surface-raised,#fff);--comments-color-surface-muted:#f5f6f7;--comments-color-accent:var(--comments-appearance-accent,var(--verbb-accent,#0b57d0));--comments-color-on-accent:var(--comments-appearance-on-accent,var(--verbb-on-accent,#fff));--comments-color-danger:#b3261e;--comments-color-success:#146c2e;--comments-color-warning:#a85d00;--comments-color-focus:var(--comments-appearance-focus,var(--verbb-focus,#0b57d0));--comments-color-scrim:#00000073;--comments-color-toast:#1f2328;--comments-color-on-toast:#fff;--comments-color-toast-success:#7dd99b;--comments-color-toast-danger:#ff9a93;--comments-color-held-surface:#fff8eb;--comments-color-held-border:#f2d39b;--comments-color-held-text:#8a5300;--comments-color-reported-surface:#fff1f0;--comments-color-reported-border:#f5c2bd;--comments-color-reported-text:#a8322a;--comments-color-like:#c4314b;--comments-color-avatar-0:#3b6ea5;--comments-color-avatar-1:#8a5a2b;--comments-color-avatar-2:#2f7d4f;--comments-color-avatar-3:#8a3f7d;--comments-color-avatar-4:#b0532a;--comments-color-avatar-5:#237a7a;--comments-color-avatar-6:#5a4fa3;--comments-color-avatar-7:#6b7a2a;--comments-color-on-avatar:#fff;--comments-space-1:.25rem;--comments-space-2:.5rem;--comments-space-3:.75rem;--comments-space-4:1rem;--comments-space-5:1.5rem;--comments-radius:var(--comments-appearance-radius,var(--verbb-radius,.5rem));--comments-avatar-size:2.25rem;--comments-gif-max-size:15rem;--comments-thread-indent:.875rem;--comments-control-size:2.25rem}[data-comments-root][data-comments-theme=dark]{--comments-color-text:var(--verbb-text,#eceef0);--comments-color-muted:var(--verbb-text-muted,#b4b9c0);--comments-color-link:var(--comments-appearance-link-dark,#8ab4f8);--comments-color-border:var(--verbb-border,#43484f);--comments-color-control-border:#70767e;--comments-color-surface:var(--verbb-surface-raised,#1f2226);--comments-color-surface-muted:#2a2e33;--comments-color-panel:var(--verbb-surface,#17191c);--comments-color-accent:var(--comments-appearance-accent,var(--verbb-accent,#8ab4f8));--comments-color-on-accent:var(--comments-appearance-on-accent,var(--verbb-on-accent,#10223f));--comments-color-danger:#f2b8b5;--comments-color-success:#7dd99b;--comments-color-focus:var(--comments-appearance-focus-dark,var(--verbb-focus,#8ab4f8));--comments-color-toast:#eceef0;--comments-color-on-toast:#17191c;--comments-color-toast-success:#146c2e;--comments-color-toast-danger:#b3261e;--comments-color-held-surface:#33291a;--comments-color-held-border:#6b5428;--comments-color-held-text:#f3c77a;--comments-color-reported-surface:#3a2422;--comments-color-reported-border:#74403b;--comments-color-reported-text:#f2a8a1;--comments-color-like:#ff8a9e}@media (prefers-color-scheme:dark){[data-comments-root][data-comments-theme=auto]{--comments-color-text:var(--verbb-text,#eceef0);--comments-color-muted:var(--verbb-text-muted,#b4b9c0);--comments-color-link:var(--comments-appearance-link-dark,#8ab4f8);--comments-color-border:var(--verbb-border,#43484f);--comments-color-control-border:#70767e;--comments-color-surface:var(--verbb-surface-raised,#1f2226);--comments-color-surface-muted:#2a2e33;--comments-color-panel:var(--verbb-surface,#17191c);--comments-color-accent:var(--comments-appearance-accent,var(--verbb-accent,#8ab4f8));--comments-color-on-accent:var(--comments-appearance-on-accent,var(--verbb-on-accent,#10223f));--comments-color-danger:#f2b8b5;--comments-color-success:#7dd99b;--comments-color-focus:var(--comments-appearance-focus-dark,var(--verbb-focus,#8ab4f8));--comments-color-toast:#eceef0;--comments-color-on-toast:#17191c;--comments-color-toast-success:#146c2e;--comments-color-toast-danger:#b3261e;--comments-color-held-surface:#33291a;--comments-color-held-border:#6b5428;--comments-color-held-text:#f3c77a;--comments-color-reported-surface:#3a2422;--comments-color-reported-border:#74403b;--comments-color-reported-text:#f2a8a1;--comments-color-like:#ff8a9e}}@media (pointer:coarse){[data-comments-root]{--comments-control-size:2.75rem}}@media (max-width:40rem){[data-comments-root]{--comments-thread-indent:.75rem}}}[data-comments-root]{font-family:var(--comments-font-family);font-size:var(--comments-font-size);line-height:var(--comments-line-height);color:var(--comments-color-text);--lightningcss-light:initial;--lightningcss-dark: ;color-scheme:light}[data-comments-root][data-comments-theme=dark]{padding:var(--comments-space-4);border-radius:var(--comments-radius);background:var(--comments-color-panel);--lightningcss-light: ;--lightningcss-dark:initial;color-scheme:dark}@media (prefers-color-scheme:dark){[data-comments-root][data-comments-theme=auto]{padding:var(--comments-space-4);border-radius:var(--comments-radius);background:var(--comments-color-panel);--lightningcss-light: ;--lightningcss-dark:initial;color-scheme:dark}}.comments{gap:var(--comments-space-4);grid-template-columns:minmax(0,1fr);display:grid}.comments :where(a:not([data-editor-root] *)){color:var(--comments-color-link)}.comments :where(input,select,textarea,button):where(:not([data-editor-root] *)){font:inherit}.comments :where(button:not([data-editor-root] *)){color:inherit;cursor:pointer}.comments :where(a,button,input,select,textarea,summary,article):focus-visible{outline:2px solid var(--comments-color-focus);outline-offset:2px}.comments article:focus:not(:focus-visible),.comments__heading:focus:not(:focus-visible){outline:none}.comments__header{align-items:flex-end;gap:var(--comments-space-3);flex-wrap:wrap;display:flex}.comments__header-main{align-items:baseline;gap:var(--comments-space-2) var(--comments-space-3);flex-wrap:wrap;margin-inline-end:auto;display:flex}.comments__heading{margin:0;font-size:1.25em;line-height:1.3}.comments__count{color:var(--comments-color-muted);margin:0}.comments__follow-form{align-items:flex-end;gap:var(--comments-space-2);flex-wrap:wrap;max-inline-size:100%;margin:0;display:flex}.comments__list,.comments__replies-list{gap:var(--comments-space-4);grid-template-columns:minmax(0,1fr);margin:0;padding:0;list-style:none;display:grid}.comments__comment{padding:var(--comments-space-4);border:1px solid var(--comments-color-border);border-radius:var(--comments-radius);background:var(--comments-color-surface)}.comments__replies .comments__comment{background:0 0;border:0;border-radius:0;padding:0}.comments__replies{gap:var(--comments-space-4);border-inline-start:2px solid color-mix(in srgb, var(--comments-color-border) 65%, transparent);grid-template-columns:minmax(0,1fr);margin-block-start:.875rem;padding-inline-start:var(--comments-thread-indent);display:grid}.comments__comment[data-comments-visual-depth=\"4\"]>article>.comments__replies{border-inline-start:0;grid-column:1/-1;padding-inline-start:0}.comments__comment>article{grid-template-columns:var(--comments-avatar-size) minmax(0, 1fr);column-gap:var(--comments-space-3);border-radius:var(--comments-radius);align-items:start;display:grid}.comments__comment>article>*{grid-column:2}[data-comments-avatars=off] .comments__comment>article{grid-template-columns:0 minmax(0,1fr);column-gap:0}[data-comments-avatars=off] .comments__editor-row{grid-template-columns:minmax(0,1fr)}[data-comments-avatars=off] .comments__editor-row>.comments__field-error{grid-column:1}.comments__comment>article>.comments__placeholder{grid-column:1/-1}.comments__comment>article:target,.comments__comment--highlight>article{outline:2px solid var(--comments-color-accent);outline-offset:4px}.comments__author{display:contents}.comments__author>[data-comments-control=avatar]{grid-area:1/1/span 2}.comments__avatar{inline-size:var(--comments-avatar-size);block-size:var(--comments-avatar-size);object-fit:cover;border-radius:50%;flex:none}.comments__author-meta{align-items:baseline;gap:var(--comments-space-1) var(--comments-space-2);flex-wrap:wrap;grid-area:1/2;min-inline-size:0;margin-block-end:.125rem;font-size:.875em;display:flex}.comments__author-name{overflow-wrap:anywhere;font-weight:650}.comments__date,.comments__edited{color:var(--comments-color-muted);font-size:.875em}.comments__permalink{color:inherit;text-decoration:none}.comments__permalink:hover .comments__date,.comments__permalink:focus-visible .comments__date{color:var(--comments-color-link);text-decoration:underline}.comments__author-score{color:var(--comments-color-muted);font-variant-numeric:tabular-nums;font-size:.8em;font-weight:650}.comments__author-score--positive{color:var(--comments-color-success)}.comments__author-score--negative{color:var(--comments-color-danger)}.comments__badge{background:color-mix(in srgb, var(--comments-color-accent) 12%, transparent);color:var(--comments-color-accent);border-radius:.25rem;padding:.0625rem .375rem;font-size:.8em;font-weight:700;line-height:1.5}.comments__state-badge{margin:0 0 var(--comments-space-2);border:1px dashed var(--comments-color-muted);border-radius:var(--comments-radius);padding:.1rem .45rem;font-size:.8125em;display:inline-block}.comments__content{overflow-wrap:anywhere;font-size:.9375em;line-height:1.6}.comments__content-plain{margin:0}.comments__content-muted,.comments__placeholder{color:var(--comments-color-muted);margin:0;font-style:italic}.comments__folded{align-items:center;gap:var(--comments-space-1) var(--comments-space-2);flex-wrap:wrap;font-size:.9375em;display:flex}.comments__folded-label{color:var(--comments-color-muted);margin:0;font-style:italic}.comments__content-rich :where(p,ul,ol,blockquote,pre){margin-block:var(--comments-space-2)}.comments__content-rich :where(:first-child){margin-block-start:0}.comments__content-rich :where(:last-child){margin-block-end:0}.comments__content-rich :where(img,video){block-size:auto;max-inline-size:100%}.comments__content-rich :where(pre){overflow-x:auto}.comments__gif{max-inline-size:min(100%, var(--comments-gif-max-size));max-block-size:var(--comments-gif-max-size);border-radius:var(--comments-space-1);margin-block-start:var(--comments-space-2);display:block}.comments__gif:not(:where(.comments__gif--portrait)){block-size:auto}.comments__gif--portrait{object-fit:contain;inline-size:auto}.comments__button{justify-content:center;align-items:center;gap:var(--comments-space-1);min-block-size:var(--comments-control-size);padding:var(--comments-space-1) var(--comments-space-3);border:1px solid var(--comments-color-border);border-radius:var(--comments-radius);color:inherit;font:inherit;cursor:pointer;background:0 0;font-size:.875em;text-decoration:none;display:inline-flex}.comments__button:hover{background:var(--comments-color-surface-muted)}.comments__button--primary{border-color:var(--comments-color-accent);background:var(--comments-color-accent);color:var(--comments-color-on-accent);font-weight:600}.comments__button--primary:hover{background:var(--comments-color-accent);filter:brightness(.92)}.comments__button--secondary{background:0 0}.comments__button--quiet{min-block-size:1.75rem;padding:var(--comments-space-1) var(--comments-space-2);color:var(--comments-color-muted);border-color:#0000;border-radius:.375rem;gap:.3125rem;font-size:.8125rem;font-weight:600}.comments__button--quiet:hover{background:var(--comments-color-surface-muted);color:var(--comments-color-text)}@media (pointer:coarse){.comments__button--quiet{min-block-size:var(--comments-control-size)}}.comments__moderation-actions>.comments__button,.comments__moderator-bar-actions>.comments__button,.comments__join-actions>.comments__button,.comments__join-guest>.comments__button,.comments__report-actions>.comments__button--secondary{border-radius:999px}.comments__actions{align-items:center;gap:var(--comments-space-1);flex-wrap:wrap;margin-block-start:var(--comments-space-1);margin-inline-start:calc(var(--comments-space-2) * -1);display:flex}.comments__interactions{align-items:center;gap:var(--comments-space-1);flex-wrap:wrap;display:flex}.comments__follow[aria-pressed=true]:where(.comments__button){background:var(--comments-color-surface-muted);border-color:currentColor;font-weight:600}.comments__vote-count,.comments__score{font-variant-numeric:tabular-nums}.comments__score{min-inline-size:1.25em;color:var(--comments-color-muted);text-align:center;font-size:.8125rem;font-weight:600}.comments__moderation-actions{gap:var(--comments-space-2);flex-wrap:wrap;margin-inline-start:auto;display:flex}.comments__toggle-replies{justify-self:start}.comments__toggle-replies:where(.comments__button){min-block-size:0;color:var(--comments-color-muted);background:0 0;border:0;border-radius:0;padding:0;font-size:.8125em;font-weight:600}.comments__toggle-replies:where(.comments__button):hover{color:var(--comments-color-text);background:0 0;text-decoration:underline}.comments__load-more,.comments__show-comments,.comments__load-error{margin-block-start:var(--comments-space-1)}.comments__editor{margin:0;display:block}.comments__editor-row{grid-template-columns:var(--comments-avatar-size) minmax(0, 1fr);gap:var(--comments-space-3);align-items:start;display:grid}.comments__editor-row>.comments__avatar{margin-block-start:.2rem}.comments__avatar--guest:where(.comments__avatar){box-sizing:border-box;border:1.5px solid var(--comments-color-border);color:var(--comments-color-muted);justify-content:center;align-items:center;display:inline-flex}.comments__avatar--guest:where(.comments__avatar) .comments__icon{block-size:60%;inline-size:60%}.comments__frame{border:1px solid var(--comments-color-control-border);border-radius:var(--comments-radius);background:var(--comments-color-surface);flex-direction:column;min-inline-size:0;font-size:.9375rem;line-height:1.55;transition:border-color .15s,box-shadow .15s;display:flex;position:relative;container:comments-frame/inline-size}.comments__frame:focus-within{border-color:color-mix(in srgb, var(--comments-color-accent) 70%, var(--comments-color-control-border));box-shadow:0 0 0 3px color-mix(in srgb, var(--comments-color-accent) 22%, transparent)}.comments__frame--fields:not([data-comments-collapsed]),.comments__frame--fields:not([data-comments-collapsed]):focus-within,.comments verbb-editor .verbb-editor.has-fields:not(.is-collapsed){border-color:var(--comments-color-border);box-shadow:none}.comments__frame--fields:not([data-comments-collapsed])>.comments__frame-box{transition:border-color .15s,box-shadow .15s}.comments__frame--fields:not([data-comments-collapsed])>.comments__frame-box:focus-within,.comments :is(.comments__input,.comments__select,.comments__textarea:not(.comments__textarea-fallback)):focus-visible{border-color:color-mix(in srgb, var(--comments-color-accent) 70%, var(--comments-color-control-border));box-shadow:0 0 0 3px color-mix(in srgb, var(--comments-color-accent) 22%, transparent);outline:none}.comments__frame:has(>.comments__frame-box>[aria-invalid=true]){border-color:var(--comments-color-danger)}.comments__frame :focus-visible{outline-offset:1px}.comments__frame-icon{fill:none;stroke:currentColor;stroke-width:1.9px;stroke-linecap:round;stroke-linejoin:round;flex:none;block-size:18px;inline-size:18px}.comments__frame-head{min-inline-size:0;color:var(--comments-color-muted);flex-wrap:wrap;align-items:center;gap:8px;padding:9px 12px 0;font-size:.8125rem;display:flex}.comments__frame-head>.comments__guest-fields{flex:1 0 100%}.comments__frame-head>.comments__posting-as{flex:1 0 auto}.comments__frame-reply{background:color-mix(in srgb, var(--comments-color-accent) 10%, var(--comments-color-surface));block-size:26px;min-inline-size:0;max-inline-size:100%;color:var(--comments-color-text);border-radius:13px;align-items:center;gap:6px;margin:0;padding:0 4px 0 9px;font-size:.78125rem;display:inline-flex}.comments__frame-reply>.comments__frame-icon{block-size:14px;inline-size:14px}.comments__frame-reply-text{text-overflow:ellipsis;white-space:nowrap;min-inline-size:0;overflow:hidden}.comments__frame-reply b,.comments__posting-as b{font-weight:600}.comments__frame-reply-cancel{block-size:20px;min-block-size:0;inline-size:20px;color:color-mix(in srgb, var(--comments-color-text) 72%, transparent);cursor:pointer;background:0 0;border:0;border-radius:50%;flex:none;place-items:center;padding:0;display:grid}.comments__frame-reply-cancel:hover{color:var(--comments-color-text)}.comments__frame-reply-cancel .comments__frame-icon{block-size:14px;inline-size:14px}.comments__frame .comments__textarea-fallback:where(.comments__textarea){box-sizing:border-box;block-size:calc(3.75em + 16px);min-block-size:calc(3.75em + 16px);max-block-size:436px;font-size:inherit;line-height:inherit;overflow-wrap:anywhere;resize:vertical;background:0 0;border:0;border-radius:0;padding:10px 14px 6px;display:block}.comments__frame .comments__textarea-fallback:where(.comments__textarea)::placeholder{color:color-mix(in srgb, var(--comments-color-muted) 85%, transparent);opacity:1}.comments__frame .comments__textarea-fallback:where(.comments__textarea):focus-visible{outline:none}.comments__frame .comments__textarea-fallback:where(.comments__textarea){resize:none}.comments__frame-notice{background:color-mix(in srgb, var(--comments-color-accent) 10%, var(--comments-color-surface));border-radius:7px;align-items:center;gap:8px;margin:0 10px 8px;padding:7px 10px;font-size:.8125rem;display:flex}.comments__frame-notice[hidden]{display:none}.comments__frame-notice>.comments__frame-icon{block-size:16px;inline-size:16px}.comments__frame-notice-text{flex:1;min-inline-size:0}.comments__frame-link{min-block-size:0;color:var(--comments-color-accent);font:inherit;cursor:pointer;background:0 0;border:0;padding:0 2px;font-weight:600;text-decoration:underline;display:inline}.comments__frame>.comments__editor-fields{padding:0 12px 8px}.comments__frame>.comments__editor-fields--above{padding:10px 12px 0}.comments__frame--fields:not([data-comments-collapsed])>.comments__frame-box{border:1px solid var(--comments-color-control-border);border-radius:calc(var(--comments-radius) - 2px);margin:10px 12px}.comments__frame--fields:not([data-comments-collapsed])>:is(.comments__frame-head,.comments__editor-fields--above)+.comments__frame-box{margin-block-start:8px}.comments__frame--fields:not([data-comments-collapsed])>.comments__frame-box~.comments__editor-fields{padding-block-start:2px}.comments__frame-foot{flex-wrap:wrap;justify-content:flex-end;align-items:center;gap:6px;min-inline-size:0;padding:6px 8px 8px;display:flex}.comments__frame-meta{min-inline-size:0;color:var(--comments-color-muted);flex:none;align-items:center;gap:8px;margin-inline-end:auto;padding-inline-start:6px;font-size:.8125rem;display:flex}.comments__frame-status{white-space:nowrap;text-overflow:ellipsis;align-items:center;gap:5px;transition:opacity .3s;display:inline-flex;overflow:hidden}.comments__frame-status .comments__frame-icon{block-size:14px;inline-size:14px}.comments__frame-status--bad{color:var(--comments-color-danger);font-weight:600}.comments__frame-status--faded{opacity:.55}.comments__frame-count{font-variant-numeric:tabular-nums;flex:none;align-items:center;gap:4px;font-size:.75rem;font-weight:600;display:inline-flex}.comments__frame-count svg{block-size:20px;inline-size:20px;transform:rotate(-90deg)}.comments__frame-count circle{fill:none;stroke-width:2.6px}.comments__frame-count .comments__ring-bg{stroke:color-mix(in srgb, var(--comments-color-text) 14%, transparent)}.comments__frame-count .comments__ring-fg{stroke:var(--comments-color-accent);stroke-linecap:round}.comments__frame-count--warn{color:var(--comments-color-warning)}.comments__frame-count--warn .comments__ring-fg{stroke:var(--comments-color-warning)}.comments__frame-count--bad{color:var(--comments-color-danger)}.comments__frame-count--bad .comments__ring-fg{stroke:var(--comments-color-danger)}.comments__frame-foot .comments__submit:where(.comments__button),.comments__cancel:where(.comments__button),.comments__gif-button:where(.comments__button){border-radius:calc(var(--comments-radius) * .7);white-space:nowrap;cursor:pointer;border:0;justify-content:center;align-items:center;gap:8px;block-size:34px;min-block-size:0;padding:0 14px;font-size:.875rem;font-weight:600;line-height:normal;text-decoration:none;display:inline-flex}.comments__cancel:where(.comments__button),.comments__gif-button:where(.comments__button){color:var(--comments-color-text);background:0 0}.comments__gif-button:where(.comments__button){letter-spacing:.04em;padding:0 10px;font-size:.75rem}.comments__gif-button:where(.comments__button)[aria-expanded=true]{background:var(--comments-color-surface-muted)}.comments__frame-foot .comments__submit:where(.comments__button):hover{background:color-mix(in srgb, var(--comments-color-accent) 88%, #000);filter:none}.comments__cancel:where(.comments__button):hover,.comments__gif-button:where(.comments__button):hover{background:var(--comments-color-surface-muted)}.comments__gif-area{gap:8px;padding:0 12px 8px;display:grid}.comments__gif-preview{gap:8px}.comments__gif-preview-image{border-radius:calc(var(--comments-radius) * .5)}.comments__gif-picker{border:1px solid var(--comments-color-control-border);border-radius:calc(var(--comments-radius) - 2px);background:var(--comments-color-surface);gap:8px;padding:8px;display:grid}.comments__gif-results{gap:6px}.comments__gif-result{border-radius:calc(var(--comments-radius) * .5);background:var(--comments-color-surface-muted);overflow:hidden}.comments__gif-result:hover .comments__gif-result-image{opacity:.85}.comments__gif-status{color:var(--comments-color-muted);margin:0;font-size:.8125rem}.comments__gif-status:empty{display:none}.comments__gif-attribution{color:var(--comments-color-text);text-align:end;margin:0;font-size:.75rem;font-weight:700}.comments__frame-foot .comments__submit:where(.comments__button)[aria-disabled=true]{opacity:.45;cursor:not-allowed}.comments__frame-foot .comments__submit:where(.comments__button)[aria-disabled=true]:hover{background:var(--comments-color-accent)}.comments__submit-keys{letter-spacing:.06em;opacity:.7;align-items:center;font-family:inherit;font-size:12px;font-weight:500;line-height:1;display:inline-flex}.comments__submit-icon{display:none}.comments__submit .comments__frame-icon{stroke-width:2.2px;block-size:18px;inline-size:18px}@container comments-frame (width<=520px){.comments__submit-keys,.comments__frame-status-text{display:none}.comments__frame-meta{gap:4px;padding-inline-start:2px}}@container comments-frame (width<=400px){.comments__frame-foot .comments__submit:where(.comments__button){border-radius:50%;inline-size:36px;padding:0}.comments__submit-label{display:none}.comments__submit-icon{display:block}}.comments__frame[data-comments-collapsed]{border-radius:999px}.comments__frame[data-comments-collapsed] .comments__textarea-fallback:where(.comments__textarea){block-size:auto;min-block-size:0;padding-block:9px;padding-inline:16px}form[data-comments-editor-mounted] .comments__frame{box-shadow:none;background:0 0;border:0;border-radius:0}.comments__editor-row>.comments__field-error{grid-column:2}.comments__contextual-editor:not(:empty){margin-block-start:var(--comments-space-3)}.comments__guest-fields{gap:var(--comments-space-2) var(--comments-space-3);min-inline-size:0;color:var(--comments-color-text);border:0;flex:1 0 100%;grid-template-columns:repeat(2,minmax(0,1fr));align-items:start;margin:0;padding:0;font-size:.875rem;display:grid}.comments__guest-fields>.comments__field--checkbox{grid-column:1/-1}@container (width<=30rem){.comments__guest-fields{grid-template-columns:minmax(0,1fr)}}.comments__guest-fields .comments__input,.comments__editor-fields :is(.comments__input,.comments__select),.comments__editor-fields .comments__textarea{border-color:var(--comments-color-control-border);background:var(--comments-color-surface)}.comments__field-hint{color:var(--comments-color-muted);margin-inline-start:var(--comments-space-1);font-weight:400}.comments__editor-fields{gap:var(--comments-space-3);color:var(--comments-color-text);grid-template-columns:repeat(4,minmax(0,1fr));align-items:start;font-size:.875rem;display:grid}.comments__field-cell{grid-column:span 4;min-inline-size:0}.comments__field-cell[data-comments-width=\"25\"]{grid-column:span 1}.comments__field-cell[data-comments-width=\"50\"]{grid-column:span 2}.comments__field-cell[data-comments-width=\"75\"]{grid-column:span 3}@container (width<=30rem){.comments__field-cell{grid-column:span 4}}.comments__report-fields,.comments__field-custom:where(fieldset){gap:var(--comments-space-3);border:0;min-inline-size:0;margin:0;padding:0;display:grid}.comments__report-fields legend,.comments__field-custom legend{padding:0;font-weight:600}.comments__field{gap:var(--comments-space-1);grid-template-columns:minmax(0,1fr);display:grid}.comments__field-label,.comments__label{font-size:.875em;font-weight:600;line-height:1.35}.comments__field-instructions{color:var(--comments-color-muted);margin:0;font-size:.875em;line-height:1.4}.comments__field-label+.comments__field-instructions{margin-block-start:calc(var(--comments-space-1) * -.5)}.comments__field--checkbox{align-items:flex-start;gap:var(--comments-space-2);font-size:.875em;display:flex}.comments__field--checkbox input{flex:none;margin:.2em 0 0}.comments__field-custom:where(fieldset)>legend{margin-block-end:var(--comments-space-1)}.comments__field-custom:where(fieldset){gap:var(--comments-space-2)}.comments__switch:where(.comments__checkbox){appearance:none;background:var(--comments-color-control-border);cursor:pointer;border:1px solid #0000;border-radius:999px;flex:none;block-size:1.25rem;inline-size:2.25rem;margin:0;transition:background-color .15s;position:relative}.comments__switch:where(.comments__checkbox):before{content:\"\";background:var(--comments-color-surface);border-radius:50%;block-size:calc(1.25rem - 4px);inline-size:calc(1.25rem - 4px);transition:inset-inline-start .15s;position:absolute;inset-block-start:1px;inset-inline-start:1px;box-shadow:0 1px 2px #00000040}.comments__switch:where(.comments__checkbox):checked{background:var(--comments-color-accent)}.comments__switch:where(.comments__checkbox):checked:before{inset-inline-start:calc(100% - 1.25rem + 3px)}.comments__switch:where(.comments__checkbox)[aria-invalid=true]{border-color:var(--comments-color-danger)}@media (forced-colors:active){.comments__switch:where(.comments__checkbox){background:buttonface;border-color:buttontext}.comments__switch:where(.comments__checkbox):before{background:buttontext}.comments__switch:where(.comments__checkbox):checked{background:highlight}.comments__switch:where(.comments__checkbox):checked:before{background:highlighttext}}@media (prefers-reduced-motion:reduce){.comments__switch:where(.comments__checkbox),.comments__switch:where(.comments__checkbox):before{transition:none}}.comments__input,.comments__textarea,.comments__select{box-sizing:border-box;inline-size:100%;max-inline-size:100%;min-block-size:var(--comments-control-size);padding:var(--comments-space-2) var(--comments-space-3);border:1px solid var(--comments-color-control-border);border-radius:var(--comments-radius);background:var(--comments-color-surface);color:inherit;font:inherit;transition:border-color .15s,box-shadow .15s}.comments__select:not([multiple]){appearance:none;background-image:linear-gradient(45deg,#0000 calc(50% - .75px),currentColor calc(50% - .75px) calc(50% + .75px),#0000 calc(50% + .75px)),linear-gradient(-45deg,#0000 calc(50% - .75px),currentColor calc(50% - .75px) calc(50% + .75px),#0000 calc(50% + .75px));background-position:calc(100% - var(--comments-space-3) - 5px) 50%, calc(100% - var(--comments-space-3)) 50%;background-repeat:no-repeat;background-size:5px 5px;padding-inline-end:calc(var(--comments-space-3) + 18px)}.comments__select:not([multiple]):is(:lang(ae),:lang(ar),:lang(arc),:lang(bcc),:lang(bqi),:lang(ckb),:lang(dv),:lang(fa),:lang(glk),:lang(he),:lang(ku),:lang(mzn),:lang(nqo),:lang(pnb),:lang(ps),:lang(sd),:lang(ug),:lang(ur),:lang(yi)){background-position:var(--comments-space-3) 50%, calc(var(--comments-space-3) + 5px) 50%}.comments__field-required{color:var(--comments-color-danger)}.comments__textarea{resize:vertical;min-block-size:6rem}.comments__report-form .comments__textarea{min-block-size:var(--comments-control-size)}.comments [aria-invalid=true]{border-color:var(--comments-color-danger)}.comments__field-error,.comments__form-error{color:var(--comments-color-danger);margin:0;font-size:.875em}.comments__report-actions{gap:var(--comments-space-2);flex-wrap:wrap;margin-block-start:var(--comments-space-4);display:flex}.comments__report-dialog{padding:var(--comments-space-4);border:1px solid var(--comments-color-border);border-radius:var(--comments-radius);background:var(--comments-color-surface);color:var(--comments-color-text)}.comments__report-dialog::backdrop{background:var(--comments-color-scrim,#00000073)}.comments__empty p,.comments__guest-notice,.comments__closed-notice,.comments__loading{color:var(--comments-color-muted);margin:0}.comments__empty p+p{margin-block-start:var(--comments-space-1)}[data-comments-region=toast]{inset-block-end:var(--comments-space-4)}.comments__toast{align-items:center;gap:var(--comments-space-2);max-inline-size:min(100%,32rem);padding:var(--comments-space-2) var(--comments-space-3);background:var(--comments-color-toast);color:var(--comments-color-on-toast);border-radius:.5rem;font-size:.875rem;font-weight:500;line-height:1.4;animation:.18s ease-out comments-toast-in;display:inline-flex;box-shadow:0 8px 24px -8px #00000073}.comments__toast[data-comments-state]:before{content:\"\";block-size:1rem;inline-size:1rem;-webkit-mask:var(--_comments-toast-icon) center / contain no-repeat;-webkit-mask:var(--_comments-toast-icon) center / contain no-repeat;mask:var(--_comments-toast-icon) center / contain no-repeat;background:currentColor;flex:none}.comments__toast[data-comments-state=success]{--_comments-toast-icon:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E\")}.comments__toast[data-comments-state=success]:before{color:var(--comments-color-toast-success)}.comments__toast[data-comments-state=error]{--_comments-toast-icon:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cpath d='M12 8v4M12 16h.01'/%3E%3C/svg%3E\")}.comments__toast[data-comments-state=error]:before{color:var(--comments-color-toast-danger)}.comments__toast button{min-block-size:0;color:inherit;font-size:inherit;text-underline-offset:2px;background:0 0;border:0;margin-inline-start:var(--comments-space-1);padding:0;font-weight:600;text-decoration:underline}.comments__toast button:hover{opacity:.85;background:0 0}@keyframes comments-toast-in{0%{opacity:0;transform:translateY(6px)}}@media (max-width:40rem){.comments__moderation-actions{margin-inline-start:0}}.comments__icon{fill:none;stroke:currentColor;stroke-width:1.8px;stroke-linecap:round;stroke-linejoin:round;flex:none;block-size:1.1em;inline-size:1.1em}.comments__icon--more circle,.comments__vote[aria-pressed=true] .comments__icon--heart{fill:currentColor}.comments__vote[aria-pressed=true] :is(.comments__icon--up,.comments__icon--down){stroke-width:2.4px}.comments__heading .comments__count{margin-inline-start:var(--comments-space-1);font-size:.7em;font-weight:400}.comments__sort{background:var(--comments-color-surface-muted);border-radius:999px;padding:2px;display:inline-flex}.comments__sort-option:where(.comments__button){min-block-size:0;padding:var(--comments-space-1) var(--comments-space-3);color:color-mix(in srgb, var(--comments-color-text) 60%, var(--comments-color-muted));font-size:.875em;font-weight:400;line-height:inherit;background:0 0;border:0;border-radius:999px;display:inline}.comments__sort-option:where(.comments__button):hover{color:var(--comments-color-text);background:0 0}.comments__sort-option:where(.comments__button)[aria-pressed=true]{background:var(--comments-color-surface);color:var(--comments-color-text);font-weight:600}.comments__actions .comments__icon{block-size:.9375rem;inline-size:.9375rem}.comments .comments__vote-total{min-block-size:1.75rem;padding:var(--comments-space-1) var(--comments-space-2);color:var(--comments-color-muted);border:1px solid #0000;align-items:center;gap:.3125rem;font-size:.8125rem;font-weight:600;display:inline-flex}.comments [data-comments-interaction-mode=updown]{gap:0}.comments__vote[aria-pressed=true]{color:var(--comments-color-like)}[data-comments-interaction-mode=updown] .comments__vote--up[aria-pressed=true]{color:var(--comments-color-accent)}.comments__follow:where(.comments__button){gap:var(--comments-space-2)}.comments__menu-items{min-inline-size:12rem;padding:var(--comments-space-1);border:1px solid var(--comments-color-border);border-radius:var(--comments-radius);background:var(--comments-color-surface);margin-block-start:var(--comments-space-1);box-shadow:0 8px 24px #0000001f}.comments__menu-item{justify-content:flex-start;align-items:center;gap:var(--comments-space-1);box-sizing:border-box;inline-size:100%;min-block-size:var(--comments-control-size);padding:var(--comments-space-1) var(--comments-space-3);border-radius:calc(var(--comments-radius) - var(--comments-space-1));text-align:start;white-space:nowrap;background:0 0;border:1px solid #0000;font-size:.875em;display:inline-flex}.comments__menu-item:hover{background:var(--comments-color-surface-muted)}.comments .comments__menu-item:focus-visible{outline-offset:-2px}.comments__menu-group{border-block-start:1px solid var(--comments-color-border);margin-block-start:var(--comments-space-1);padding-block-start:var(--comments-space-1);display:grid}.comments__menu-group:first-child{border-block-start:0;margin-block-start:0;padding-block-start:0}.comments__menu-heading{padding:var(--comments-space-1) var(--comments-space-3);color:var(--comments-color-muted);letter-spacing:.04em;text-transform:uppercase;font-size:.75em;font-weight:600}.comments__menu-item--danger{color:var(--comments-color-danger)}.comments__avatar--initials:where(.comments__avatar){color:var(--comments-color-on-avatar);background:var(--comments-color-avatar-0);justify-content:center;align-items:center;font-size:.8125rem;font-weight:700;display:inline-flex}.comments__avatar--initials:where(.comments__avatar)[data-tone=\"1\"]{background:var(--comments-color-avatar-1)}.comments__avatar--initials:where(.comments__avatar)[data-tone=\"2\"]{background:var(--comments-color-avatar-2)}.comments__avatar--initials:where(.comments__avatar)[data-tone=\"3\"]{background:var(--comments-color-avatar-3)}.comments__avatar--initials:where(.comments__avatar)[data-tone=\"4\"]{background:var(--comments-color-avatar-4)}.comments__avatar--initials:where(.comments__avatar)[data-tone=\"5\"]{background:var(--comments-color-avatar-5)}.comments__avatar--initials:where(.comments__avatar)[data-tone=\"6\"]{background:var(--comments-color-avatar-6)}.comments__avatar--initials:where(.comments__avatar)[data-tone=\"7\"]{background:var(--comments-color-avatar-7)}.comments__avatar--small{block-size:1.5rem;inline-size:1.5rem;font-size:.625em}.comments__comment--held>article,.comments__comment--pending>article,.comments__comment--reported>article{padding:var(--comments-space-3);border:1px solid var(--comments-color-held-border);border-radius:var(--comments-radius);background:var(--comments-color-held-surface)}.comments__comment--reported>article{border-color:var(--comments-color-reported-border);background:var(--comments-color-reported-surface)}.comments__review{align-items:center;gap:var(--comments-space-2);border-block-start:1px solid var(--comments-color-held-border);flex-wrap:wrap;margin-block-start:var(--comments-space-3);padding-block-start:var(--comments-space-2);display:flex}.comments__review-label{align-items:center;gap:var(--comments-space-1);color:var(--comments-color-held-text);margin:0;font-size:.875em;display:inline-flex}.comments__comment--reported>article>.comments__review{border-block-start-color:var(--comments-color-reported-border)}.comments__comment--reported>article>.comments__review .comments__review-label{color:var(--comments-color-reported-text)}.comments :is(.comments__moderator-bar,.comments__comment--held>article,.comments__comment--pending>article,.comments__comment--reported>article){--_comments-tint-border:var(--comments-color-held-border)}.comments .comments__comment--reported>article{--_comments-tint-border:var(--comments-color-reported-border)}.comments :is(.comments__moderator-bar,.comments__comment--held>article,.comments__comment--reported>article) .comments__button--secondary{border-color:var(--_comments-tint-border)}.comments :is(.comments__moderator-bar,.comments__comment--held>article,.comments__comment--reported>article) .comments__button--secondary:hover{background:color-mix(in srgb, var(--_comments-tint-border) 35%, transparent)}.comments__moderator-bar{justify-content:space-between;align-items:center;gap:var(--comments-space-2);inline-size:100%;padding:var(--comments-space-2) var(--comments-space-3);border:1px solid var(--comments-color-held-border);border-radius:var(--comments-radius);background:var(--comments-color-held-surface);color:var(--comments-color-held-text);flex-wrap:wrap;display:flex}.comments__moderator-bar p{margin:0}.comments__moderator-bar-actions{align-items:center;gap:var(--comments-space-2);flex-wrap:wrap;display:flex}.comments__join{padding:var(--comments-space-4);border:1px solid var(--comments-color-border);border-radius:var(--comments-radius);background:var(--comments-color-surface)}.comments__join-title{margin:0;font-size:1em}.comments__join-text{margin:var(--comments-space-1) 0 var(--comments-space-3);color:var(--comments-color-muted)}.comments__join-actions{align-items:flex-start;gap:var(--comments-space-2);flex-wrap:wrap;display:flex}.comments__join-guest{flex:0 auto}.comments__join-guest[open]{flex-basis:100%}.comments__join-guest>summary{list-style:none}.comments__join-guest>summary:where(.comments__button){padding-inline:var(--comments-space-4)}.comments__join-guest>summary::-webkit-details-marker{display:none}.comments__join:has(.comments__join-guest[open]){background:0 0;border:0;padding:0}.comments__join-guest[open]>summary{display:none!important}.comments__join:has(.comments__join-guest[open])>:is(.comments__join-title,.comments__join-text){display:none!important}.comments__join-actions:has(.comments__join-guest[open])>:not(.comments__join-guest[open]){display:none!important}.comments__join-actions>.comments__button{min-block-size:var(--comments-control-size);padding:var(--comments-space-1) var(--comments-space-4);align-items:center;text-decoration:none;display:inline-flex}.comments__join-actions:has(.comments__join-guest[open]){display:block}.comments__posting-as{align-items:center;gap:var(--comments-space-2);color:var(--comments-color-muted);flex-wrap:wrap;margin:0;font-size:.8125rem;display:flex}.comments__posting-as b{color:var(--comments-color-text)}.comments__report-header{justify-content:space-between;align-items:center;gap:var(--comments-space-2);margin-block-end:var(--comments-space-3);display:flex}.comments__report-title{margin:0;font-size:1.05em}.comments__report-close{min-block-size:var(--comments-control-size);padding:var(--comments-space-1) var(--comments-space-3);border-radius:var(--comments-radius);background:0 0;border:1px solid #0000;justify-content:center;align-items:center;font-size:1.25em;display:inline-flex}.comments__report-close:hover{background:var(--comments-color-surface-muted)}.comments__report-quote{margin:0 0 var(--comments-space-3);padding:var(--comments-space-2) var(--comments-space-3);border-inline-start:3px solid var(--comments-color-border);background:var(--comments-color-surface-muted);font-size:.875em}.comments__report-reason{align-items:flex-start;gap:var(--comments-space-2);padding:var(--comments-space-2) var(--comments-space-3);border:1px solid var(--comments-color-border);border-radius:var(--comments-radius);cursor:pointer;margin-block-end:var(--comments-space-2);display:flex}.comments__report-reason:has(input:checked){border-color:var(--comments-color-accent)}.comments__report-reason input{margin-block-start:.25em}.comments__report-reason-label{font-weight:600;display:block}.comments__report-reason-description{color:var(--comments-color-muted);font-size:.875em;display:block}.comments__comment{background:0 0;border:0;border-radius:0;padding:0}.comments__list{gap:1.25rem}.comments verbb-editor{--verbb-editor-accent:var(--comments-color-accent);--verbb-editor-accent-fg:var(--comments-color-on-accent);--verbb-editor-bg:var(--comments-color-surface);--verbb-editor-fg:var(--comments-color-text);--verbb-editor-muted:var(--comments-color-muted);--verbb-editor-border:var(--comments-color-control-border);--verbb-editor-hover:var(--comments-color-surface-muted);--verbb-editor-danger:var(--comments-color-danger);--verbb-editor-radius:var(--comments-radius);--verbb-editor-font-family:inherit}.comments verbb-editor .verbb-editor.is-collapsed{border-radius:999px}.comments verbb-editor .verbb-editor.is-collapsed .verbb-editor__body{padding-inline:16px}.comments verbb-editor .verbb-editor__head .comments__posting-as,.comments verbb-editor .verbb-editor__head .comments__guest-fields{flex:1 0 100%}.comments verbb-editor .verbb-editor__head .comments__posting-as{flex-basis:auto}.comments__meta-item{color:var(--comments-color-muted);font-size:.875em}.comments__meta-item:before{content:\"· \"}.comments__fields{gap:var(--comments-space-1);margin:var(--comments-space-2) 0 0;font-size:.875em;display:grid}.comments__field-value{gap:var(--comments-space-2);flex-wrap:wrap;display:flex}.comments__field-name{color:var(--comments-color-muted);font-weight:600}.comments__field-text{margin:0}.comments__field-link,.comments__field-file{color:var(--comments-color-link);overflow-wrap:anywhere}.comments__field-files{align-items:center;gap:var(--comments-space-2);flex-wrap:wrap;display:flex}span.comments__field-file{color:inherit}.comments__field-thumb{border-radius:var(--comments-radius);block-size:4rem;inline-size:4rem;box-shadow:inset 0 0 0 1px var(--comments-color-border);display:block}.comments__field--files{justify-items:start}.comments__field--files>:is(.comments__uploads,.comments__upload-row){margin-block-start:var(--comments-space-1)}.comments__upload-row{align-items:center;gap:var(--comments-space-1) var(--comments-space-3);flex-wrap:wrap;display:flex}.comments__upload-limit{color:var(--comments-color-muted);font-size:.8125rem}.comments__uploads{gap:var(--comments-space-2);flex-wrap:wrap;margin:0;padding:0;list-style:none;display:flex}.comments__upload{border-radius:var(--comments-radius);background:var(--comments-color-surface-muted);block-size:4rem;min-inline-size:0;max-inline-size:15rem;box-shadow:inset 0 0 0 1px var(--comments-color-border);align-items:center;gap:.5625rem;padding-block:0;padding-inline:.375rem 2rem;display:flex;position:relative}.comments__upload--failed{box-shadow:inset 0 0 0 1px var(--comments-color-danger)}.comments__upload--uploading{opacity:.75}.comments__upload-icon{background:var(--comments-color-surface);block-size:2.5rem;inline-size:2.125rem;box-shadow:0 0 0 1px var(--comments-color-border);color:var(--comments-color-accent);border-radius:.3125rem;flex:none;place-items:center;display:grid}.comments__upload-text{gap:.1875rem;min-inline-size:0;font-size:.8125rem;display:grid}.comments__upload-name{text-overflow:ellipsis;white-space:nowrap;font-weight:600;overflow:hidden}.comments__upload-meta{color:var(--comments-color-muted)}.comments__upload--failed .comments__upload-meta{color:var(--comments-color-danger)}.comments__upload-remove,.comments__upload-retry{background:var(--comments-color-toast);block-size:1.375rem;inline-size:1.375rem;color:var(--comments-color-on-toast);cursor:pointer;border:0;border-radius:50%;place-items:center;padding:0;display:grid;position:absolute;inset-block-start:.25rem;inset-inline-end:.25rem}.comments__upload-retry{inset-block:auto .25rem}.comments__upload-remove .comments__icon,.comments__upload-retry .comments__icon{stroke-width:2.4px;block-size:.75rem;inline-size:.75rem}@media (pointer:coarse){.comments__upload-remove:after,.comments__upload-retry:after{content:\"\";block-size:2.75rem;inline-size:2.75rem;position:absolute}}.comments__upload-add{align-items:center;gap:var(--comments-space-1);display:inline-flex}.comments__loading[aria-busy=true]{animation:1.6s ease-in-out infinite comments-pulse}@keyframes comments-pulse{50%{opacity:.55}}[dir=rtl] :is(.comments__icon--reply,.comments__frame-reply>.comments__frame-icon){transform:scaleX(-1)}.comments__load-error>.comments__loading{margin-block-end:var(--comments-space-2)}", u = "verbb-comments", d, f = /* @__PURE__ */ new Set();
function p(e) {
	try {
		let t = new URL(e, globalThis.location?.href);
		return (t.protocol === "https:" || t.protocol === "http:") && f.has(t.origin);
	} catch {
		return !1;
	}
}
function m() {
	let e = globalThis;
	if (!e.trustedTypes) return null;
	if (d === void 0) try {
		d = e.trustedTypes.createPolicy(u, {
			createHTML: (e) => e,
			createScriptURL(e) {
				if (!p(e)) throw TypeError("Comments only loads Editor from the data API’s origin or its own.");
				return e;
			}
		});
	} catch {
		d = null;
	}
	return d;
}
function h(e) {
	let t = m();
	return t ? t.createHTML(e) : e;
}
// packages/comments-browser/src/directives.ts
var g = /* @__PURE__ */ new Map(), _ = /* @__PURE__ */ new Set(), v = class extends a {
	constructor(e) {
		if (super(e), this.applied = /* @__PURE__ */ new Map(), e.type !== o.ELEMENT) throw Error("Comments: attributes() only works on an element.");
	}
	render(e) {
		return i;
	}
	update(e, [t]) {
		let n = e.element, i = /* @__PURE__ */ new Map();
		for (let [e, n] of Object.entries(t)) (_.has(e) || /^[a-zA-Z_:][-a-zA-Z0-9_:.]*$/.test(e) && _.add(e)) && i.set(e, n === !0 ? "" : n);
		for (let e of this.applied.keys()) i.has(e) || n.removeAttribute(e);
		for (let [e, t] of i) (this.applied.get(e) !== t || n.getAttribute(e) !== t) && n.setAttribute(e, t);
		return this.applied = i, r;
	}
}, y = s(v);
g.set(v, { attributes: ([e]) => e });
var b = class extends a {
	constructor(e) {
		if (super(e), e.type !== o.ELEMENT) throw Error("Comments: richHtml() only works on an element.");
	}
	render(e) {
		return i;
	}
	update(e, [t]) {
		return t !== this.last && (this.last = t, e.element.innerHTML = h(t)), r;
	}
}, x = s(b);
g.set(b, { inner: ([e]) => String(e ?? "") });
var S = class extends a {
	constructor(e) {
		if (super(e), this.element = null, this.tag = "", e.type !== o.CHILD) throw Error("Comments: a custom element part goes where content goes.");
	}
	render(e, t) {
		return e;
	}
	update(e, [t, n]) {
		return this.element && this.tag === t || (this.tag = t, this.element = document.createElement(t)), Object.assign(this.element, n), this.element;
	}
};
s(S), g.set(S, { child: ([e]) => {
	let t = String(e);
	return /^[a-z][a-z0-9._-]*-[a-z0-9._-]*$/.test(t) ? {
		_$litType$: 1,
		strings: [`<${t}></${t}>`],
		values: []
	} : i;
} });
var C = c([], () => "")._$litDirective$;
g.set(C, { child: (e) => {
	let [t, n, r] = e, i = r ?? n;
	return Array.from(t, (e, t) => i(e, t));
} });
// packages/comments-browser/src/labels.ts
var ee = {
	comments: "Comments",
	showComments: "Show comments",
	showCommentsCount: "Show comments ({count})",
	loading: "Loading comments…",
	guest: "Guest",
	error: "Something went wrong. Please try again.",
	tryAgain: "Try again",
	moderation: "Moderation",
	onThisPage: "on this page",
	hold: "Hold",
	removedNote: "Removed · only moderators see this",
	chooseOption: "Choose…",
	formFailed: "The comment form couldn’t load. Please try again.",
	gif: "GIF",
	gifAdd: "Add a GIF",
	gifSearch: "Search GIPHY",
	gifResults: "GIFs",
	gifRemove: "Remove GIF",
	gifEmpty: "No GIFs found.",
	gifPoweredBy: "Powered by GIPHY",
	gifUnavailable: "GIFs can’t be loaded right now.",
	foldedReports: "Comment marked as inappropriate",
	foldedDownvotes: "Comment hidden due to low rating",
	showFolded: "Show comment",
	authorScore: "Total votes across this user’s comments"
};
function w(...e) {
	let t = { ...ee };
	for (let n of e) for (let [e, r] of Object.entries(n ?? {})) typeof r == "string" && r !== "" && (t[e] = r);
	return t;
}
function T(e, t) {
	return e.replace(/\{(\w+)\}/g, (e, n) => n in t ? String(t[n]) : e);
}
// packages/comments-core/dist/store.js
function E(e, t) {
	return (e.replies[t]?.uids ?? []).flatMap((t) => e.comments[t] ?? []);
}
// packages/comments-browser/src/view.ts
var te = () => ({
	collapsed: /* @__PURE__ */ new Set(),
	fullDates: /* @__PURE__ */ new Set(),
	hideHeld: !1,
	highlight: null,
	toast: null,
	live: "",
	reportUid: null,
	busy: /* @__PURE__ */ new Set(),
	pendingVotes: /* @__PURE__ */ new Map(),
	openForm: null,
	reportError: null,
	joinOpen: !1,
	menus: /* @__PURE__ */ new Set(),
	unfolded: /* @__PURE__ */ new Set()
});
function D(e) {
	let t = e.permalink ? e.permalink.slice(e.permalink.indexOf("#") + 1) : "";
	return /^comment-[\w-]+$/.test(t) ? t : `comment-${e.uid}`;
}
var O = "ugc nofollow noopener";
function k(e) {
	if (typeof e != "string" || e.trim() === "") return null;
	let t = e.trim(), n = typeof location > "u" ? null : location.href;
	try {
		if (t.startsWith("/")) {
			if (!n) return /^\/(?![/\\])[^\s\\]*$/.test(t) ? t : null;
			let e = new URL(t, n);
			return e.origin === new URL(n).origin ? e.href : null;
		}
		let e = new URL(t);
		return e.protocol === "http:" || e.protocol === "https:" ? e.href : null;
	} catch {
		return null;
	}
}
function A(e) {
	return Array.isArray(e.value) ? e.value.filter((e) => !!e && typeof e == "object") : [];
}
function ne(t) {
	let n = k(t.url), r = String(t.filename ?? "");
	return n && t.kind === "image" ? e`<a class="comments__field-file comments__field-file--image" href=${n} rel=${O}><img class="comments__field-thumb" src=${n} alt=${r} loading="lazy" width=${t.width ?? i} height=${t.height ?? i}></a>` : n ? e`<a class="comments__field-file" href=${n} rel=${O}>${r}</a>` : e`<span class="comments__field-file">${r}</span>`;
}
function re(t, n = 0) {
	let r = n && t.text.length > n ? `${t.text.slice(0, n)}…` : t.text;
	if (t.type === "url") {
		let n = k(t.value);
		return n ? e`<a class="comments__field-link" href=${n} rel=${O}>${r}</a>` : r;
	}
	if (t.type === "file" && !n) {
		let n = A(t);
		return n.length ? e`<span class="comments__field-files">${n.map(ne)}</span>` : r;
	}
	return r;
}
function ie(e) {
	return !!e.text || e.type === "file" && A(e).length > 0;
}
function ae(e, t, n, r = 0) {
	return e.field("display", n.handle, {
		field: n,
		comment: t,
		value: n.value,
		text: n.text
	}, () => re(n, r));
}
function oe(t, n) {
	return n.fields.filter((e) => e.placement === "inline" && ie(e)).map((r) => e`<span class=${`comments__meta-item comments__field-value--${r.handle}`}>${ae(t, n, r, 40)}</span>`);
}
function se(t, n, r) {
	let a = n.fields.filter((e) => e.placement === "details" && ie(e));
	return a.length ? t.part("fields", {
		...r,
		fields: a
	}, () => e`<dl class="comments__fields">${a.map((r) => e`<div class=${`comments__field-value comments__field-value--${r.handle}`}><dt class="comments__field-name">${r.label}</dt><dd class="comments__field-text">${ae(t, n, r)}</dd></div>`)}</dl>`) : i;
}
// packages/comments-browser/src/parts/icons.ts
var ce = {
	heart: n`<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7z"/>`,
	up: n`<path d="M12 19V5M5 12l7-7 7 7"/>`,
	down: n`<path d="M12 5v14M19 12l-7 7-7-7"/>`,
	reply: n`<path d="m9 17-5-5 5-5"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/>`,
	more: n`<circle cx="5" cy="12" r="1.3"/><circle cx="12" cy="12" r="1.3"/><circle cx="19" cy="12" r="1.3"/>`,
	bell: n`<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>`,
	user: n`<circle cx="12" cy="8" r="4.5"/><path d="M20 21a8 8 0 0 0-16 0"/>`,
	clock: n`<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>`,
	spam: n`<path d="M7.9 2h8.2L22 7.9v8.2L16.1 22H7.9L2 16.1V7.9z"/><path d="M12 8v4M12 16h.01"/>`,
	flag: n`<path d="M4 22V4c3-2 6-1 8 0s5 2 8 0v10c-3 2-6 1-8 0s-5-2-8 0"/>`,
	removed: n`<path d="M10.7 5.1A10 10 0 0 1 12 5c7 0 10 7 10 7a13 13 0 0 1-1.7 2.7M6.6 6.6A13.5 13.5 0 0 0 2 12s3 7 10 7a9.7 9.7 0 0 0 5.4-1.6M2 2l20 20M9.9 9.9a3 3 0 0 0 4.2 4.2"/>`,
	close: n`<path d="M18 6 6 18M6 6l12 12"/>`,
	check: n`<path d="M20 6 9 17l-5-5"/>`,
	alert: n`<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>`,
	info: n`<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>`,
	file: n`<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/>`,
	attach: n`<path d="m21 11-8.6 8.6a5 5 0 0 1-7-7l8.6-8.6a3.3 3.3 0 0 1 4.7 4.7l-8.6 8.6a1.7 1.7 0 0 1-2.4-2.4L15.6 7"/>`,
	retry: n`<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/>`
};
function j(t) {
	return e`<svg class=${`comments__icon comments__icon--${t}`} width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${ce[t]}</svg>`;
}
function M(t, n = "") {
	return e`<svg class=${`comments__frame-icon${n ? ` ${n}` : ""}`} width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${ce[t]}</svg>`;
}
var le = {
	approve: "approve",
	keep: "keep",
	remove: "remove",
	restore: "restore",
	spam: "spam",
	"not-spam": "notSpam",
	hold: "hold"
}, ue = /* @__PURE__ */ new Set([
	"held",
	"spam",
	"pending",
	"removed",
	"reported"
]);
function N(e, t) {
	return e.state.permissions[t] ?? null;
}
function P(e, t) {
	return t.moderation ?? N(e, t.uid)?.moderation ?? null;
}
var F = /* @__PURE__ */ new Set([
	"held",
	"spam",
	"removed"
]);
function I(t, n) {
	if (t.ui.hideHeld && F.has(n.state)) return i;
	let a = t.budget;
	if (a && !a.drawn.has(n.uid)) {
		if (a.left <= 0) return a.more = !0, i;
		a.left--, a.drawn.add(n.uid);
	} else if (a?.adding && L(t, n, a.drawn)) return r;
	return t.part("comment", z(t, n), () => de(t, n), {
		around: (r) => H(t, n, e`${r}${U(t, n)}`),
		inside: () => B(t, n)
	});
}
function L(e, t, n) {
	return E(e.state, t.uid).every((t) => e.ui.hideHeld && F.has(t.state) || n.has(t.uid) && L(e, t, n));
}
var R = /* @__PURE__ */ new WeakMap();
function z(e, t) {
	let n = R.get(e);
	n || (n = /* @__PURE__ */ new Map(), R.set(e, n));
	let r = n.get(t.uid);
	return r && r.comment === t || (r = {
		comment: t,
		permissions: N(e, t.uid),
		viewer: e.state.viewer,
		conversation: e.state.conversation,
		actions: e.actions(t.uid),
		form: () => W(e, t),
		replies: () => Te(e, t)
	}, n.set(t.uid, r)), r;
}
function de(t, n) {
	return H(t, n, n.state === "placeholder" ? B(t, n) : e`${B(t, n)}${U(t, n)}`);
}
function B(t, n) {
	return n.state === "placeholder" ? t.part("placeholder", z(t, n), () => e`<p class="comments__placeholder">${t.labels.unavailable}</p>`) : V(t, n) ? e`${K(t, n)}${fe(t, n)}${be(t, n)}${Ce(t, n)}` : e`${K(t, n)}${t.part("content", z(t, n), () => _e(t, n))}${ve(t, n)}${be(t, n)}${Ce(t, n)}`;
}
function V(e, t) {
	return !!t.folded && !e.ui.unfolded.has(t.uid);
}
function fe(t, n) {
	let { labels: r } = t, a = n.folded === "downvotes" ? r.foldedDownvotes : r.foldedReports;
	return e`<div class="comments__folded" data-comments-folded=${n.folded ?? i}><p class="comments__folded-label">${a}</p><button ${y(t.control("quietButton", {
		identify: "comments__folded-show",
		attributes: {
			type: "button",
			"data-comments-action": "unfold",
			"data-comments-comment-uid": n.uid
		}
	}))}>${r.showFolded}</button></div>`;
}
function H(t, n, r) {
	let { labels: a } = t, o = n.state === "placeholder", s = n.state, c = [
		"comments__comment",
		s === "held" || s === "spam" || s === "removed" ? "comments__comment--held" : "",
		s === "pending" ? "comments__comment--pending" : "",
		s === "reported" || s === "approved" && N(t, n.uid)?.moderation?.openReportCount ? "comments__comment--reported" : "",
		t.ui.highlight === n.uid ? "comments__comment--highlight" : ""
	].filter(Boolean).join(" "), l = n.author?.name ?? a.guest;
	return e`<li class=${c} data-comments-comment data-comments-comment-uid=${n.uid} data-comments-depth=${n.depth} data-comments-visual-depth=${Math.min(n.depth, 4)} data-comments-state=${s}><article id=${D(n)} tabindex="-1" aria-label=${o ? i : T(a.commentBy, { name: l })}>${r}${Te(t, n)}</article></li>`;
}
function U(t, n) {
	return e`<div class="comments__contextual-editor" data-comments-region="contextual-editor" data-comments-comment-uid=${n.uid}>${W(t, n)}</div>`;
}
function W(e, t) {
	let n = e.ui.openForm;
	return n && n.uid === t.uid ? e.form(`${n.mode}:${t.uid}`) : i;
}
function G(t, n, r = 32) {
	return n?.avatarUrl ? e`<img ${y(t.control("avatar", { attributes: {
		src: n.avatarUrl,
		alt: "",
		width: r,
		height: r,
		loading: "lazy"
	} }))}>` : e`<span ${y(t.control("avatar", {
		style: "comments__avatar--initials",
		attributes: {
			"data-tone": n?.avatarTone ?? 0,
			"aria-hidden": "true"
		}
	}))}>${n?.initials ?? ""}</span>`;
}
function K(t, n) {
	let r = z(t, n), a = n.author?.badges ?? [];
	return e`<div class="comments__author">${t.state.conversation?.showAvatars === !1 ? i : t.part("avatar", r, () => G(t, n.author))}<div class="comments__author-meta">${t.part("authorName", r, () => n.author?.name ? e`<span class="comments__author-name">${n.author.name}</span>` : i)}${pe(t, n)}${a.map((e) => t.part("badge", {
		...r,
		badge: e
	}, () => me(e)))}${t.part("meta", r, () => he(t, n))}</div></div>`;
}
function pe(t, n) {
	let r = n.author?.isGuest ? null : n.author?.score;
	return typeof r == "number" ? e`<span class=${`comments__author-score${r > 0 ? " comments__author-score--positive" : r < 0 ? " comments__author-score--negative" : ""}`} title=${t.labels.authorScore}><span class="comments__visually-hidden">${t.labels.authorScore}: </span>${r > 0 ? `+${r}` : String(r)}</span>` : i;
}
function me(t) {
	return e`<span class=${`comments__badge comments__badge--${t.type.replace(/[^\w-]/g, "")}`}>${t.label}</span>`;
}
function he(t, n) {
	let r = n.display, a = t.ui.fullDates.has(n.uid), o = V(t, n) ? i : oe(t, n);
	return e`${r && n.createdAt ? e`<a ${y(t.control("link", {
		identify: "comments__permalink",
		attributes: {
			href: n.permalink ?? `#${D(n)}`,
			"data-comments-action": "toggle-date",
			"data-comments-comment-uid": n.uid
		}
	}))}><time class="comments__date" datetime=${n.createdAt} title=${r.fullDate}>${a ? r.fullDate : r.timeAgo || r.fullDate}</time></a>` : i}${o}${n.editedAt ? e`<span class="comments__edited" title=${n.editedAt}>${t.labels.edited}</span>` : i}`;
}
function ge(e, t) {
	return e && t && t > e ? "comments__gif comments__gif--portrait" : "comments__gif";
}
function _e(t, n) {
	let r = n.content;
	if (!r) return e`<div class="comments__content" dir="auto"></div>`;
	let a = r.text.split("\n");
	return e`<div class="comments__content" dir="auto">${r.format === "rich" && r.html ? e`<div class="comments__content-rich" ${x(r.html)}></div>` : r.text ? e`<p class="comments__content-plain">${a.map((t, n) => n ? e`<br>${t}` : t)}</p>` : i}${r.gifUrl ? e`<img class=${ge(r.gifWidth, r.gifHeight)} src=${r.gifUrl} alt=${t.labels.gif} loading="lazy" width=${r.gifWidth ?? i} height=${r.gifHeight ?? i}>` : i}</div>`;
}
function ve(e, t) {
	return se(e, t, z(e, t));
}
function ye(e) {
	return e.state !== "approved" && e.state !== "reported";
}
function be(e, t) {
	if (ye(t)) {
		let n = N(e, t.uid);
		return n?.canEdit || n?.canDelete ? xe(e, t) : i;
	}
	return e.part("actions", z(e, t), () => xe(e, t));
}
function xe(t, n) {
	let { labels: r } = t, a = N(t, n.uid), o = t.state.conversation?.interactionMode ?? "like", s = ye(n), c = o === "none" || s ? null : n.interaction, l = t.ui.pendingVotes.has(n.uid) ? t.ui.pendingVotes.get(n.uid) : void 0, u = l === void 0 ? a?.vote ?? null : l, d = a?.vote ?? null, f = (e) => l === void 0 ? 0 : (u === e) - +(d === e), p = (c?.upvotes ?? 0) + f("upvote"), m = (c?.downvotes ?? 0) + f("downvote"), h = o === "updown", g = P(t, n), _ = n.state === "approved" && !g?.openReportCount ? g?.actions ?? [] : [], v = !s && !!n.permalink, b = !(!a?.canReport || a.reported), x = v || a?.canEdit || a?.canDelete || b || _.length > 0, S = D(n);
	if (!c && !a?.canReply && !x) return i;
	let C = c ? e`<div class="comments__interactions" data-comments-interaction-mode=${o}>${a?.canVote ? e`<button ${y(t.control("quietButton", {
		identify: "comments__vote comments__vote--up",
		attributes: {
			type: "button",
			"data-comments-action": "vote",
			"data-comments-vote": "upvote",
			"data-comments-comment-uid": n.uid,
			"aria-pressed": u === "upvote" ? "true" : "false"
		}
	}))}>${j(h ? "up" : "heart")}<span class=${h || p > 0 ? "comments__visually-hidden" : "comments__vote-label"}>${h ? r.upvote : r.like}</span>${!h && p > 0 ? e`<span class="comments__vote-count">${p}</span>` : i}</button>` : !h && p > 0 ? e`<span class="comments__vote-total">${j("heart")}<span class="comments__visually-hidden">${r.likes}: </span><span class="comments__vote-count">${p}</span></span>` : i}${h ? e`<span class="comments__score"><span class="comments__visually-hidden">${r.score}: </span>${p - m}</span>` : i}${h && a?.canDownvote ? e`<button ${y(t.control("quietButton", {
		identify: "comments__vote comments__vote--down",
		attributes: {
			type: "button",
			"data-comments-action": "vote",
			"data-comments-vote": "downvote",
			"data-comments-comment-uid": n.uid,
			"aria-pressed": u === "downvote" ? "true" : "false"
		}
	}))}>${j("down")}<span class="comments__visually-hidden">${r.downvote}</span></button>` : i}</div>` : i, ee = a?.canReply ? e`<button ${y(t.control("quietButton", {
		identify: "comments__action",
		attributes: {
			type: "button",
			"data-comments-action": "reply",
			"data-comments-comment-uid": n.uid,
			"aria-busy": t.ui.busy.has(`reply:${n.uid}`) ? "true" : null
		}
	}))}>${j("reply")}${r.reply}</button>` : i, w = (t, r, a = {}, o = !1) => e`<button type="button" class=${`comments__menu-item${o ? " comments__menu-item--danger" : ""}`} data-comments-action=${t} data-comments-comment-uid=${n.uid} data-comments-moderation-action=${a.moderation ?? i}>${r}</button>`, T = t.mode === "string" || t.ui.menus.has(n.uid), E = x ? e`<details class="comments__menu"><summary ${y(t.control("quietButton", {
		identify: "comments__action comments__menu-toggle",
		attributes: {
			"data-comments-comment-uid": n.uid,
			"aria-busy": t.ui.busy.has(`menu:${n.uid}`) ? "true" : null
		}
	}))}>${j("more")}<span class="comments__visually-hidden">${r.moreActions}</span></summary>${T ? e`<div class="comments__menu-items">${v ? w("copy-link", r.copyLink) : i}${a?.canEdit ? w("edit", r.edit) : i}${b ? w("report", r.report) : i}${a?.canDelete ? w("delete", r.delete, {}, !0) : i}${_.length ? e`<div class="comments__menu-group" role="group" aria-labelledby=${`${S}-moderator-actions`}><span class="comments__menu-heading" id=${`${S}-moderator-actions`}>${r.moderator}</span>${_.map((e) => w("moderate", Se(t, e, !0), { moderation: e }, !0))}</div>` : i}</div>` : i}</details>` : i;
	return e`<div class="comments__actions">${C}${ee}${E}</div>`;
}
function Se(e, t, n = !1) {
	let { labels: r } = e;
	return n && t === "spam" ? r.markSpam : r[le[t] ?? t] ?? t;
}
function Ce(e, t) {
	let n = P(e, t), r = t.state === "reported" || !!(t.state === "approved" && n?.openReportCount);
	return !ue.has(t.state) && !r ? i : e.part("review", {
		...z(e, t),
		moderation: n
	}, () => we(e, t, n, r));
}
function we(t, n, r, a) {
	let { labels: o } = t, s = a ? "flag" : n.state === "spam" ? "spam" : n.state === "removed" ? "removed" : "clock", c = r?.reviewLabel ?? (n.state === "removed" ? o.removedNote : n.state === "pending" ? o.awaitingApproval : ""), l = r?.actions ?? [];
	return e`<div class="comments__review" data-comments-state-badge=${n.state}><p class="comments__review-label">${j(s)}${c}</p>${l.length ? e`<div class="comments__moderation-actions" role="group" aria-label=${o.moderation}>${l.map((r, i) => e`<button ${y(t.control(i === 0 ? "primaryButton" : "secondaryButton", { attributes: {
		type: "button",
		"data-comments-action": "moderate",
		"data-comments-moderation-action": r,
		"data-comments-comment-uid": n.uid,
		"aria-busy": t.ui.busy.has(`moderate:${n.uid}:${r}`) ? "true" : null
	} }))}>${Se(t, r)}</button>`)}</div>` : i}</div>`;
}
function Te(t, n) {
	let r = t.state.replies[n.uid], a = E(t.state, n.uid), o = r?.count ?? n.replies.count, s = !!(r ? r.next : n.replies.next) && o > a.filter((e) => e.state === "approved" || e.state === "reported").length;
	if (!a.length && !s) return i;
	let l = `${D(n)}-replies`, u = t.ui.collapsed.has(n.uid), d = Math.max(0, o - a.filter((e) => e.state === "approved" || e.state === "reported").length);
	return e`<div class="comments__replies" data-comments-replies data-comments-root-uid=${n.uid}>${a.length ? e`<button ${y(t.control("quietButton", {
		identify: "comments__toggle-replies",
		attributes: {
			type: "button",
			"data-comments-action": "toggle-replies",
			"data-comments-comment-uid": n.uid,
			"aria-expanded": u ? "false" : "true",
			"aria-controls": l
		}
	}))}>${u ? t.labels.showReplies : t.labels.hideReplies}</button><ol class="comments__replies-list" id=${l} role="list" ?hidden=${u}>${c(a, (e) => e.uid, (e) => I(t, e))}</ol>` : i}${s ? e`<div class="comments__load-more" ?hidden=${u}><button ${y(t.control("secondaryButton", {
		identify: "comments__load-more-button",
		attributes: {
			type: "button",
			"data-comments-action": "load-replies",
			"data-comments-comment-uid": n.uid,
			"aria-controls": a.length ? l : null,
			"aria-busy": t.ui.busy.has(`replies:${n.uid}`) || r?.loading ? "true" : null
		}
	}))}>${t.labels.loadMoreReplies}${d ? ` (${d})` : ""}</button></div>` : i}</div>`;
}
// packages/comments-browser/src/parts/form.ts
function Ee(e) {
	return `comments__editor comments__editor--${e}`;
}
var q = (e, t) => `${e.idPrefix}-${t.replace(/[^\w-]/g, "-")}-error`, De = /* @__PURE__ */ new Set();
function J(t, n) {
	let r = t.errors[n];
	return r ? e`<p class="comments__field-error" id=${q(t, n)}>${r}</p>` : i;
}
function Y(e, t) {
	return e.errors[t] ? {
		"aria-invalid": "true",
		"aria-describedby": q(e, t)
	} : {
		"aria-invalid": null,
		"aria-describedby": null
	};
}
function Oe(t) {
	let { limit: n, length: r, labels: i } = t;
	if (!(n > 0) || r < n * .8) return e`<span class="comments__frame-count"></span>`;
	let a = n - r, o = 2 * Math.PI * 8, s = Math.min(r / n, 1), c = a < 0 ? " comments__frame-count--bad" : a <= n * .1 ? " comments__frame-count--warn" : "";
	return e`<span class=${`comments__frame-count${c}`} title=${T(i.characterCount, {
		count: r.toLocaleString(),
		limit: n.toLocaleString()
	})}><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><circle class="comments__ring-bg" cx="10" cy="10" r=${8}></circle><circle class="comments__ring-fg" cx="10" cy="10" r=${8} stroke-dasharray=${o} stroke-dashoffset=${o * (1 - s)}></circle></svg><span>${a}</span><span class="comments__visually-hidden">${a < 0 ? T(i.tooLong, { count: -a }) : T(i.charactersLeft, { count: a })}</span></span>`;
}
function ke(t) {
	let n = t.limit > 0 ? t.length - t.limit : 0;
	return n > 0 ? e`<span class="comments__frame-status comments__frame-status--bad">${M("alert")}<span class="comments__frame-status-text">${T(t.labels.tooLong, { count: n })}</span></span>` : t.draftState ? e`<span class=${`comments__frame-status${t.draftState === "faded" ? " comments__frame-status--faded" : ""}`}>${M("check")}<span class="comments__frame-status-text">${t.labels.draftSaved}</span></span>` : e`<span class="comments__frame-status"></span>`;
}
function Ae(t) {
	let { labels: n, viewer: r } = t, a = r && !r.isGuest ? r : null, o = `${t.idPrefix}-comment-body`, s = `${t.idPrefix}-comment-label`, c = !!(t.replyTo || a || t.guest.show), l = t.fields.some((e) => X(e) === "above"), u = t.fields.some((e) => X(e) === "below");
	return e`${t.errors.form ? e`<p class="comments__form-error" tabindex="-1">${t.errors.form}</p>` : i}<div class="comments__editor-row">${t.avatars === !1 ? i : a ? je(t, a) : e`<span ${y(t.control("avatar", {
		style: "comments__avatar--guest",
		attributes: { "aria-hidden": "true" }
	}))}>${j("user")}</span>`}<div class=${`comments__frame${t.fields.length ? " comments__frame--fields" : ""}`} ?data-comments-collapsed=${t.collapsed}>${c ? e`<div class="comments__frame-head">${t.replyTo ? Me(t) : i}${a ? t.slots.postingAs : i}${t.guest.show ? t.slots.guestFields : i}</div>` : i}${l ? t.slots.fieldsAbove : i}<div class="comments__frame-box"><label class="comments__visually-hidden" id=${s} for=${o}>${n.yourComment}</label><textarea ${y(t.control("textarea", {
		identify: "comments__textarea-fallback",
		attributes: {
			id: o,
			name: "content",
			rows: 1,
			placeholder: t.placeholder,
			required: !0,
			"data-comments-body": !0,
			...Y(t, "content")
		}
	}))}></textarea>${t.notice ? e`<div class="comments__frame-notice" role="status">${M("info")}<span class="comments__frame-notice-text">${t.notice.message}</span>${t.notice.action ? e`<button type="button" class="comments__frame-link" data-comments-action="discard-draft">${t.notice.action}</button>` : i}</div>` : e`<div class="comments__frame-notice" role="status" hidden></div>`}</div>${t.slots.editor}${t.gifs ? t.slots.gifArea : i}${u ? t.slots.formFields : i}<div class="comments__frame-foot"><span class="comments__frame-meta">${ke(t)}${Oe(t)}</span>${t.gifs ? t.slots.gifButton : i}${t.slots.cancel}<button ${y(t.control("primaryButton", {
		identify: "comments__submit",
		attributes: {
			type: "submit",
			"aria-label": t.submitLabel,
			"aria-disabled": t.posting || t.blocker ? "true" : "false",
			"aria-description": !t.posting && t.blocker ? t.blocker : null,
			"data-comments-posting": t.posting ? !0 : null
		}
	}))}><span class="comments__submit-label">${t.posting ? n.posting : t.submitLabel}</span><kbd class="comments__submit-keys">${t.shortcut}</kbd>${M("up", "comments__submit-icon")}</button></div></div>${J(t, "content")}</div>`;
}
function je(e, t) {
	return G(e, t, 36);
}
function Me(t) {
	let [n, ...r] = t.labels.replyingTo.split("{name}");
	return e`<p class="comments__frame-reply">${M("reply")}<span class="comments__frame-reply-text">${n}<b>${t.replyTo}</b>${r.join("{name}")}</span><button type="button" class="comments__frame-reply-cancel" data-comments-action="cancel-editor" aria-label=${t.labels.cancelReply}>${M("close")}</button></p>`;
}
function Ne(t) {
	let n = t.viewer;
	return !n || n.isGuest ? i : t.part("postingAs", { viewer: n }, () => {
		let [r, ...i] = t.labels.postingAs.split("{name}");
		return e`<span>${r}<b>${n.name}</b>${i.join("{name}")}</span>${n.badges.map(me)}`;
	});
}
function Pe(t) {
	let { labels: n, guest: r } = t, a = (e) => `${t.idPrefix}-guest-${e}`, o = r.required ? e` <span class="comments__field-required" aria-hidden="true">*</span>` : i;
	return e`<legend class="comments__visually-hidden">${n.yourDetails}</legend><label class="comments__field" for=${a("name")}><span class="comments__field-label">${n.yourName}${o}</span><input ${y(t.control("input", { attributes: {
		id: a("name"),
		name: "guest[name]",
		type: "text",
		autocomplete: "name",
		value: r.name,
		required: r.required,
		...Y(t, "guest.name")
	} }))}>${J(t, "guest.name")}</label><label class="comments__field" for=${a("email")}><span class="comments__field-label">${n.yourEmail}${o}<span class="comments__field-hint">${n.notShownPublicly}</span></span><input ${y(t.control("input", { attributes: {
		id: a("email"),
		name: "guest[email]",
		type: "email",
		autocomplete: "email",
		value: r.email,
		required: r.required,
		...Y(t, "guest.email")
	} }))}>${J(t, "guest.email")}</label>${r.offerReplyEmails ? e`<label class="comments__field--checkbox" for=${a("notify")}><input ${y(t.control("checkbox", { attributes: {
		id: a("notify"),
		name: "guest[notifyReplies]",
		type: "checkbox",
		value: "1"
	} }))}><span>${n.replyEmails}</span></label>` : i}`;
}
function X(e) {
	return e.formPosition === "above" ? "above" : "below";
}
function Fe(t, n = "below") {
	let r = t.fields.filter((e) => X(e) === n);
	return t.part("formFields", {
		fields: r,
		position: n
	}, () => r.map((n) => e`<div class="comments__field-cell" data-comments-width=${n.width ?? 100}>${Ie(t, n)}</div>`));
}
function Ie(t, n) {
	let r = `${t.idPrefix}-${n.handle}`, a = `fields[${n.handle}]`, o = `fields.${n.handle}`, s = n.instructions ? `${r}-instructions` : null, c = [s, t.errors[o] ? q(t, o) : null].filter(Boolean).join(" ") || null, l = n.required ? e` <span class="comments__field-required" aria-hidden="true">*</span>` : i, u = n.instructions ? e`<p class="comments__field-instructions" id=${s}>${n.instructions}</p>` : i, d = `${r}-label`, f = {
		field: n,
		value: t.values[n.handle] ?? null,
		setValue: (e) => t.setValue(n.handle, e),
		error: t.errors[o] ?? null,
		id: r,
		name: a,
		labelId: d,
		describedBy: c,
		mode: t.mode,
		...n.type === "file" ? {
			files: t.fieldFiles?.(n.handle) ?? [],
			upload: (e) => t.upload?.(n.handle, e) ?? Promise.reject(/* @__PURE__ */ Error("Comments: uploads aren’t available here."))
		} : {}
	};
	return t.overridden(n.handle) ? e`<div class="comments__field comments__field-custom" data-comments-field=${n.handle} data-comments-field-override><span class="comments__field-label" id=${d}>${n.label}${l}</span>${u}${t.field("input", n.handle, f, () => Le(t, n, r, c, l, u))}${J(t, o)}</div>` : Le(t, n, r, c, l, u);
}
function Le(t, n, r, a, o, s) {
	let c = `fields[${n.handle}]`, l = `fields.${n.handle}`, u = `${r}-label`;
	if (n.type === "file") {
		let c = {
			inputId: r,
			labelId: u,
			describedBy: a,
			star: o,
			instructions: s
		};
		return t.fileTray ? t.fileTray(t, n, c) : e`<div class="comments__field comments__field-custom comments__field--files" data-comments-field-pending=${n.handle}><span class="comments__field-label" id=${u}>${n.label}${o}</span>${s}${t.trayFailed ? e`<p class="comments__field-error" role="alert">${t.labels.uploadsUnavailable ?? "Files can’t be added right now."}</p><button ${y(t.control("secondaryButton", {
			identify: "comments__upload-add",
			attributes: {
				type: "button",
				"data-comments-upload-action": "reload",
				"data-comments-upload-field": n.handle
			}
		}))}>${t.labels.tryAgain}</button>` : i}</div>`;
	}
	let d = {
		"aria-describedby": a,
		"aria-invalid": t.errors[l] ? "true" : null,
		"data-comments-field": n.handle
	}, f = Object.fromEntries(Object.entries(n.attributes ?? {}).filter(([e]) => /^(min|max|step|maxlength|minlength|pattern|placeholder)$/.test(e))), p = {
		"data-1p-ignore": !0,
		"data-lpignore": "true",
		"data-bwignore": !0,
		"data-form-type": "other"
	};
	if (n.type === "checkboxes" || n.type === "radio") {
		let u = n.type === "radio" ? "radio" : "checkbox";
		return e`<fieldset class="comments__field comments__field-custom" aria-describedby=${a ?? i}><legend class="comments__field-label">${n.label}${o}</legend>${s}${n.options.map((i, a) => e`<label class="comments__field--checkbox" for=${`${r}-${a + 1}`}><input ${y(t.control(u, { attributes: {
			id: `${r}-${a + 1}`,
			type: u,
			name: u === "checkbox" ? `${c}[]` : c,
			value: i.value,
			required: u === "radio" && n.required,
			"aria-invalid": a === 0 && t.errors[l] ? "true" : null,
			"aria-describedby": a === 0 && t.errors[l] ? q(t, l) : null,
			"data-comments-field": n.handle
		} }))}><span>${i.label}</span></label>`)}${J(t, l)}</fieldset>`;
	}
	if (n.type === "toggle") return e`<div class="comments__field comments__field-custom"><label class="comments__field-label" for=${r}>${n.label}</label>${s}<input ${y(t.control("checkbox", {
		identify: "comments__switch",
		attributes: {
			id: r,
			type: "checkbox",
			role: "switch",
			name: c,
			value: "1",
			...d
		}
	}))}>${J(t, l)}</div>`;
	if (n.type === "custom") return De.has(n.handle) || (De.add(n.handle), console.warn(`Comments: the "${n.handle}" field needs an input override to be drawn: Comments.configure({ fields: { ${n.handle}: { input } } }).`)), i;
	let m;
	return m = n.type === "select" ? e`<select ${y(t.control("select", { attributes: {
		id: r,
		name: n.multiple ? `${c}[]` : c,
		multiple: n.multiple,
		required: n.required,
		...d
	} }))}>${n.multiple ? i : e`<option value="">${t.labels.chooseOption}</option>`}${n.options.map((t) => e`<option value=${t.value}>${t.label}</option>`)}</select>` : n.type === "textarea" ? e`<textarea ${y(t.control("textarea", { attributes: {
		id: r,
		name: c,
		required: n.required,
		...f,
		...d,
		...p
	} }))}></textarea>` : e`<input ${y(t.control("input", { attributes: {
		id: r,
		name: c,
		type: n.type,
		required: n.required,
		...f,
		...d,
		...p
	} }))}>`, e`<div class="comments__field comments__field-custom"><label class="comments__field-label" for=${r}>${n.label}${o}</label>${s}${m}${J(t, l)}</div>`;
}
// packages/comments-browser/src/parts/report.ts
var Re = 200;
function ze(t) {
	let { labels: n, state: r, instanceId: a } = t, o = t.ui.reportUid ? r.comments[t.ui.reportUid] : void 0, s = (o?.content?.text ?? "").replace(/\s+/g, " ").trim(), c = s.length > Re ? `${s.slice(0, Re)}…` : s, l = r.conversation?.reportReasons ?? [];
	return e`<dialog class="comments__report-dialog" data-comments-report-dialog aria-labelledby=${`${a}-report-title`}><form class="comments__report-form" data-comments-form="report" novalidate>${t.ui.reportError ? e`<p class="comments__form-error" tabindex="-1">${t.ui.reportError}</p>` : i}<div class="comments__report-header"><h3 class="comments__report-title" id=${`${a}-report-title`}>${n.reportTitle}</h3><button type="button" class="comments__report-close" data-comments-action="cancel-report" aria-label=${n.close}>×</button></div><blockquote class="comments__report-quote" ?hidden=${!o}>${o?.author?.name ? e`<strong>${o.author.name}</strong>: ` : i}${c}</blockquote>${l.length ? e`<fieldset class="comments__report-fields"><legend class="comments__label">${n.reportReason}</legend>${l.map((n, r) => e`<label class="comments__report-reason" for=${`${a}-report-reason-${r + 1}`}><input ${y(t.control("radio", { attributes: {
		id: `${a}-report-reason-${r + 1}`,
		type: "radio",
		name: "reason",
		value: n.value,
		required: !0
	} }))}><span><span class="comments__report-reason-label">${n.label}</span>${n.description ? e`<span class="comments__report-reason-description">${n.description}</span>` : i}</span></label>`)}</fieldset>` : i}<label class="comments__field" for=${`${a}-report-details`}><span class="comments__label">${n.reportDetails}</span><span class="comments__field-instructions">${n.reportDetailsHint}</span><textarea ${y(t.control("textarea", { attributes: {
		id: `${a}-report-details`,
		name: "details",
		rows: 3,
		maxlength: 2e3
	} }))}></textarea></label><div class="comments__report-actions"><button ${y(t.control("secondaryButton", { attributes: {
		type: "button",
		"data-comments-action": "cancel-report"
	} }))}>${n.cancel}</button><button ${y(t.control("primaryButton", {
		identify: "comments__submit",
		attributes: {
			type: "submit",
			"aria-busy": t.ui.busy.has("report") ? "true" : null
		}
	}))}>${n.sendReport}</button></div></form></dialog>`;
}
// packages/comments-browser/src/parts/tray.ts
var Be = {
	addFiles: "Add files",
	addFile: "Add a file",
	removeFile: "Remove {name}",
	retryUpload: "Try {name} again",
	uploading: "Uploading…",
	uploaded: "{name} uploaded.",
	uploadFailed: "{name} didn’t upload.",
	fileRemoved: "{name} removed.",
	uploadLimits: "Up to {count} files, {size} each.",
	uploadLimit: "Up to {size}.",
	fileTypeNotAllowed: "{name} can’t be added here. Choose {types}.",
	fileTooLarge: "{name} is larger than {size}.",
	tooManyFiles: "You can add up to {count} files here."
};
function Z(e, t) {
	return e.labels[t] ?? Be[t] ?? t;
}
function Ve(e) {
	return e >= 1048576 ? `${Number((e / 1048576).toFixed(1))} MB` : `${Math.max(1, Math.round(e / 1024))} KB`;
}
function He(t, n, r) {
	let a = `fields.${n.handle}`, o = t.uploads[n.handle] ?? [], s = n.maxFiles ?? null, c = s !== null && o.filter((e) => e.state !== "failed").length >= s, l = n.multiple && s !== 1, u = `${r.inputId}-limits`, d = n.maxSize ? Ve(n.maxSize) : null, f = d ? l && s ? T(Z(t, "uploadLimits"), {
		count: s,
		size: d
	}) : T(Z(t, "uploadLimit"), { size: d }) : "", p = [r.describedBy, f ? u : null].filter(Boolean).join(" ") || null;
	return e`<div class="comments__field comments__field-custom comments__field--files" role="group" aria-labelledby=${r.labelId} aria-describedby=${p ?? i} data-comments-field=${n.handle}><span class="comments__field-label" id=${r.labelId}>${n.label}${r.star}</span>${r.instructions}${o.length ? e`<ul class="comments__uploads" role="list">${o.map((e) => Ue(t, n, e))}</ul>` : i}<input class="comments__visually-hidden" id=${r.inputId} type="file" tabindex="-1" aria-hidden="true" ?multiple=${l} accept=${n.accept?.join(",") || i} data-comments-upload-input=${n.handle}><div class="comments__upload-row"><button ${y(t.control("secondaryButton", {
		identify: "comments__upload-add",
		attributes: {
			type: "button",
			"data-comments-upload-action": "add",
			"data-comments-upload-field": n.handle,
			"aria-describedby": p,
			"aria-invalid": t.errors[a] ? "true" : null,
			hidden: c
		}
	}))}>${j("attach")}${Z(t, l ? "addFiles" : "addFile")}</button>${f ? e`<span class="comments__upload-limit" id=${u}>${f}</span>` : i}</div>${J(t, a)}</div>`;
}
function Ue(t, n, r) {
	let a = r.kind === "image" && r.preview, o = r.state === "uploading" ? Z(t, "uploading") : r.state === "failed" ? r.error ?? Z(t, "uploadFailed") : r.size ? Ve(r.size) : "", s = {
		"data-comments-upload-field": n.handle,
		"data-comments-upload": r.key
	};
	return e`<li class=${`comments__upload comments__upload--${a ? "image" : "file"} comments__upload--${r.state}`} aria-busy=${r.state === "uploading" ? "true" : i}>${a ? e`<img class="comments__upload-thumb" src=${r.preview} alt="">` : e`<span class="comments__upload-icon">${j("file")}</span>`}<span class="comments__upload-text"><span class="comments__upload-name">${r.filename}</span><span class="comments__upload-meta">${o}</span></span>${r.state === "failed" ? e`<button type="button" class="comments__upload-retry" data-comments-upload-action="retry" ${y(s)} aria-label=${T(Z(t, "retryUpload"), { name: r.filename })}>${j("retry")}</button>` : i}<button type="button" class="comments__upload-remove" data-comments-upload-action="remove" ${y(s)} aria-label=${T(Z(t, "removeFile"), { name: r.filename })}>${j("close")}</button></li>`;
}
// packages/comments-browser/src/parts/gif.ts
function We(e) {
	return e.control("secondaryButton", {
		identify: "comments__gif-button verbb-editor__button",
		attributes: {
			type: "button",
			"aria-label": e.labels.gifAdd,
			"aria-expanded": e.gifOpen ? "true" : "false",
			"aria-controls": `${e.idPrefix}-gif-picker`,
			"data-comments-gif-action": "toggle",
			"data-comments-slot": "actions"
		}
	});
}
function Ge(t) {
	return e`<span aria-hidden="true">${t.labels.gif}</span>`;
}
function Ke(t) {
	let n = t.gif;
	return e`${n ? e`<figure class="comments__gif-preview"><img class="comments__gif-preview-image" src=${n.url} alt=${t.labels.gif} width=${n.width ?? i} height=${n.height ?? i}><button ${y(t.control("quietButton", {
		identify: "comments__gif-remove",
		attributes: {
			type: "button",
			"data-comments-gif-action": "remove"
		}
	}))}>${t.labels.gifRemove}</button></figure>` : i}${t.gifOpen ? t.gifPanel ?? e`<div class="comments__gif-picker" id=${`${t.idPrefix}-gif-picker`} aria-busy=${t.gifFailed ? "false" : "true"}><p class="comments__gif-status" role="status">${t.gifFailed ? t.labels.gifUnavailable : i}</p><p class="comments__gif-attribution">${t.labels.gifPoweredBy}</p></div>` : i}`;
}
// packages/comments-browser/src/theme-config.ts
var qe = [
	"primaryButton",
	"secondaryButton",
	"quietButton",
	"input",
	"textarea",
	"select",
	"checkbox",
	"radio",
	"link",
	"avatar"
], Je = {
	primaryButton: ["comments__button", "comments__button--primary"],
	secondaryButton: ["comments__button", "comments__button--secondary"],
	quietButton: ["comments__button", "comments__button--quiet"],
	input: ["comments__input"],
	textarea: ["comments__textarea"],
	select: ["comments__select"],
	checkbox: ["comments__checkbox"],
	radio: ["comments__radio"],
	link: ["comments__link"],
	avatar: ["comments__avatar"]
}, Ye = /^(class|title|aria-label|data-(?!comments-)[a-z0-9]+(-[a-z0-9]+)*)$/, Q = (e) => (typeof e == "string" ? e.split(/\s+/) : [...e ?? []]).filter(Boolean);
function Xe(e) {
	return qe.includes(e);
}
function Ze(e, t = Qe) {
	let n = {};
	for (let r of e) if (r && typeof r == "object") for (let [e, i] of Object.entries(r)) {
		if (!Xe(e)) {
			t(`Comments: themeConfig has no control called "${e}". It covers ${qe.join(", ")}.`);
			continue;
		}
		if (!i || typeof i != "object" || Array.isArray(i)) {
			t(`Comments: themeConfig's ${e} must be an object, such as { attributes: { class: 'btn' } }.`);
			continue;
		}
		let r = i, a = n[e] ?? {}, o = { ...a.attributes }, s = r.attributes ?? {};
		if (typeof s != "object" || Array.isArray(s)) t(`Comments: themeConfig's ${e}.attributes must be an object.`);
		else {
			for (let [n, r] of Object.entries(s)) Ye.test(n) ? !((e) => typeof e == "string" || typeof e == "number" || typeof e == "boolean" || e === null)(r) && !(Array.isArray(r) && r.every((e) => typeof e == "string")) ? t(`Comments: themeConfig's ${e} "${n}" must be text, a number, true or false, or a list of classes.`) : o[n] = r : t(`Comments: themeConfig can't set "${n}" on ${e}. It sets class, title, aria-label and data-* attributes.`);
			n[e] = {
				resetClass: r.resetClass ?? a.resetClass,
				attributes: o
			};
		}
	}
	return n;
}
var $ = /* @__PURE__ */ new Set();
function Qe(e) {
	!$.has(e) && typeof console < "u" && ($.add(e), console.warn(e));
}
function $e(e, t, n = {}) {
	let r = e[t] ?? {}, i = [...Q(n.identify), ...r.resetClass ? [] : [...Je[t], ...Q(n.style)]], a = {};
	for (let [e, t] of Object.entries(r.attributes ?? {})) e === "class" ? i.push(...Q(Array.isArray(t) ? t.map(String) : typeof t == "string" ? t : void 0)) : t === !0 ? a[e] = !0 : t !== !1 && t != null && (a[e] = Array.isArray(t) ? t.join(" ") : String(t));
	for (let [e, t] of Object.entries(n.attributes ?? {})) t === !0 ? a[e] = !0 : t === !1 || t == null ? delete a[e] : a[e] = String(t);
	let o = [...new Set(i)];
	return {
		...o.length ? { class: o.join(" ") } : {},
		...a,
		"data-comments-control": t
	};
}
// packages/comments-browser/src/string-view.ts
function et(t) {
	let { state: n } = t, r = w(n.labels, t.labels), a = Ze([t.themeConfig]), o = t.instanceId ?? `comments-${n.conversation?.ownerId ?? 0}-${n.conversation?.siteId ?? 1}`, s = {
		...te(),
		...t.ui
	}, c = (e, t) => $e(a, e, t), l = (t, n, a, o, s) => {
		if (!t) return o();
		let l = {
			labels: r,
			actions: {},
			...a,
			controlAttributes: c,
			html: e,
			defaultRender: o
		};
		if (typeof t == "string") return /^[a-z][a-z0-9._-]*-[a-z0-9._-]*$/.test(t) ? {
			_$litType$: 1,
			strings: [`<${t}></${t}>`],
			values: []
		} : i;
		if (typeof t == "object") {
			let e = {
				_$litType$: 1,
				strings: ["<verbb-comments-host></verbb-comments-host>"],
				values: []
			};
			return s ? s.around(e) : e;
		}
		try {
			return t(l);
		} catch (e) {
			return console.error(`Comments: the ${n} override failed, so the default was drawn.`, e), o();
		}
	}, u = {
		mode: "string",
		instanceId: o,
		phase: t.phase ?? (n.status === "ready" ? "ready" : "waiting"),
		count: t.count ?? n.conversation?.commentCount ?? 0,
		state: n,
		ui: s,
		labels: r,
		control: c,
		part: (e, n, r, i) => l(t.parts?.[e], `"${e}" part`, n, r, i),
		field: (e, n, r, i) => l(t.fields?.[n]?.[e], `"${n}" field's ${e}`, r, i),
		fieldInputs: new Set(Object.keys(t.fields ?? {}).filter((e) => t.fields?.[e]?.input)),
		reportDialog: ze,
		form: (t) => {
			let [n, r] = t.split(":"), i = tt(u, n, r ?? null);
			return e`<form class=${Ee(n)} data-comments-form=${n} ?data-comments-collapsible=${i.collapsible} novalidate>${Ae(i)}</form>`;
		},
		actions: () => ({}),
		formFields: (e) => (e === "reply" ? n.viewerEditor?.fields.reply : n.viewerEditor?.fields.comment) ?? []
	};
	return u;
}
function tt(t, n, r) {
	let { state: i, labels: a } = t, o = i.viewer, s = i.viewerEditor?.guest, c = (r ? i.comments[r]?.author?.name : null) ?? a.guest, l = !(!o || o.isGuest), u = {
		mode: n,
		idPrefix: `${t.instanceId}-${n}-${r ?? "new"}`,
		labels: a,
		control: t.control,
		part: (e, n, r) => t.part(e, n, r),
		field: (e, n, r, i) => t.field(e, n, r, i),
		overridden: (e) => !!t.fieldInputs?.has(e),
		viewer: o,
		guest: {
			show: !!(o?.isGuest && s?.show !== !1 && n !== "edit"),
			required: s?.required ?? !0,
			name: s?.name ?? null,
			email: s?.email ?? null,
			offerReplyEmails: s?.offerReplyEmails ?? !1
		},
		fields: t.formFields(n),
		values: {},
		setValue: () => void 0,
		uploads: {},
		fileTray: He,
		avatars: i.conversation?.showAvatars !== !1,
		collapsible: n === "create" && l,
		collapsed: n === "create" && l,
		replyTo: n === "reply" ? c : null,
		placeholder: n === "edit" ? a.editPlaceholder : n === "reply" ? T(a.replyTo, { name: c.split(/\s+/)[0] ?? c }) : a.editorPlaceholder,
		submitLabel: n === "edit" ? a.save : n === "reply" ? a.reply : a.post,
		limit: i.editor?.maxLength ?? 0,
		length: 0,
		draftState: null,
		notice: null,
		posting: !1,
		blocker: a.writeSomethingFirst,
		errors: {},
		editorMounted: !1,
		shortcut: "⌘↵",
		gifs: !!i.viewerEditor?.gifs,
		gif: null,
		gifOpen: !1,
		slots: {
			postingAs: "",
			guestFields: "",
			fieldsAbove: "",
			formFields: "",
			cancel: "",
			editor: "",
			gifButton: "",
			gifArea: ""
		}
	};
	return u.slots = {
		postingAs: e`<p class="comments__posting-as" data-comments-slot="header">${Ne(u)}</p>`,
		guestFields: e`<fieldset class="comments__guest-fields" data-comments-slot="header">${Pe(u)}</fieldset>`,
		fieldsAbove: e`<div class="comments__editor-fields comments__editor-fields--above" data-comments-slot="above">${Fe(u, "above")}</div>`,
		formFields: e`<div class="comments__editor-fields" data-comments-slot="footer">${Fe(u, "below")}</div>`,
		cancel: e`<button ${nt(u)}>${a.cancel}</button>`,
		editor: "",
		gifButton: e`<button ${y(We(u))}>${Ge(u)}</button>`,
		gifArea: e`<div class="comments__gif-area" data-comments-slot="footer">${Ke(u)}</div>`
	}, u;
}
function nt(e) {
	return y(e.control("secondaryButton", {
		identify: "comments__cancel verbb-editor__button",
		attributes: {
			type: "button",
			"data-comments-action": "cancel-editor",
			"data-comments-slot": "actions"
		}
	}));
}
// src/web/assets/cp/src/comment-fields.ts
var rt = "Has anyone styled the thread with Tailwind? The web starter does it with the stable class names.";
function it(e, t) {
	let n = e.options.map((e) => e.label);
	switch (e.type) {
		case "number": return {
			value: 4,
			text: "4"
		};
		case "textarea": return {
			value: "A longer answer, a sentence or two about how it went.",
			text: "A longer answer, a sentence or two about how it went."
		};
		case "email": return {
			value: "alex@example.com",
			text: "alex@example.com"
		};
		case "url": return {
			value: "https://example.com/",
			text: "example.com"
		};
		case "date": return {
			value: "2026-11-11",
			text: new Date(2026, 10, 11).toLocaleDateString(void 0, { dateStyle: "medium" })
		};
		case "select": return e.multiple ? {
			value: [],
			text: n.slice(0, 2).join(", ")
		} : {
			value: "",
			text: n[0] ?? "An option"
		};
		case "radio": return {
			value: "",
			text: n[0] ?? "An option"
		};
		case "checkboxes": return {
			value: [],
			text: n.slice(0, 2).join(", ") || "Two options"
		};
		case "toggle": return {
			value: !0,
			text: "Yes"
		};
		case "file": return {
			value: [{
				url: t,
				filename: "photo.jpg",
				kind: "image",
				width: 64,
				height: 48
			}],
			text: "photo.jpg"
		};
		default: return {
			value: "Wellington",
			text: "Wellington"
		};
	}
}
function at(e, t, n) {
	let r = {
		isGuest: !1,
		hasSession: !0,
		name: "Alex Morgan",
		initials: "AM",
		avatarUrl: null,
		avatarTone: 5,
		badges: [],
		canComment: !0,
		canVote: !0,
		canReport: !0,
		isModerator: !1,
		blocked: !1,
		loginUrl: null,
		follow: {
			available: !1,
			following: !1,
			needsEmail: !1
		}
	};
	return {
		status: "ready",
		error: null,
		sort: "newest",
		threadVersion: null,
		conversation: null,
		editor: null,
		labels: n,
		locale: null,
		comments: t ? { [t.uid]: t } : {},
		roots: t ? [t.uid] : [],
		next: null,
		loadingMore: !1,
		replies: {},
		viewer: r,
		viewerEditor: {
			draftKey: "preview",
			guest: {
				show: !1,
				required: !1,
				name: null,
				email: null,
				offerReplyEmails: !1
			},
			fields: {
				comment: e,
				reply: e
			},
			protection: null,
			richEditor: null
		},
		permissions: t ? { [t.uid]: {
			canReply: !0,
			canEdit: !1,
			canDelete: !1,
			canVote: !0,
			canDownvote: !0,
			canReport: !0,
			vote: null,
			reported: !1,
			isAuthor: !1,
			moderation: null,
			custom: {}
		} } : {},
		moderation: null,
		busy: {},
		unavailable: []
	};
}
function ot(e) {
	let t = e.attachShadow({ mode: "open" }), n = new CSSStyleSheet();
	return n.replaceSync(`${l}\n:host { display: block; }\n.preview { pointer-events: none; }`), t.adoptedStyleSheets = [n], t;
}
function st(n) {
	let r = JSON.parse(n.querySelector("[data-comments-field-rows]")?.textContent ?? "[]"), i = JSON.parse(n.querySelector("[data-comments-field-labels]")?.textContent ?? "{}"), a = n.dataset.photoUrl ?? "", o = n.querySelector("[data-comments-form-preview]"), s = n.querySelector("[data-comments-card-preview]");
	if (!o || !s) return;
	let c = ot(o), l = ot(s), u = n.closest("form")?.querySelector("input[name=\"settings[fieldLayout]\"]"), d = () => {
		let e = [], t = {}, n = /* @__PURE__ */ new Set(), r = !1;
		try {
			let i = JSON.parse(u?.value ?? "{}");
			for (let a of (i.tabs ?? []).flatMap((e) => e.elements ?? [])) a.type === "verbb\\comments\\fieldlayoutelements\\CommentsField" ? r = !0 : a.uid && (e.push(a.uid), t[a.uid] = a.width ?? 100, r || n.add(a.uid));
		} catch {}
		return r || n.clear(), {
			order: e,
			width: t,
			above: n
		};
	}, f = (e) => n.querySelector(`[data-comments-field-ask="${e}"]`)?.classList.contains("on") ?? !1, p = (e) => n.querySelector(`[data-comments-field-show="${e}"]`)?.value ?? "none", m = () => {
		let o = d(), s = (e) => o.order.includes(e) ? o.order.indexOf(e) : 2 ** 53 - 1, u = r.filter((e) => e.description && f(e.uid) && (o.order.length === 0 || o.order.includes(e.uid))).sort((e, t) => s(e.uid) - s(t.uid)).map((e) => ({
			...e.description,
			...o.order.length ? {
				width: [
					25,
					50,
					75
				].includes(o.width[e.uid] ?? 100) ? o.width[e.uid] : 100,
				formPosition: o.above.has(e.uid) ? "above" : "below"
			} : {}
		})), m = new Map(u.map((e) => [e, r.find((t) => t.description?.handle === e.handle).uid])), h = tt(et({
			state: at(u, null, i),
			instanceId: "preview"
		}), "create", null);
		h.collapsed = !1, t(e`<section class="comments preview" data-comments-root data-comments-theme="light"><form class=${Ee("create")} novalidate>${Ae(h)}</form></section>`, c);
		let g = [];
		for (let e of u) {
			let t = p(m.get(e));
			(t === "inline" || t === "details") && g.push({
				handle: e.handle,
				label: e.label,
				type: e.type,
				placement: t,
				...it(e, a)
			});
		}
		let _ = {
			uid: "preview",
			parentUid: null,
			depth: 0,
			state: "approved",
			content: {
				format: "plain",
				html: null,
				text: rt,
				gifUrl: null
			},
			author: {
				name: "Alex Morgan",
				initials: "AM",
				avatarUrl: null,
				avatarTone: 5,
				isGuest: !1,
				badges: []
			},
			createdAt: (/* @__PURE__ */ new Date(Date.now() - 2592e5)).toISOString(),
			editedAt: null,
			display: {
				timeAgo: "3 days ago",
				fullDate: ""
			},
			permalink: "#",
			fields: g,
			interaction: {
				upvotes: 2,
				downvotes: 0
			},
			custom: {},
			replies: {
				count: 0,
				items: [],
				next: null
			}
		}, v = et({
			state: at(u, _, i),
			instanceId: "preview"
		});
		t(e`<section class="comments preview" data-comments-root data-comments-theme="light"><ol class="comments__list">${I(v, _)}</ol></section>`, l);
		let y = [];
		for (let e of r) {
			let t = n.querySelector(`[data-comments-shown-row="${e.uid}"]`), r = f(e.uid);
			t && (t.hidden = !r), r && e.description && p(e.uid) === "none" && y.push(e.label), t?.querySelector("[data-comments-email-warning]")?.toggleAttribute("hidden", p(e.uid) === "none");
		}
		let b = n.querySelector("[data-comments-card-hidden]");
		b && (b.textContent = y.length ? Craft.t("comments", "Not shown: {fields}.", { fields: y.join(", ") }) : ""), n.querySelector("[data-comments-shown-empty]")?.toggleAttribute("hidden", r.some((e) => e.description && f(e.uid)));
	};
	window.jQuery?.(n).on("change", m), n.addEventListener("change", m);
	let h = n.closest("form")?.querySelector(".layoutdesigner"), g = 0;
	h && new MutationObserver(() => {
		cancelAnimationFrame(g), g = requestAnimationFrame(m);
	}).observe(h, {
		subtree: !0,
		childList: !0,
		attributes: !0
	}), m();
}
document.querySelectorAll("[data-comments-field-settings]").forEach(st);

//# sourceMappingURL=comment-fields.js.map