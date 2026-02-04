import { SELECTOR, isBlockedContext, prefersReducedMotion } from "./core/constants.js";
import { getAnimElements } from "./core/dom.js";
import { resolveElementConfig } from "./core/config.js";
import { prepareElement } from "./core/states.js";
import { initObservers } from "./core/observer.js";
import { prepareCascade } from "./core/cascade.js";
import { registerPresets } from "./presets/index.js";

(function boot() {
	if (isBlockedContext()) return;
	if (prefersReducedMotion()) return;

	const globals = window.SF_ANIM_GLOBALS || {};
	registerPresets(globals);

	// Select all targets, including nested ones.
	const elements = getAnimElements(SELECTOR);

	const items = [];

	for (const el of elements) {
		const cfg = resolveElementConfig(el, globals);
		if (!cfg) continue;

		// Base marker (CSS reads vars from this).
		el.classList.add("sf-anim");

		if (cfg.cascade === true) {
			// Children-only cascade: root is NOT animated and must NOT carry preset styles.
			el.classList.add("sf-anim--cascade-root");

			const childItems = prepareCascade(el, cfg);
			for (const item of childItems) {
				prepareElement(item.el, item.cfg);
				items.push(item);
			}
			continue;
		}

		// Normal mode: element animates itself.
		el.classList.add(`sf-anim--preset-${cfg.preset}`);

		prepareElement(el, cfg);
		items.push({ el, cfg });
	}

	initObservers(items);
})();
