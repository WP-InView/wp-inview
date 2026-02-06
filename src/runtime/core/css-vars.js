import { num } from "./dom.js";

export const applyCssVars = (el, cfg) => {
	const opacityFrom = num(cfg.opacityFrom);
	if (opacityFrom !== undefined) el.style.setProperty("--wp-inview-opacity-from", `${opacityFrom}`);

	const duration = num(cfg.duration);
	if (duration !== undefined) el.style.setProperty("--wp-inview-duration", `${duration}ms`);

	const delay = num(cfg.delay);
	if (delay !== undefined) el.style.setProperty("--wp-inview-delay", `${delay}ms`);

	if (cfg.easing) el.style.setProperty("--wp-inview-easing", cfg.easing);

	const x = num(cfg.x);
	if (x !== undefined) el.style.setProperty("--wp-inview-x", `${x}px`);

	const y = num(cfg.y);
	if (y !== undefined) el.style.setProperty("--wp-inview-y", `${y}px`);

	const scaleFrom = num(cfg.scale);
	if (scaleFrom !== undefined) el.style.setProperty("--wp-inview-scale-from", `${scaleFrom}`);
};
