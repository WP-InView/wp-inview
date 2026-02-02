import { CLASS_READY, CLASS_INVIEW } from "./constants";
import { applyCssVars } from "./css-vars";

export const prepareElement = (el, cfg) => {
	// Apply vars first
	applyCssVars(el, cfg);

	// Reset states
	el.classList.remove(CLASS_INVIEW);
	el.classList.remove(CLASS_READY);

	// Force browser to paint initial state (prevents skipped delay/transition)
	void el.offsetHeight;

	// Enable transitions only when ready
	el.classList.add(CLASS_READY);
};

export const enterView = (el, cfg, observer) => {
	requestAnimationFrame(() => {
		el.classList.add(CLASS_INVIEW);
		if (cfg.once && observer) observer.unobserve(el);
	});
};

export const leaveView = (el, cfg) => {
	if (cfg.once) return;
	el.classList.remove(CLASS_INVIEW);
};
