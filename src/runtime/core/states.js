import { CLASS_READY, CLASS_INVIEW } from "./constants.js";
import { applyCssVars } from "./css-vars.js";

const isOnce = (cfg) => cfg?.once === true;

const forceReflow = (el) => {
	// Intentionally force a reflow to restart CSS transitions when we toggle classes.
	// Keep it isolated so it's easy to audit.
	void el.offsetHeight;
};

/**
 * @param {Element} el
 * @param {object}  cfg
 * @param {object}  [globals]  window.WP_INVIEW_GLOBALS — forwarded to applyCssVars
 *                             for Schema-driven rubber amplitude resolution.
 */
export const prepareElementWrite = (el, cfg, globals) => {
	if (!el) return;

	applyCssVars(el, cfg, globals);
	el.classList.remove(CLASS_INVIEW, CLASS_READY);
};

/**
 *
 * @param {Element} el
 * @param {object}  cfg
 * @param {object}  [globals]  window.WP_INVIEW_GLOBALS — forwarded to applyCssVars.
 */
export const prepareElement = (el, cfg, globals) => {
	if (!el) return;

	applyCssVars(el, cfg, globals);
	el.classList.remove(CLASS_INVIEW, CLASS_READY);
	forceReflow(el);
	el.classList.add(CLASS_READY);
};

export const enterView = (el, cfg, observer) => {
	if (!el) return;

	if (isOnce(cfg) && observer) observer.unobserve(el);

	requestAnimationFrame(() => {
		el.classList.add(CLASS_INVIEW);
	});
};

export const leaveView = (el, cfg) => {
	if (!el) return;

	// If once, never remove inview, so it stays in the final state.
	if (isOnce(cfg)) return;

	el.classList.remove(CLASS_INVIEW);
};
