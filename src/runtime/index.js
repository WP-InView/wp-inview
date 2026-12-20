import { SELECTOR, CLASS_READY, HTML_CLASS_JS, HTML_CLASS_PRE, isBlockedContext, prefersReducedMotion } from "./core/constants.js";
import { getAnimElements } from "./core/dom.js";
import { resolveElementConfig } from "./core/config.js";
import { prepareElementWrite } from "./core/states.js";
import { initObservers } from "./core/observer.js";
import { prepareCascade } from "./core/cascade.js";
import { revealNow, isInViewport, initRevealTriggers } from "./core/reveal.js";
import { initPageTransitions } from "./page-transition/index.js";

(function boot() {
	const html = document.documentElement;
	// The <head> pre-hide (animateOnLoad) must never outlive an early return.
	const releasePre = () => html.classList.remove(HTML_CLASS_PRE);

	if (isBlockedContext()) {
		releasePre();
		return;
	}
	if (prefersReducedMotion()) {
		releasePre();
		html.setAttribute("data-wp-inview-disabled", "1");
		return;
	}
	initPageTransitions();

	const globals = window.WP_INVIEW_GLOBALS || {};
	const debug = globals?.debug === true;
	const enabled = globals?.animation?.settings?.enabled !== false;

	if (!enabled) {
		releasePre();
		html.setAttribute("data-wp-inview-disabled", "1");
		return;
	}

	// Animate elements visible on load only when the <head> script hid them
	// before the first paint. Without the pre-hide (setting off, or the script
	// gave up because the runtime came late) they are already on screen: they
	// stay in their final state and only the rest animates on scroll.
	const animateOnLoad = globals?.animation?.settings?.animateOnLoad !== false && html.classList.contains(HTML_CLASS_PRE);
	const logWarn = (msg, meta) => {
		if (!debug) return;
		// eslint-disable-next-line no-console
		console.warn(`[WP InView] ${msg}`, meta || {});
	};

	if (!globals.animation?.presets) {
		logWarn("Missing globals.animation.presets. Falling back to defaults.", {
			hasGlobals: !!window.WP_INVIEW_GLOBALS,
			hasSettings: !!globals.settings,
			hasAnimation: !!globals.animation,
		});
	}

	const elements = getAnimElements(SELECTOR);
	const items = [];
	// element -> elements revealed together (a cascade reveals as a whole).
	const groups = new Map();

	// Phase 1 — all writes: CSS vars, class additions, no reads.
	// (Replaces the former per-element prepareElement(), which read offsetHeight each time.)
	for (const el of elements) {
		const cfg = resolveElementConfig(el, globals);
		if (!cfg) continue;

		el.classList.add("wp-inview");

		if (cfg.cascade === true) {
			el.classList.add("wp-inview--cascade-root");

			const childItems = prepareCascade(el, cfg);
			const members = childItems.map((item) => item.el);
			for (const item of childItems) {
				prepareElementWrite(item.el, item.cfg, globals);
				items.push(item);
				groups.set(item.el, members);
			}
			if (members.length) groups.set(el, members);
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
		groups.set(el, [el]);
	}

	// Phase 2 — elements already on screen keep their final state (one batch of
	// reads while html has no JS class yet, so positions are the final ones).
	if (!animateOnLoad && items.length > 0) {
		const visible = items.filter((item) => isInViewport(item.el.getBoundingClientRect()));
		for (const item of visible) revealNow(item.el);
	}

	// Phase 3 — enable the hidden start states, one forced reflow so they apply
	// without a transition, then --ready (transitions) on all.
	html.classList.add(HTML_CLASS_JS);
	releasePre();

	if (items.length > 0) {
		void document.body.offsetHeight;
		for (const item of items) {
			item.el.classList.add(CLASS_READY);
		}
	}

	initRevealTriggers(groups);

	requestAnimationFrame(() => {
		initObservers(items);
	});
})();
