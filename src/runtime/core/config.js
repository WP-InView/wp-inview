/**
 * Resolve animation configuration for a single element
 */

const num = (v) => {
	const n = Number(v);
	return Number.isFinite(n) ? n : undefined;
};

const clamp = (n, min, max) => Math.min(max, Math.max(min, n));

const attr = (el, name) => el.getAttribute(`data-sf-anim-${name}`);

export const resolveConfig = (el, globals) => {
	const preset = attr(el, "preset") || "move";
	const base = globals?.presets?.[preset];

	if (!base || base.enabled === false) return null;

	const cfg = {
		preset,
		direction: base.direction,
		distance: base.distance,
		opacityFrom: base.opacityFrom,
		duration: base.duration,
		delay: base.delay,
		easing: base.easing,
		once: base.once,
		threshold: base.threshold,
		rootMargin: base.rootMargin,
	};

	// overrides from data-*
	const direction = attr(el, "direction");
	if (direction) cfg.direction = direction;

	const distance = num(attr(el, "distance"));
	if (distance !== undefined) cfg.distance = clamp(distance, 0, 200);

	const duration = num(attr(el, "duration"));
	if (duration !== undefined) cfg.duration = clamp(duration, 100, 5000);

	const delay = num(attr(el, "delay"));
	if (delay !== undefined) cfg.delay = clamp(delay, 0, 5000);

	const once = attr(el, "once");
	if (once !== null) cfg.once = once === "1";

	// derive x / y from direction
	let x = 0;
	let y = 0;

	if (cfg.direction === "up") y = cfg.distance;
	if (cfg.direction === "down") y = -cfg.distance;
	if (cfg.direction === "left") x = cfg.distance;
	if (cfg.direction === "right") x = -cfg.distance;

	cfg.x = x;
	cfg.y = y;

	return cfg;
};
