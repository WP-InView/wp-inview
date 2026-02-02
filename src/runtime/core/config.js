import { attr, num, bool, clamp } from "./dom";

/**
 * Resolve config for an element:
 * globals.animation.presets[preset] -> merged with data overrides
 */
export const resolveElementConfig = (el, globals) => {
	const preset = (attr(el, "preset") || "move").trim();

	const animation = globals?.animation;
	const base = animation?.presets?.[preset];

	if (!base || base.enabled === false) return null;

	const cfg = {
		preset,

		// base
		direction: base.direction ?? "up",
		distance: base.distance ?? 24,
		opacityFrom: base.opacityFrom ?? 0,
		duration: base.duration ?? 650,
		delay: base.delay ?? 0,
		easing: base.easing ?? "cubic-bezier(0.22, 1, 0.36, 1)",
		once: base.once ?? true,
		threshold: base.threshold ?? 0.15,
		rootMargin: base.rootMargin ?? "0px 0px -10% 0px",

		// derived
		x: 0,
		y: 0,
	};

	// overrides from data-*
	const direction = attr(el, "direction");
	if (direction && ["up", "down", "left", "right"].includes(direction)) {
		cfg.direction = direction;
	}

	const distance = num(attr(el, "distance"));
	if (distance !== undefined) cfg.distance = clamp(distance, 0, 200);

	const opacityFrom = num(attr(el, "opacity-from"));
	if (opacityFrom !== undefined) cfg.opacityFrom = clamp(opacityFrom, 0, 1);

	const duration = num(attr(el, "duration"));
	if (duration !== undefined) cfg.duration = clamp(duration, 100, 5000);

	const delay = num(attr(el, "delay"));
	if (delay !== undefined) cfg.delay = clamp(delay, 0, 5000);

	const easing = attr(el, "easing");
	if (easing && easing.trim()) cfg.easing = easing.trim();

	const once = bool(attr(el, "once"));
	if (once !== undefined) cfg.once = once;

	const threshold = num(attr(el, "threshold"));
	if (threshold !== undefined) cfg.threshold = clamp(threshold, 0, 1);

	const rootMargin = attr(el, "rootmargin");
	if (rootMargin && rootMargin.trim()) cfg.rootMargin = rootMargin.trim();

	// derived x/y for move-like presets
	if (cfg.direction === "up") cfg.y = cfg.distance;
	if (cfg.direction === "down") cfg.y = -cfg.distance;
	if (cfg.direction === "left") cfg.x = cfg.distance;
	if (cfg.direction === "right") cfg.x = -cfg.distance;

	return cfg;
};
