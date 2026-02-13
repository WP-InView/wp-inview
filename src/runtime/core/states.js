// src/runtime/core/states.js
import { CLASS_READY, CLASS_INVIEW } from "./constants.js";
import { applyCssVars } from "./css-vars.js";

const isOnce = (cfg) => cfg?.once === true;

const forceReflow = (el) => {
	// Intentionally force a reflow to restart CSS transitions when we toggle classes.
	// Keep it isolated so it's easy to audit.
	void el.offsetHeight;
};

export const prepareElement = (el, cfg) => {
	if (!el) return;

	applyCssVars(el, cfg);

	// Reset state
	el.classList.remove(CLASS_INVIEW);
	el.classList.remove(CLASS_READY);

	// Reflow ensures the browser commits the "not-ready" state before we add READY back.
	forceReflow(el);

	// Mark as ready (CSS can apply initial transform/opacity based on vars)
	el.classList.add(CLASS_READY);
};

export const enterView = (el, cfg, observer) => {
	if (!el) return;

	// Once means: animate first entry only.
	if (isOnce(cfg) && observer) observer.unobserve(el);

	// 2x rAF makes the transition more reliable after rapid class toggles.
	requestAnimationFrame(() => {
		requestAnimationFrame(() => {
			el.classList.add(CLASS_INVIEW);
		});
	});
};

export const leaveView = (el, cfg) => {
	if (!el) return;

	// If once, never remove inview, so it stays in the final state.
	if (isOnce(cfg)) return;

	el.classList.remove(CLASS_INVIEW);
};
