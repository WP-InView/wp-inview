import { SELECTOR } from "./core/constants";
import { resolveConfig } from "./core/config";
import { prepareElement } from "./core/states";
import { createObserver } from "./core/observer";

/**
 * SF Animation runtime bootstrap
 * Vanilla JS, no dependencies.
 */

const prefersReducedMotion = () => window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

const init = () => {
	if (prefersReducedMotion()) return;

	const globals = window.SF_ANIM_GLOBALS || {};
	const elements = Array.from(document.querySelectorAll(SELECTOR));

	if (!elements.length) return;

	// Group elements by observer options to reuse observers
	const groups = new Map();

	elements.forEach((el) => {
		const cfg = resolveConfig(el, globals);
		if (!cfg) return;

		// add preset modifier (BEM)
		el.classList.add(`sf-anim--preset-${cfg.preset}`);

		prepareElement(el, cfg);

		const key = `${cfg.threshold}|${cfg.rootMargin}`;
		if (!groups.has(key)) {
			groups.set(key, { cfg, els: [] });
		}
		groups.get(key).els.push(el);
	});

	groups.forEach(({ cfg, els }) => {
		const observer = createObserver(cfg);
		els.forEach((el) => observer.observe(el));
	});
};

if (document.readyState === "loading") {
	document.addEventListener("DOMContentLoaded", init, { once: true });
} else {
	init();
}
