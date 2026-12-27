import { r } from "./lit-html.js";
import { n, r as e, t } from "./directive.js";
import { a, n as i, o, r as s, t as c } from "./directive-helpers.js";
// node_modules/lit-html/directives/repeat.js
var l = (r, n, e) => {
	let t = /* @__PURE__ */ new Map();
	for (let a = n; a <= e; a++) t.set(r[a], a);
	return t;
}, u = t(class extends n {
	constructor(r) {
		if (super(r), r.type !== e.CHILD) throw Error("repeat() can only be used in text expressions");
	}
	dt(r, n, e) {
		let t;
		e === void 0 ? e = n : n !== void 0 && (t = n);
		let a = [], i = [], o = 0;
		for (let n of r) a[o] = t ? t(n, o) : o, i[o] = e(n, o), o++;
		return {
			values: i,
			keys: a
		};
	}
	render(r, n, e) {
		return this.dt(r, n, e).values;
	}
	update(n, [e, t, u]) {
		let d = c(n), { values: f, keys: p } = this.dt(e, t, u);
		if (!Array.isArray(d)) return this.ut = p, f;
		let m = this.ut ??= [], h = [], g, _, v = 0, y = d.length - 1, b = 0, x = f.length - 1;
		for (; v <= y && b <= x;) if (d[v] === null) v++;
		else if (d[y] === null) y--;
		else if (m[v] === p[b]) h[b] = a(d[v], f[b]), v++, b++;
		else if (m[y] === p[x]) h[x] = a(d[y], f[x]), y--, x--;
		else if (m[v] === p[x]) h[x] = a(d[v], f[x]), o(n, h[x + 1], d[v]), v++, x--;
		else if (m[y] === p[b]) h[b] = a(d[y], f[b]), o(n, d[v], d[y]), y--, b++;
		else if (g === void 0 && (g = l(p, b, x), _ = l(m, v, y)), g.has(m[v])) {
			if (g.has(m[y])) {
				let r = _.get(p[b]), e = r === void 0 ? null : d[r];
				if (e === null) {
					let r = o(n, d[v]);
					a(r, f[b]), h[b] = r;
				} else h[b] = a(e, f[b]), o(n, d[v], e), d[r] = null;
				b++;
			} else i(d[y]), y--;
		} else i(d[v]), v++;
		for (; b <= x;) {
			let r = o(n, h[x + 1]);
			a(r, f[b]), h[b++] = r;
		}
		for (; v <= y;) {
			let r = d[v++];
			r !== null && i(r);
		}
		return this.ut = p, s(n, h), r;
	}
});
export { u as t };

//# sourceMappingURL=repeat.js.map