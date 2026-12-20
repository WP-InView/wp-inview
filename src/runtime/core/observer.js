
import { enterView, leaveView } from "./states.js";
import { validateRootMargin } from "../utils/validators.js";
import { holdRevealed } from "./reveal.js";

export const initObservers = (items) => {
	if (!items || !items.length) return;

	const groups = new Map();

	for (const item of items) {
		if (!item || !(item.el instanceof HTMLElement) || !item.cfg) continue;

		const thr = Number(item.cfg.threshold);
		const rm = String(item.cfg.rootMargin || "");
		const key = `${thr}|${rm}`;

		let group = groups.get(key);
		if (!group) {
			group = {
				cfg: { threshold: thr, rootMargin: rm },
				items: [],
				byEl: new WeakMap(), // O(1) lookup inside observer callback
			};
			groups.set(key, group);
		}

		group.items.push(item);
		group.byEl.set(item.el, item.cfg);
	}

	for (const group of groups.values()) {
		const cfg = group.cfg;
		const groupItems = group.items;

		if (!groupItems.length) continue;

		const threshold = Number.isFinite(cfg.threshold) ? cfg.threshold : 0.15;
		const rootMargin = validateRootMargin(cfg.rootMargin, "0px 0px -10% 0px");

		const observer = new IntersectionObserver(
			(entries) => {
				for (const entry of entries) {
					const el = entry.target;

					const c = group.byEl.get(el) || cfg;

					if (entry.isIntersecting) enterView(el, c, observer);
					else if (!holdRevealed(el, entry.boundingClientRect)) leaveView(el, c);
				}
			},
			{ threshold, rootMargin },
		);

		for (const { el } of groupItems) observer.observe(el);
	}
};
