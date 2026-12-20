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

/**
 * Resolves rubber amplitude for the current rubberMode.
 *
 * For 'custom' mode, uses cfg.rubberAmp directly.
 * For named modes (soft / medium / hard), reads the canonical value
 * from globals.ui.animation.fields.rubberAmp.chips — the single source
 * of truth defined in Schema/UI.php — so no values are hardcoded here.
 *
 * Falls back to cfg.rubberAmp (from global preset default) if the chip
 * is not found, which itself falls back to the Schema registry default (0.035).
 *
 * @param {object} cfg
 * @param {object} globals  window.WP_INVIEW_GLOBALS
 * @returns {number}
 */
const resolveRubberAmp = (cfg, globals) => {
	if (cfg.rubberMode === "custom") {
		return Number.isFinite(cfg.rubberAmp) ? cfg.rubberAmp : 0.035;
	}

	// Named modes: read from UI schema chips (Schema/UI.php → rubberAmp.chips).
	// chip.key is the mode ('soft' | 'medium' | 'hard'), chip.value is a string float.
	// chip.label is translated, so it is only a fallback for globals without `key`.
	const chips = globals?.ui?.animation?.fields?.rubberAmp?.chips ?? [];
	const chip = chips.find((c) => (typeof c.key === "string" ? c.key : typeof c.label === "string" ? c.label.toLowerCase() : "") === cfg.rubberMode);

	if (chip !== undefined) {
		const parsed = Number(chip.value);
		if (Number.isFinite(parsed)) return parsed;
	}

	// Last-resort fallback: whatever the global preset says (already defaulted to 0.035 in config.js).
	return Number.isFinite(cfg.rubberAmp) ? cfg.rubberAmp : 0.035;
};

export const applyCssVars = (el, cfg, globals) => {
	if (!el || !cfg) return;

	setVar(el, "--wp-inview-opacity-from", num(cfg.opacityFrom));
	setVar(el, "--wp-inview-duration", num(cfg.duration), "ms");
	setVar(el, "--wp-inview-delay", num(cfg.delay), "ms");

	if (cfg.easing) setVar(el, "--wp-inview-easing", cfg.easing);

	setVar(el, "--wp-inview-x", num(cfg.x), "px");
	setVar(el, "--wp-inview-y", num(cfg.y), "px");
	setVar(el, "--wp-inview-scale-from", num(cfg.scale));

	// blur preset
	setVar(el, "--wp-inview-blur-from", num(cfg.blurFrom), "px");

	// mask reveal
	setVar(el, "--wp-inview-mask-feather", num(cfg.maskFeather), "px");
	setVar(el, "--wp-inview-mask-inset", num(cfg.maskInset), "%");

	// rubber — zoom preset only.
	// Computes --wp-inview-zoom-overshoot from rubberAmp so _zoom.scss
	// keyframe actually reflects the user-chosen amplitude.
	if (cfg.preset === "zoom" && cfg.rubberMode && cfg.rubberMode !== "off") {
		const amp = resolveRubberAmp(cfg, globals);
		const overshoot = cfg.zoomMode === "out" ? 1 - amp : 1 + amp;
		setVar(el, "--wp-inview-zoom-overshoot", overshoot);
	}
};
