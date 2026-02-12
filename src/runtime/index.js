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

	const globals = window.WP_INVIEW_GLOBALS || {};
	registerPresets(globals);

	// Select all targets, including nested ones.
	const elements = getAnimElements(SELECTOR);
	// Contract guard + backward compatibility
	// Runtime expects globals.animation.* but older builds exposed settings.animation.*
	if (!globals.animation && globals.settings?.animation) {
		globals.animation = globals.settings.animation;
	}
	if (!globals.transition && globals.settings?.transition) {
		globals.transition = globals.settings.transition;
	}

	if (!globals.animation?.presets) {
		console.error("[WP InView] Missing globals.animation.presets. Falling back to defaults.", {
			hasGlobals: !!window.WP_INVIEW_GLOBALS,
			hasSettings: !!globals.settings,
			hasAnimation: !!globals.animation,
		});
	}
	const items = [];

	for (const el of elements) {
		const cfg = resolveElementConfig(el, globals);
		if (!cfg) continue;

		// Base marker (CSS reads vars from this).
		el.classList.add("wp-inview");

		if (cfg.cascade === true) {
			// Children-only cascade: root is NOT animated and must NOT carry preset styles.
			el.classList.add("wp-inview--cascade-root");

			const childItems = prepareCascade(el, cfg);
			for (const item of childItems) {
				prepareElement(item.el, item.cfg);
				items.push(item);
			}
			continue;
		}

		// Normal mode: element animates itself.
		el.classList.add(`wp-inview--preset-${cfg.preset}`);

		if (cfg.preset === "zoom") {
			el.classList.add(cfg.zoomMode === "out" ? "wp-inview--zoom-out" : "wp-inview--zoom-in");
			if (cfg.rubber === true) el.classList.add("wp-inview--rubber");
		}

		prepareElement(el, cfg);
		items.push({ el, cfg });
	}

	initObservers(items);
})();
