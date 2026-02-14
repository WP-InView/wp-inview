// src/runtime/core/css-vars.js
import { num } from "./dom.js";

const cache = new WeakMap();

const setVar = (el, name, value, unit = "") => {
	if (value === undefined || value === null) return;

	const v = unit ? `${value}${unit}` : String(value);

	let vars = cache.get(el);
	if (!vars) {
		vars = new Map();
		cache.set(el, vars);
	}

	if (vars.get(name) === v) return;
	vars.set(name, v);

	el.style.setProperty(name, v);
};

export const applyCssVars = (el, cfg) => {
	if (!el || !cfg) return;

	setVar(el, "--wp-inview-opacity-from", num(cfg.opacityFrom));
	setVar(el, "--wp-inview-duration", num(cfg.duration), "ms");
	setVar(el, "--wp-inview-delay", num(cfg.delay), "ms");

	if (cfg.easing) setVar(el, "--wp-inview-easing", cfg.easing);

	setVar(el, "--wp-inview-x", num(cfg.x), "px");
	setVar(el, "--wp-inview-y", num(cfg.y), "px");
	setVar(el, "--wp-inview-scale-from", num(cfg.scale));

	// blur preset and future numeric effects
	setVar(el, "--wp-inview-blur-from", num(cfg.blurFrom), "px");

	// mask reveal future
	setVar(el, "--wp-inview-mask-feather", num(cfg.maskFeather), "px");
	setVar(el, "--wp-inview-mask-inset", num(cfg.maskInset), "%");
};
