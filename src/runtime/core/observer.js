// src/runtime/core/observer.js

import { enterView, leaveView } from "./states.js";
import { validateRootMargin } from "../utils/validators.js";

/**
 * Initialize IntersectionObservers for items.
 * Groups items by (threshold + rootMargin) so we don't create one observer per element.
 *
 * items: Array<{ el: HTMLElement, cfg: { threshold: number, rootMargin: string, ... } }>
 */
export const initObservers = (items) => {
	if (!items || !items.length) return;

	// Group by observer options to minimize observer instances.
	const groups = new Map();

	for (const item of items) {
		if (!item || !(item.el instanceof HTMLElement) || !item.cfg) continue;

		const thr = Number(item.cfg.threshold);
		const rm = String(item.cfg.rootMargin || "");
		const key = `${thr}|${rm}`;

		let group = groups.get(key);
		if (!group) {
			// Use group.cfg as a fallback (should match all items in the group)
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

					// O(1) lookup (fallback to group cfg if missing)
					const c = group.byEl.get(el) || cfg;

					if (entry.isIntersecting) enterView(el, c, observer);
					else leaveView(el, c);
				}
			},
			{ threshold, rootMargin },
		);

		for (const { el } of groupItems) observer.observe(el);
	}
};
