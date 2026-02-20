// src/runtime/page-transition/index.js
//
// Public entry point for the page-transition module.
export { PageTransitionEngine } from "./engine.js";

import { PageTransitionEngine } from "./engine.js";

export function initPageTransitions() {
	const config = (window.WP_INVIEW_GLOBALS || {}).pageTransition || {};
	if (!config.enabled) return null;
	const pt = new PageTransitionEngine(config);
	window.wpInViewPageTransition = pt;
	return pt;
}
