import { attr, num, bool, clamp } from "./dom.js";

export const resolveElementConfig = (el, globals) => {
	const preset = (attr(el, "preset") || "move").trim();
	const base = globals?.animation?.presets?.[preset];

	if (!base || base.enabled === false) return null;

	// Normalize base.once to a real boolean.
	const baseOnce = bool(base.once);
	const onceFallback = baseOnce !== undefined ? baseOnce : true;

	const cfg = {
		preset,
		direction: base.direction ?? "up",
		distance: base.distance ?? 24,
		opacityFrom: base.opacityFrom ?? 0,
		duration: base.duration ?? 650,
		delay: base.delay ?? 0,
		easing: base.easing ?? "cubic-bezier(0.22, 1, 0.36, 1)",
		once: onceFallback,
		threshold: base.threshold ?? 0.15,
		rootMargin: base.rootMargin ?? "0px 0px -10% 0px",
		x: 0,
		y: 0,
	};

	const direction = attr(el, "direction");
	if (direction && ["up", "down", "left", "right"].includes(direction)) cfg.direction = direction;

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

	// Element-level override (only if attribute exists and is parseable)
	const once = bool(attr(el, "once"));
	if (once !== undefined) cfg.once = once;

	const threshold = num(attr(el, "threshold"));
	if (threshold !== undefined) cfg.threshold = clamp(threshold, 0, 1);

	const rootMargin = attr(el, "rootmargin");
	if (rootMargin && rootMargin.trim()) cfg.rootMargin = rootMargin.trim();

	if (cfg.direction === "up") cfg.y = cfg.distance;
	if (cfg.direction === "down") cfg.y = -cfg.distance;
	if (cfg.direction === "left") cfg.x = cfg.distance;
	if (cfg.direction === "right") cfg.x = -cfg.distance;

	return cfg;
};
