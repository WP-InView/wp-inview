import { applyCssVars } from "./css-vars.js";

const clampInt = (n, min, max) => {
	const x = Number(n);
	if (!Number.isFinite(x)) return min;
	return Math.max(min, Math.min(max, Math.floor(x)));
};

/**
 * Children-only cascade.
 *
 * Root element acts only as a configuration carrier and observer target.
 * The animation happens on selected children.
 */
export const prepareCascade = (rootEl, cfg) => {
	const selector = typeof cfg.cascadeSelector === "string" && cfg.cascadeSelector.trim() ? cfg.cascadeSelector.trim() : "> *";
	let children = [];

	try {
		children = Array.from(rootEl.querySelectorAll(selector));
	} catch (_) {
		children = Array.from(rootEl.children || []);
	}

	const limit = clampInt(cfg.cascadeLimit, 1, 200);

	const baseDelay = Number(cfg.delay) || 0;
	const mode = String(cfg.cascadeMode || "useDelay");
	const fallbackStep = clampInt(cfg.cascadeStep, 0, 5000);
	const step = mode === "fixed" ? fallbackStep : baseDelay > 0 ? baseDelay : fallbackStep;

	const out = [];
	for (let i = 0; i < children.length && i < limit; i++) {
		const el = children[i];
		if (!(el instanceof HTMLElement)) continue;

		// Do not cascade into nested sf-anim targets.
		if (el.closest(".sf-anim") && el.closest(".sf-anim") !== rootEl) continue;
		if (el.classList.contains("sf-anim")) continue;

		el.classList.add("sf-anim", `sf-anim--preset-${cfg.preset}`, "sf-anim--cascade-item");

		// Each child inherits the same config but gets an incremented delay.
		const childCfg = { ...cfg, delay: baseDelay + i * step };
		applyCssVars(el, childCfg);
		out.push({ el, cfg: childCfg });
	}

	return out;
};
