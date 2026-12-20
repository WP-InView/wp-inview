//
// All DOM operations that touch the overlay element:
// creation, class management, CSS custom-property injection.

import { OVERLAY_ID, PRE_CLASS, VARIANT_CLASSES, DIRECTION_CLASSES, STATE_CLASSES } from "./constants.js";
import { sanitizeEasing, sanitizeColor, sanitizeOpacity, sanitizeDuration, sanitizeBlurAmount } from "./validators.js";

export function ensureOverlay() {
	let el = document.getElementById(OVERLAY_ID);
	if (!el) {
		el = document.createElement("div");
		el.id = OVERLAY_ID;
		el.setAttribute("aria-hidden", "true");
		document.body.appendChild(el);
	}
	return el;
}

export function unlockBody() {
	document.documentElement.classList.remove(PRE_CLASS);
	document.documentElement.style.overflow = "";
}

export function setVariantClass(overlay, key) {
	overlay.classList.remove(...VARIANT_CLASSES);
	if (key) overlay.classList.add(`wp-inview-pt-${key}`);
}

export function setDirection(overlay, dir) {
	overlay.classList.remove(...DIRECTION_CLASSES);
	if (dir) overlay.classList.add(`wp-inview-pt-from-${dir}`);
}

export function setState(overlay, state) {
	overlay.classList.remove(...STATE_CLASSES);
	if (state === "out") overlay.classList.add("wp-inview-pt-active", "wp-inview-pt-out");
	if (state === "in") overlay.classList.add("wp-inview-pt-active", "wp-inview-pt-in");
}

export function clearAll(overlay) {
	overlay.classList.remove(...VARIANT_CLASSES, ...DIRECTION_CLASSES, ...STATE_CLASSES);
	overlay.style.opacity = "";
}

/**
 * Write animation parameters as CSS custom properties on the overlay element.
 * All values are re-sanitized here regardless of their origin, so this
 * function is safe to call with both trusted (PHP config) and untrusted
 * (sessionStorage) data.
 */
export function applyCssVars(overlay, cfg, duration) {
	overlay.style.setProperty("--wp-inview-pt-duration", `${sanitizeDuration(duration)}ms`);
	overlay.style.setProperty("--wp-inview-pt-easing", sanitizeEasing(cfg.easing));
	overlay.style.setProperty("--wp-inview-pt-color", sanitizeColor(cfg.overlayColor));
	overlay.style.setProperty("--wp-inview-pt-opacity", String(sanitizeOpacity(cfg.overlayOpacity)));
	overlay.style.setProperty("--wp-inview-pt-blur", `${sanitizeBlurAmount(cfg.blurAmount)}px`);
}
