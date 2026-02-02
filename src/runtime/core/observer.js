import { enterView, leaveView } from "./states";

/**
 * Creates observers grouped by (threshold, rootMargin)
 * items: Array<{ el, cfg }>
 */
export const initObservers = (items) => {
	if (!items.length) return;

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
					const item = groupItems.find((x) => x.el === el);
					const c = item ? item.cfg : cfg;

					if (entry.isIntersecting) {
						enterView(el, c, observer);
					} else {
						leaveView(el, c);
					}
				}
			},
			{ threshold: cfg.threshold, rootMargin: cfg.rootMargin },
		);

		for (const { el } of groupItems) observer.observe(el);
	}
};
