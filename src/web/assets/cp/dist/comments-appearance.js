import { a as e, i as t, l as n, n as r, o as i, r as a, s, t as o } from "./chunks/has-slot-DJv86HKx.js";
import { i as c, t as l } from "./chunks/lit-html.js";
// node_modules/@verbb/plugin-kit-web/dist/chunks/pk-browser-frame-C7JgQZ1k.js
var u = n`
    @layer pk-component {
        :host {
            display: block;
            font-family: var(--pk-font-family);
            font-size: var(--pk-font-size-sm);
            font-weight: 400;
            line-height: var(--pk-line-height);
            --pk-browser-frame-height: 32rem;
            --pk-browser-frame-tablet-width: 768px;
            --pk-browser-frame-phone-width: 390px;
            --pk-browser-frame-bar-background: var(--pk-color-gray-100);
            --pk-browser-frame-background: var(--pk-color-white, #fff);
            --pk-browser-frame-radius: var(--pk-radius-lg);
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .base {
            border-radius: var(--pk-browser-frame-radius);
            overflow: hidden;
            box-shadow: 0 0 0 1px rgba(31, 41, 51, 0.08), 0 2px 8px -2px rgba(31, 41, 51, 0.12);
            background: var(--pk-browser-frame-background);
        }

        .bar {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-height: 2.25rem;
            padding: 0.375rem 0.75rem;
            background: var(--pk-browser-frame-bar-background);
            border-bottom: 1px solid var(--pk-color-gray-150);
            color: var(--pk-color-gray-500);
        }

        .dots {
            display: inline-flex;
            flex: none;
            gap: 0.375rem;
        }

        .dots i {
            width: 0.625rem;
            height: 0.625rem;
            border-radius: 50%;
            background: var(--pk-color-gray-300);
        }

        :host([dots='color']) .dots i:nth-child(1) {
            background: #ff5f57;
        }

        :host([dots='color']) .dots i:nth-child(2) {
            background: #febc2e;
        }

        :host([dots='color']) .dots i:nth-child(3) {
            background: #28c840;
        }

        .address {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            flex: 1;
            min-width: 0;
            color: inherit;
            text-decoration: none;
        }

        .address-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        a.address:hover .address-text {
            text-decoration: underline;
            text-underline-offset: 3px;
            color: var(--pk-color-gray-700);
        }

        a.address:focus-visible {
            outline: none;
            box-shadow: var(--pk-shadow-focus);
            border-radius: var(--pk-radius-sm);
        }

        svg {
            width: 0.875rem;
            height: 0.875rem;
            flex: none;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Device buttons and actions share one look: icon buttons on a grey pill. */
        .group {
            display: inline-flex;
            flex: none;
            align-items: center;
            gap: 1px;
            padding: 1px;
            border-radius: var(--pk-radius-md);
            background: var(--pk-color-gray-150);
        }

        .tool {
            display: inline-grid;
            place-items: center;
            width: 1.75rem;
            height: 1.5rem;
            padding: 0;
            border: 0;
            border-radius: var(--pk-radius-sm);
            background: transparent;
            color: var(--pk-color-gray-500);
            cursor: pointer;
        }

        .tool svg {
            width: 1rem;
            height: 1rem;
        }

        .tool:hover {
            color: var(--pk-color-gray-800);
            background: color-mix(in srgb, var(--pk-color-white, #fff) 60%, transparent);
        }

        .tool[aria-pressed='true'] {
            background: var(--pk-color-white, #fff);
            color: var(--pk-color-gray-800);
            box-shadow: 0 1px 2px rgba(31, 41, 51, 0.12);
        }

        .tool:focus-visible {
            outline: none;
            box-shadow: var(--pk-shadow-focus);
        }

        /* Slotted buttons take the same height and radius as the built-in ones. */
        ::slotted(pk-button) {
            --pk-btn-height: 1.5rem;
            --pk-btn-padding-inline: 0.5rem;
            --pk-btn-radius: var(--pk-radius-sm);
            --pk-btn-icon-size: 1rem;
        }

        .progress {
            position: absolute;
            left: 0;
            bottom: -1px;
            height: 2px;
            width: 0;
            background: var(--pk-color-blue-500);
            opacity: 0;
        }

        .progress[data-active] {
            opacity: 1;
            animation: pk-browser-frame-progress 1.6s ease-out infinite;
        }

        @keyframes pk-browser-frame-progress {
            0% { width: 0; left: 0; }
            60% { width: 70%; left: 10%; }
            100% { width: 0; left: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            .progress[data-active] {
                animation: none;
                width: 100%;
                opacity: 0.6;
            }
        }

        .viewport {
            display: flex;
            justify-content: center;
        }

        :host([device='tablet']) .viewport,
        :host([device='phone']) .viewport {
            background: var(--pk-color-gray-100);
            padding: 1rem;
        }

        .content {
            width: 100%;
            min-width: 0;
            background: var(--pk-browser-frame-background);
            transition: max-width 0.2s ease;
        }

        :host([device='tablet']) .content {
            max-width: var(--pk-browser-frame-tablet-width);
            box-shadow: 0 0 0 1px var(--pk-color-gray-200);
        }

        :host([device='phone']) .content {
            max-width: var(--pk-browser-frame-phone-width);
            box-shadow: 0 0 0 1px var(--pk-color-gray-200);
        }

        iframe {
            display: block;
            width: 100%;
            height: var(--pk-browser-frame-height);
            border: 0;
        }
    }
`, d = {
	desktop: c`<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4.5" width="18" height="12" rx="1.5"></rect><path d="M9 20h6M12 16.5V20"></path></svg>`,
	tablet: c`<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"></rect><path d="M11 17.5h2"></path></svg>`,
	phone: c`<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7.5" y="3" width="9" height="18" rx="2"></rect><path d="M11 17.5h2"></path></svg>`
}, f = c`<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 8a7.5 7.5 0 10.8 6M19 4v4h-4"></path></svg>`, p = c`<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5h5v5M19 5l-8 8M17 14v5H5V7h5"></path></svg>`, m = class extends e {
	constructor(...e) {
		super(...e), this.hasSlotController = new o(this, "actions"), this.url = "", this.href = "", this.dots = "neutral", this.src = "", this.frameTitle = "", this.devices = !1, this.device = "desktop", this.refreshable = !1, this.loading = !1, this.desktopLabel = "Desktop", this.tabletLabel = "Tablet", this.phoneLabel = "Phone", this.refreshLabel = "Refresh", this.openLabel = "Open in a new tab", this.frameLoading = !1;
	}
	static {
		this.styles = u;
	}
	willUpdate(e) {
		e.has("src") && this.src && (this.frameLoading = !0);
	}
	reload() {
		this.iframe && this.src && (this.frameLoading = !0, this.iframe.src = this.src);
	}
	handleFrameLoad() {
		this.frameLoading = !1, this.dispatchEvent(new Event("load"));
	}
	handleRefresh() {
		this.reload(), this.dispatchEvent(new Event("pk-refresh", {
			bubbles: !0,
			composed: !0
		}));
	}
	renderActions() {
		let e = this.hasSlotController.test("actions");
		return !this.refreshable && !e ? l : c`
            <div part="actions" class="group actions">
                ${this.refreshable ? c`<button
                        type="button"
                        class="tool"
                        aria-label=${this.refreshLabel}
                        title=${this.refreshLabel}
                        @click=${this.handleRefresh}
                    >${f}</button>` : l}
                ${e ? c`<slot name="actions"></slot>` : l}
            </div>
        `;
	}
	setDevice(e) {
		e !== this.device && (this.device = e, this.dispatchEvent(new Event("pk-change", {
			bubbles: !0,
			composed: !0
		})));
	}
	renderAddress() {
		if (!this.url && !this.href) return c`<span part="address" class="address"></span>`;
		let e = this.url || this.href;
		return this.href ? c`
                <a part="address" class="address" href=${this.href} target="_blank" rel="noopener" title=${this.openLabel}>
                    <span class="address-text">${e}</span>${p}
                    <span class="sr-only">(${this.openLabel})</span>
                </a>
            ` : c`<span part="address" class="address"><span class="address-text">${e}</span></span>`;
	}
	renderDevices() {
		if (!this.devices) return l;
		let e = {
			desktop: this.desktopLabel,
			tablet: this.tabletLabel,
			phone: this.phoneLabel
		};
		return c`
            <div part="devices" class="group devices" role="group">
                ${[
			"desktop",
			"tablet",
			"phone"
		].map((t) => c`
                    <button
                        type="button"
                        class="tool"
                        aria-pressed=${this.device === t ? "true" : "false"}
                        aria-label=${e[t]}
                        title=${e[t]}
                        @click=${() => this.setDevice(t)}
                    >${d[t]}</button>
                `)}
            </div>
        `;
	}
	render() {
		let e = this.loading || this.frameLoading;
		return c`
            <div part="base" class="base">
                <div part="bar" class="bar">
                    ${this.dots === "none" ? l : c`<span part="dots" class="dots" aria-hidden="true"><i></i><i></i><i></i></span>`}
                    ${this.renderAddress()}
                    ${this.renderDevices()}
                    ${this.renderActions()}
                    <span part="progress" class="progress" ?data-active=${e} aria-hidden="true"></span>
                </div>
                <div part="viewport" class="viewport" aria-busy=${e ? "true" : "false"}>
                    <div part="content" class="content">
                        ${this.src ? c`<iframe
                                part="frame"
                                src=${this.src}
                                title=${this.frameTitle || this.url || this.src}
                                sandbox=${this.sandbox ?? l}
                                @load=${this.handleFrameLoad}
                            ></iframe>` : c`<slot></slot>`}
                    </div>
                </div>
            </div>
        `;
	}
};
i([t()], m.prototype, "url", void 0), i([t()], m.prototype, "href", void 0), i([t({ reflect: !0 })], m.prototype, "dots", void 0), i([t()], m.prototype, "src", void 0), i([t({ attribute: "frame-title" })], m.prototype, "frameTitle", void 0), i([t()], m.prototype, "sandbox", void 0), i([t({
	type: Boolean,
	reflect: !0
})], m.prototype, "devices", void 0), i([t({ reflect: !0 })], m.prototype, "device", void 0), i([t({
	type: Boolean,
	reflect: !0
})], m.prototype, "refreshable", void 0), i([t({
	type: Boolean,
	reflect: !0
})], m.prototype, "loading", void 0), i([t({ attribute: "desktop-label" })], m.prototype, "desktopLabel", void 0), i([t({ attribute: "tablet-label" })], m.prototype, "tabletLabel", void 0), i([t({ attribute: "phone-label" })], m.prototype, "phoneLabel", void 0), i([t({ attribute: "refresh-label" })], m.prototype, "refreshLabel", void 0), i([t({ attribute: "open-label" })], m.prototype, "openLabel", void 0), i([a()], m.prototype, "frameLoading", void 0), i([r("iframe")], m.prototype, "iframe", void 0), m = i([s("pk-browser-frame")], m);
// src/web/assets/cp/src/comments-appearance.ts
var h = {
	square: "0",
	soft: "0.25rem",
	round: "0.5rem"
}, g = ["#ffffff", "#f5f6f7"], _ = [
	"#17191c",
	"#1f2226",
	"#2a2e33"
], v = "#1f2328";
function y(e) {
	let t = [
		1,
		3,
		5
	].map((t) => {
		let n = parseInt(e.slice(t, t + 2), 16) / 255;
		return n <= .03928 ? n / 12.92 : ((n + .055) / 1.055) ** 2.4;
	});
	return .2126 * t[0] + .7152 * t[1] + .0722 * t[2];
}
function b(e, t) {
	let n = y(e), r = y(t);
	return (Math.max(n, r) + .05) / (Math.min(n, r) + .05);
}
function x(e, t, n) {
	return "#" + [
		1,
		3,
		5
	].map((r) => Math.round(parseInt(e.slice(r, r + 2), 16) * n + parseInt(t.slice(r, r + 2), 16) * (1 - n)).toString(16).padStart(2, "0")).join("");
}
function S(e, t) {
	let n = t ? "#ffffff" : "#000000", r = t ? _ : g;
	for (let t = 0; t <= 20; t++) {
		let i = x(n, e, t / 20);
		if (r.every((e) => b(i, e) >= 4.5)) return i;
	}
	return n;
}
function C(e) {
	let t = {}, n = function(e) {
		let t = e.trim().replace(/^#/, "").toLowerCase();
		return /^[0-9a-f]{6}$/.test(t) ? `#${t}` : "";
	}(e.accentColor);
	return n && (t["--comments-appearance-accent"] = n, t["--comments-appearance-on-accent"] = b("#ffffff", n) >= b(v, n) ? "#ffffff" : v, t["--comments-appearance-link"] = S(n, !1), t["--comments-appearance-link-dark"] = S(n, !0), t["--comments-appearance-focus"] = t["--comments-appearance-link"], t["--comments-appearance-focus-dark"] = t["--comments-appearance-link-dark"]), e.corners !== "round" && h[e.corners] !== void 0 && (t["--comments-appearance-radius"] = h[e.corners]), e.font === "system" && (t["--comments-appearance-font"] = "system-ui, -apple-system, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif"), t;
}
(function() {
	let e = document.querySelector("[data-comments-appearance]"), t = e?.querySelector("[data-comments-appearance-frame]"), n = document.querySelector("[data-comments-appearance-doc]");
	if (!e || !t || !n) return;
	let { thread: r, viewer: i } = function(e) {
		let [t, n, r] = e.comments, i = (e, t, n, r = {}) => ({
			uid: e,
			parentUid: null,
			depth: 0,
			state: "approved",
			content: {
				format: "plain",
				html: null,
				text: t.text,
				gifUrl: null,
				gifWidth: null,
				gifHeight: null
			},
			author: {
				name: t.name,
				initials: t.name.split(/\s+/).map((e) => e.charAt(0)).join("").slice(0, 2).toUpperCase(),
				avatarUrl: null,
				avatarTone: n,
				isGuest: !1,
				badges: [],
				score: null
			},
			createdAt: "2026-11-30T09:00:00+00:00",
			editedAt: null,
			display: {
				timeAgo: t.timeAgo,
				fullDate: t.timeAgo
			},
			permalink: null,
			fields: [],
			interaction: {
				upvotes: 0,
				downvotes: 0
			},
			folded: null,
			custom: {},
			replies: {
				count: 0,
				items: [],
				next: null
			},
			...r
		}), a = i("preview-reply", n, 6, {
			parentUid: "preview-first",
			depth: 1
		});
		a.author.badges = e.ownerBadge ? [{
			type: "owner",
			label: e.ownerBadge
		}] : [];
		let s = [i("preview-first", t, 1, {
			interaction: {
				upvotes: 4,
				downvotes: 0
			},
			replies: {
				count: 1,
				items: [a],
				next: null
			}
		}), i("preview-third", r, 4, { interaction: {
			upvotes: 1,
			downvotes: 0
		} })];
		s[1].author.isGuest = !0;
		let o = {
			canReply: !0,
			canEdit: !1,
			canDelete: !1,
			canVote: !0,
			canDownvote: !1,
			canReport: !0,
			vote: null,
			reported: !1,
			isAuthor: !1,
			moderation: null,
			custom: {}
		};
		return {
			thread: {
				apiVersion: e.apiVersion,
				status: "ok",
				threadVersion: "preview",
				conversation: {
					uid: "preview",
					ownerId: 1,
					siteId: 1,
					status: "open",
					closedNotice: null,
					commentCount: 3,
					rootCount: 2,
					sort: "newest",
					sorts: [
						"newest",
						"oldest",
						"top"
					],
					interactionMode: "like",
					maxLength: null,
					guestPolicy: {
						allowed: !1,
						nameAndEmail: "required",
						canVote: !1,
						canReport: !1
					},
					followAvailable: !1,
					reportReasons: []
				},
				editor: {
					authoring: "plain",
					maxLength: null,
					richEditor: null
				},
				comments: s,
				page: {
					next: null,
					limit: 20
				},
				labels: e.labels,
				locale: e.locale
			},
			viewer: {
				apiVersion: e.apiVersion,
				status: "ok",
				threadVersion: "preview",
				viewer: {
					isGuest: !0,
					hasSession: !1,
					name: null,
					initials: "",
					avatarUrl: null,
					avatarTone: 0,
					badges: [],
					canComment: !1,
					canVote: !1,
					canReport: !1,
					isModerator: !1,
					blocked: !1,
					loginUrl: "#",
					follow: {
						available: !1,
						following: !1,
						needsEmail: !0
					}
				},
				editor: {
					draftKey: "comments-preview",
					guest: {
						show: !1,
						required: !0,
						name: null,
						email: null,
						offerReplyEmails: !1
					},
					fields: {
						comment: [],
						reply: []
					},
					protection: null,
					richEditor: null,
					gifs: null
				},
				comments: Object.fromEntries([
					"preview-first",
					"preview-reply",
					"preview-third"
				].map((e) => [e, o])),
				extraComments: [],
				moderation: null,
				csrf: null,
				custom: {}
			}
		};
	}(JSON.parse(e.dataset.preview ?? "{}"));
	window.commentsAppearanceAnswer = (e) => {
		let t = new URL(e, window.location.href).pathname.split("/").pop();
		return t === "thread" ? JSON.stringify(r) : t === "viewer" ? JSON.stringify(i) : null;
	};
	let a = (t) => e.querySelector(`[name="settings[${t}]"]`), s = () => {
		let e = t.contentDocument;
		e?.documentElement && (t.style.height = `${e.documentElement.scrollHeight}px`);
	}, o = () => {
		let n = t.contentDocument;
		if (!n?.body) return;
		let r = {
			theme: a("theme")?.value ?? "light",
			accentColor: a("accentColor")?.value ?? "",
			corners: a("corners")?.value ?? "round",
			font: a("font")?.value ?? "site"
		}, i = r.theme !== "none";
		e.querySelector("[data-comments-appearance-styled]")?.classList.toggle("hidden", !i), e.querySelector("[data-comments-appearance-unstyled]")?.classList.toggle("hidden", i), n.querySelector("[data-comments-preview-css=\"theme\"]").disabled = !i, n.querySelector("[data-comments-preview-css=\"base\"]").disabled = i;
		let o = Object.entries(C(r)).map(([e, t]) => `${e}:${t};`).join("");
		n.querySelector("style[data-appearance]").textContent = i && o ? `:root{${o}}` : "";
		let c = r.theme, l = n.querySelector("[data-comments-root]"), u = t.contentWindow;
		u?.Comments?.setTheme ? u.Comments.setTheme(c) : l && (l.dataset.commentsTheme = c);
		let d = c === "dark" || c === "auto" && u?.matchMedia("(prefers-color-scheme: dark)").matches;
		n.body.dataset.page = d ? "dark" : "light";
		let f = e.querySelector("[data-comments-appearance-copy]");
		f && (f.dataset.css = function(e) {
			let t = {
				"--comments-appearance-accent": "--comments-color-accent",
				"--comments-appearance-on-accent": "--comments-color-on-accent",
				"--comments-appearance-link": "--comments-color-link",
				"--comments-appearance-focus": "--comments-color-focus",
				"--comments-appearance-radius": "--comments-radius",
				"--comments-appearance-font": "--comments-font-family"
			}, n = [], r = [];
			for (let [i, a] of Object.entries(C(e))) t[i] ? n.push(`${t[i]}: ${a};`) : i.endsWith("-dark") && r.push(`${t[i.slice(0, -5)]}: ${a};`);
			if (!n.length) return "";
			let i = `[data-comments-root] {
${n.map((e) => `    ${e}
`).join("")}}`;
			return r.length && e.theme === "dark" ? i += `

[data-comments-root][data-comments-theme='dark'] {
${r.map((e) => `    ${e}
`).join("")}}` : r.length && e.theme === "auto" && (i += `

@media (prefers-color-scheme: dark) {
    [data-comments-root][data-comments-theme='auto'] {
${r.map((e) => `        ${e}
`).join("")}    }
}`), i;
		}(r), f.classList.toggle("hidden", !i || !f.dataset.css)), s();
	};
	t.addEventListener("load", () => {
		o();
		let e = t.contentWindow?.ResizeObserver;
		e && t.contentDocument?.body && new e(s).observe(t.contentDocument.body);
	}), t.srcdoc = JSON.parse(n.textContent ?? "\"\"");
	let c = () => {
		window.setTimeout(o, 0);
	};
	e.addEventListener("input", c), e.addEventListener("change", c), e.addEventListener("click", c), e.addEventListener("keyup", c);
	let l = e.querySelector("[data-comments-appearance-copy]");
	l?.addEventListener("click", () => {
		let e = window.Craft;
		navigator.clipboard?.writeText(l.dataset.css ?? "").then(() => e?.cp?.displaySuccess(l.dataset.copied ?? ""));
	}), e.querySelector("[data-comments-appearance-reset]")?.addEventListener("click", () => {
		let t = JSON.parse(e.dataset.defaults ?? "{}");
		for (let n of [
			"theme",
			"corners",
			"font"
		]) {
			let r = e.querySelector(`#settings-${n} button[data-value="${t[n] ?? ""}"]`);
			r && !r.classList.contains("active") && r.click();
		}
		let n = a("accentColor");
		n && (n.value = (t.accentColor ?? "").replace(/^#/, ""), n.dispatchEvent(new Event("input", { bubbles: !0 })), n.dispatchEvent(new Event("change", { bubbles: !0 }))), c();
	});
})();

//# sourceMappingURL=comments-appearance.js.map