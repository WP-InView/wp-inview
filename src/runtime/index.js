import { SELECTOR, isBlockedContext, prefersReducedMotion } from "./core/constants.js";
import { getAnimElements } from "./core/dom.js";
import { resolveElementConfig } from "./core/config.js";
import { prepareElement } from "./core/states.js";
import { initObservers } from "./core/observer.js";
import { registerPresets } from "./presets/index.js";

(function boot() {
	if (isBlockedContext()) return;
	if (prefersReducedMotion()) return;

	const globals = window.SF_ANIM_GLOBALS || {};
	registerPresets(globals);

	const elements = getAnimElements(SELECTOR);

	const items = [];
	for (const el of elements) {
		// Block nested animation targets (only top-level sf-anim targets)
		const ancestor = el.parentElement?.closest?.(SELECTOR);
		if (ancestor && ancestor !== el) continue;

		const cfg = resolveElementConfig(el, globals);
		if (!cfg) continue;

		if (!el.classList.contains("sf-anim")) el.classList.add("sf-anim");
		el.classList.add(`sf-anim--preset-${cfg.preset}`);

		prepareElement(el, cfg);
		items.push({ el, cfg });
	}

	initObservers(items);
})();
