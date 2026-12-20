import { SELECTOR, isBlockedContext, prefersReducedMotion } from "./core/constants.js";
import { getAnimElements } from "./core/dom.js";
import { resolveElementConfig } from "./core/config.js";
import { prepareElementWrite } from "./core/states.js";
import { initObservers } from "./core/observer.js";
import { prepareCascade } from "./core/cascade.js";
import { registerPresets } from "./presets/index.js";
import { initPageTransitions } from "./page-transition/index.js";

(function boot() {
	if (isBlockedContext()) return;
	if (prefersReducedMotion()) {
		document.documentElement.setAttribute("data-wp-inview-disabled", "1");
		return;
	}
	initPageTransitions();

	const globals = window.WP_INVIEW_GLOBALS || {};
	const debug = globals?.debug === true;
	const enabled = globals?.animation?.settings?.enabled !== false;

	if (!enabled) {
		document.documentElement.setAttribute("data-wp-inview-disabled", "1");
		return;
	}
	const logWarn = (msg, meta) => {
		if (!debug) return;
		// eslint-disable-next-line no-console
		console.warn(`[WP InView] ${msg}`, meta || {});
	};

	registerPresets(globals);

	if (!globals.animation?.presets) {
		logWarn("Missing globals.animation.presets. Falling back to defaults.", {
			hasGlobals: !!window.WP_INVIEW_GLOBALS,
			hasSettings: !!globals.settings,
			hasAnimation: !!globals.animation,
		});
	}

	const elements = getAnimElements(SELECTOR);
	const items = [];

	// Phase 1 — all writes: CSS vars, class additions, no reads.
	// Replaces per-element prepareElement() which had offsetHeight inside.
	for (const el of elements) {
		const cfg = resolveElementConfig(el, globals);
		if (!cfg) continue;

		el.classList.add("wp-inview");

		if (cfg.cascade === true) {
			el.classList.add("wp-inview--cascade-root");

			const childItems = prepareCascade(el, cfg);
			for (const item of childItems) {
				prepareElementWrite(item.el, item.cfg, globals);
				items.push(item);
			}
			continue;
		}

		el.classList.add(`wp-inview--preset-${cfg.preset}`);

		if (cfg.preset === "zoom") {
			el.classList.add(cfg.zoomMode === "out" ? "wp-inview--zoom-out" : "wp-inview--zoom-in");
			if (cfg.rubber === true) el.classList.add("wp-inview--rubber");
		}
		if (cfg.preset === "mask") {
			if (cfg.maskVariant) el.classList.add(`wp-inview--mask-${cfg.maskVariant}`);
			if (cfg.maskDirection) el.classList.add(`wp-inview--mask-${cfg.maskDirection}`);
		}

		prepareElementWrite(el, cfg, globals);
		items.push({ el, cfg });
	}

	// Phase 2 — one single forced reflow for the whole batch, then --ready on all.
	// This replaces N individual offsetHeight calls (layout thrashing).
	if (items.length > 0) {
		void document.body.offsetHeight;
		for (const item of items) {
			item.el.classList.add("wp-inview--ready");
		}
	}

	requestAnimationFrame(() => {
		initObservers(items);
	});
})();
