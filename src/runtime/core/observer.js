import { activateInView, deactivateOutView } from "./states";

/**
 * Create IntersectionObserver for given config
 */
export const createObserver = (cfg) => {
	return new IntersectionObserver(
		(entries, observer) => {
			entries.forEach((entry) => {
				const el = entry.target;

				if (entry.isIntersecting) {
					activateInView(el);

					if (cfg.once) {
						observer.unobserve(el);
					}
				} else if (!cfg.once) {
					deactivateOutView(el);
				}
			});
		},
		{
			threshold: cfg.threshold,
			rootMargin: cfg.rootMargin,
		},
	);
};
