// src/runtime/core/cascade.js
const clampInt = (n, min, max) => {
	const x = Number(n);
	if (!Number.isFinite(x)) return min;
	return Math.max(min, Math.min(max, Math.floor(x)));
};

const safeSelector = (raw) => {
	const s = typeof raw === "string" ? raw.trim() : "";
	return s ? s : "> *";
};

const getChildrenBySelector = (rootEl, selector) => {
	try {
		return Array.from(rootEl.querySelectorAll(selector));
	} catch (_) {
		// Invalid selector fallback.
		return Array.from(rootEl.children || []);
	}
};

const resolveCascadeStep = ({ mode, baseDelay, fallbackStep }) => {
	if (mode === "fixed") return fallbackStep;
	// useDelay: prefer block delay when > 0, otherwise fallbackStep
	return baseDelay > 0 ? baseDelay : fallbackStep;
};

/**
 * Children-only cascade.
 *
 * Root element acts only as a configuration carrier and observer target.
 * The animation happens on selected children.
 *
 * Returns: Array<{ el: HTMLElement, cfg: Object }>
 */
export const prepareCascade = (rootEl, cfg) => {
	const selector = safeSelector(cfg?.cascadeSelector);
	const children = getChildrenBySelector(rootEl, selector);

	const limit = clampInt(cfg?.cascadeLimit, 1, 200);

	const baseDelay = Number(cfg?.delay) || 0;
	const mode = String(cfg?.cascadeMode || "useDelay");
	const fallbackStep = clampInt(cfg?.cascadeStep, 0, 5000);
	const step = resolveCascadeStep({ mode, baseDelay, fallbackStep });

	const out = [];

	for (let i = 0; i < children.length && out.length < limit; i++) {
		const el = children[i];
		if (!(el instanceof HTMLElement)) continue;

		// Do not cascade into nested wp-inview targets.
		const nearestInview = el.closest(".wp-inview");
		if (nearestInview && nearestInview !== rootEl) continue;

		// Avoid double-marking (should be redundant given closest check, but safe).
		if (el.classList.contains("wp-inview")) continue;

		el.classList.add("wp-inview", `wp-inview--preset-${cfg.preset}`, "wp-inview--cascade-item");
		if (cfg.preset === "mask") {
			el.classList.add(cfg.maskVariant === "radial" ? "wp-inview--mask-radial" : "wp-inview--mask-wipe", `wp-inview--mask-${cfg.maskDirection || "up"}`);
		}
		if (cfg.preset === "zoom") {
			el.classList.add(cfg.zoomMode === "out" ? "wp-inview--zoom-out" : "wp-inview--zoom-in");
			if (cfg.rubber) el.classList.add("wp-inview--rubber");
		}
		// Each child inherits the same config but gets an incremented delay.
		const childCfg = { ...cfg, delay: baseDelay + i * step };

		// NOTE: Do NOT call applyCssVars here if prepareElement will be called later.
		out.push({ el, cfg: childCfg });
	}

	return out;
};
