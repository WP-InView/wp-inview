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
		return Array.from(rootEl.children || []);
	}
};

const resolveCascadeStep = ({ mode, baseDelay, fallbackStep }) => {
	if (mode === "fixed") return fallbackStep;
	return baseDelay > 0 ? baseDelay : fallbackStep;
};

/**
 * Children-only cascade.
 *
 * Root element acts only as a configuration carrier and observer target.
 * The animation happens on selected children.
 *
 * Handles elements pre-marked by PHP's render_block filter — e.g. Kadence
 * Advanced Buttons, where each child <a> is a separate WP block and arrives
 * with wp-inview / wp-inview--inview already applied by PHP. Those children
 * are adopted into the cascade and re-prepared by prepareElement(), which
 * removes --inview/--ready and sets the correct stagger delay.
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

		// Never descend into a nested cascade-root — it manages its own children.
		const nearestRoot = el.closest(".wp-inview--cascade-root");
		if (nearestRoot && nearestRoot !== rootEl) continue;

		// Add cascade marker classes. If PHP already applied wp-inview classes
		// (e.g. Kadence singlebtn rendered as its own block), classList.add is
		// a no-op for duplicates — safe to call unconditionally.
		// prepareElement() will strip --inview/--ready and re-apply --ready with
		// the cascade's own CSS vars (including the correct stagger delay).
		el.classList.add("wp-inview", `wp-inview--preset-${cfg.preset}`, "wp-inview--cascade-item");

		if (cfg.preset === "mask") {
			el.classList.add(cfg.maskVariant === "radial" ? "wp-inview--mask-radial" : "wp-inview--mask-wipe", `wp-inview--mask-${cfg.maskDirection || "up"}`);
		}
		if (cfg.preset === "zoom") {
			el.classList.add(cfg.zoomMode === "out" ? "wp-inview--zoom-out" : "wp-inview--zoom-in");
			if (cfg.rubber) el.classList.add("wp-inview--rubber");
		}

		const childCfg = { ...cfg, delay: baseDelay + i * step };

		out.push({ el, cfg: childCfg });
	}

	return out;
};
