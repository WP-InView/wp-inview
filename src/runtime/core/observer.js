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

	const groups = new Map();

	for (const item of items) {
		const key = `${item.cfg.threshold}|${item.cfg.rootMargin}`;
		if (!groups.has(key)) groups.set(key, { cfg: item.cfg, items: [] });
		groups.get(key).items.push(item);
	}

	for (const { cfg, items: groupItems } of groups.values()) {
		const observer = new IntersectionObserver(
			(entries) => {
				for (const entry of entries) {
					const el = entry.target;

					// Find config for this element (fallback to group cfg)
					const item = groupItems.find((x) => x.el === el);
					const c = item ? item.cfg : cfg;

					if (entry.isIntersecting) enterView(el, c, observer);
					else leaveView(el, c);
				}
			},
			{ threshold: cfg.threshold, rootMargin: validateRootMargin(cfg.rootMargin, "0px 0px -10% 0px") },
		);

		for (const { el } of groupItems) observer.observe(el);
	}
};
