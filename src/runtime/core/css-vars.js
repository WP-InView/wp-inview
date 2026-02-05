export const applyCssVars = (el, cfg) => {
	// Guard against undefined/NaN values so we never output "undefinedpx".
	const num = (v) => (Number.isFinite(v) ? v : undefined);

	const duration = num(cfg.duration);
	if (duration !== undefined) el.style.setProperty("--wp-inview-duration", `${duration}ms`);

	const delay = num(cfg.delay);
	if (delay !== undefined) el.style.setProperty("--wp-inview-delay", `${delay}ms`);

	if (typeof cfg.easing === "string" && cfg.easing.trim()) el.style.setProperty("--wp-inview-easing", cfg.easing.trim());

	const opacityFrom = num(cfg.opacityFrom);
	if (opacityFrom !== undefined) el.style.setProperty("--wp-inview-opacity-from", `${opacityFrom}`);

	const distance = num(cfg.distance);
	if (distance !== undefined) el.style.setProperty("--wp-inview-distance", `${distance}px`);

	const x = num(cfg.x);
	if (x !== undefined) el.style.setProperty("--wp-inview-x", `${x}px`);

	const y = num(cfg.y);
	if (y !== undefined) el.style.setProperty("--wp-inview-y", `${y}px`);
};
