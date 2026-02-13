// src/runtime/core/css-vars.js
import { num } from "./dom.js";

const setVar = (el, name, value, unit = "") => {
	if (value === undefined || value === null) return;
	el.style.setProperty(name, unit ? `${value}${unit}` : String(value));
};

export const applyCssVars = (el, cfg) => {
	if (!el || !cfg) return;

	setVar(el, "--wp-inview-opacity-from", num(cfg.opacityFrom));
	setVar(el, "--wp-inview-duration", num(cfg.duration), "ms");
	setVar(el, "--wp-inview-delay", num(cfg.delay), "ms");

	if (cfg.easing) {
		setVar(el, "--wp-inview-easing", cfg.easing);
	}

	setVar(el, "--wp-inview-x", num(cfg.x), "px");
	setVar(el, "--wp-inview-y", num(cfg.y), "px");
	setVar(el, "--wp-inview-scale-from", num(cfg.scale));
	setVar(el, "--wp-inview-blur-from", num(cfg.blur), "px");
};
