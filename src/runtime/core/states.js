import { CLASS_READY, CLASS_INVIEW } from "./constants.js";
import { applyCssVars } from "./css-vars.js";

const isOnce = (cfg) => cfg && cfg.once === true;

export const prepareElement = (el, cfg) => {
	applyCssVars(el, cfg);
	el.classList.remove(CLASS_INVIEW);
	el.classList.remove(CLASS_READY);
	void el.offsetHeight;
	el.classList.add(CLASS_READY);
};

export const enterView = (el, cfg, observer) => {
	if (isOnce(cfg) && observer) observer.unobserve(el);
	requestAnimationFrame(() => {
		el.classList.add(CLASS_INVIEW);
	});
};

export const leaveView = (el, cfg) => {
	if (isOnce(cfg)) return;
	el.classList.remove(CLASS_INVIEW);
};
