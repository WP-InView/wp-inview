// src/runtime/index.js
import { SELECTOR, isBlockedContext, prefersReducedMotion } from "./core/constants.js";
import { getAnimElements } from "./core/dom.js";
import { resolveElementConfig } from "./core/config.js";
import { prepareElement } from "./core/states.js";
import { initObservers } from "./core/observer.js";
import { prepareCascade } from "./core/cascade.js";
import { registerPresets } from "./presets/index.js";
import { initPageTransitions } from "./page-transition.js"; // <<< ADDED THIS LINE

(function boot() {
	if (isBlockedContext()) return;
	if (prefersReducedMotion()) return;

	const globals = window.WP_INVIEW_GLOBALS || {};

	// Contract guard + backward compatibility:
	// Runtime expects globals.animation.* but older builds exposed settings.animation.*
	if (!globals.animation && globals.settings?.animation) {
		globals.animation = globals.settings.animation;
	}
	if (!globals.transition && globals.settings?.transition) {
		globals.transition = globals.settings.transition;
	}

	const debug = globals?.debug === true;

	const logWarn = (msg, meta) => {
		if (!debug) return;
		// eslint-disable-next-line no-console
		console.warn(`[WP InView] ${msg}`, meta || {});
	};

	// Preset registry needs normalized globals
	registerPresets(globals);

	if (!globals.animation?.presets) {
		logWarn("Missing globals.animation.presets. Falling back to defaults.", {
			hasGlobals: !!window.WP_INVIEW_GLOBALS,
			hasSettings: !!globals.settings,
			hasAnimation: !!globals.animation,
		});
	}

	// Select all targets (including nested)
	const elements = getAnimElements(SELECTOR);
	const items = [];

	for (const el of elements) {
		const cfg = resolveElementConfig(el, globals);
		if (!cfg) continue;

		// Base marker (CSS reads vars from this)
		el.classList.add("wp-inview");

		if (cfg.cascade === true) {
			// Children-only cascade: root is NOT animated and must NOT carry preset styles
			el.classList.add("wp-inview--cascade-root");

			const childItems = prepareCascade(el, cfg);
			for (const item of childItems) {
				prepareElement(item.el, item.cfg);
				items.push(item);
			}
			continue;
		}

		// Normal mode: element animates itself
		el.classList.add(`wp-inview--preset-${cfg.preset}`);

		if (cfg.preset === "zoom") {
			el.classList.add(cfg.zoomMode === "out" ? "wp-inview--zoom-out" : "wp-inview--zoom-in");
			if (cfg.rubber === true) el.classList.add("wp-inview--rubber");
		}
		if (cfg.preset === "mask") {
			// Do not fallback here, only add if value exists
			if (cfg.maskVariant) el.classList.add(`wp-inview--mask-${cfg.maskVariant}`);
			if (cfg.maskDirection) el.classList.add(`wp-inview--mask-${cfg.maskDirection}`);
			// Optional helpers if you want variant specific flags later
			// el.classList.add(cfg.maskVariant === "radial" ? "wp-inview--mask-radial" : "wp-inview--mask-wipe");
		}

		prepareElement(el, cfg);
		items.push({ el, cfg });
	}

	requestAnimationFrame(() => {
		initObservers(items);
	});

	// <<< ADDED: Initialize page transitions (tylko ta linia!)
	initPageTransitions();
})();
