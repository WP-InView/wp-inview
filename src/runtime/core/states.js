import { CLASS_READY, CLASS_INVIEW } from "./constants";
import { applyCssVars } from "./css-vars";

/**
 * Prepare element for animation
 */
export const prepareElement = (el, cfg) => {
	applyCssVars(el, cfg);

	el.classList.remove(CLASS_INVIEW);
	el.classList.remove(CLASS_READY);

	// force reflow to ensure transitions apply
	void el.offsetHeight;

	el.classList.add(CLASS_READY);
};

/**
 * Activate animation when element enters viewport
 */
export const activateInView = (el) => {
	requestAnimationFrame(() => {
		el.classList.add(CLASS_INVIEW);
	});
};

/**
 * Reset animation when leaving viewport (if not once)
 */
export const deactivateOutView = (el) => {
	el.classList.remove(CLASS_INVIEW);
};
