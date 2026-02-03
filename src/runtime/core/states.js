import { CLASS_READY, CLASS_INVIEW } from "./constants.js";
import { applyCssVars } from "./css-vars.js";

export const prepareElement = (el, cfg) => {
	applyCssVars(el, cfg);
	el.classList.remove(CLASS_INVIEW);
	el.classList.remove(CLASS_READY);
	void el.offsetHeight;
	el.classList.add(CLASS_READY);
};

export const enterView = (el, cfg, observer) => {
	if (cfg.once && observer) observer.unobserve(el);
	requestAnimationFrame(() => {
		el.classList.add(CLASS_INVIEW);
	});
};

export const leaveView = (el, cfg) => {
	if (cfg.once) return;
	el.classList.remove(CLASS_INVIEW);
};
