export function applyCascade(el, cfg) {
	if (!cfg.cascade) return;

	if (!cfg.cascadeEnabledGlobal && cfg.cascadeStep === 0) {
		// User turned it on locally but global cascade is disabled.
		// We still allow local cascade if cfg.cascade is set.
	}

	const selector = cfg.cascadeSelector || "> *";
	const limit = Math.max(1, Math.min(100, Number(cfg.cascadeLimit || 12)));
	const step = Math.max(0, Number(cfg.cascadeStep || 0));

	const children = Array.from(el.querySelectorAll(selector)).slice(0, limit);
	if (!children.length) return;

	const baseDelay = Number(cfg.delay || 0);

	children.forEach((child, idx) => {
		const current = child.style.getPropertyValue("--sf-anim-delay")?.trim();
		// Do not overwrite explicit per-child delay if it exists.
		if (current) return;

		const d = baseDelay + idx * step;
		child.style.setProperty("--sf-anim-delay", `${d}ms`);
	});
}
