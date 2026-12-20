const clampInt = (n, min, max) => {
	const x = Number(n);
	if (!Number.isFinite(x)) return min;
	return Math.max(min, Math.min(max, Math.floor(x)));
};

// Tags that are never user-intentional content nodes.
const SKIP_TAGS = new Set(["SCRIPT", "STYLE", "NOSCRIPT", "TEMPLATE", "META", "LINK"]);

const isVisibleElement = (node) => node.nodeType === Node.ELEMENT_NODE && !SKIP_TAGS.has(node.tagName);

// Walk down from el, skipping single-child wrappers, until we find a node
// with more than one visible child. Returns that node (or el if none found).
const findNaturalParent = (el) => {
	let node = el;
	while (true) {
		const kids = Array.from(node.childNodes).filter(isVisibleElement);
		if (kids.length !== 1) return node;
		node = kids[0];
	}
};

// Always include .iv-item elements — this class cannot be disabled by the user.
// Custom selector adds additional elements on top.
// Auto-detect only fires when neither source finds anything.
const findCascadeElements = (rootEl, selector) => {
	const cascadeRoot = ".wp-inview--cascade-root";

	// Isolation filter: element must belong to this cascade, not a nested one.
	const isOwned = (el) => el.closest(cascadeRoot) === rootEl;

	// 1. iv-item — always collected, cannot be suppressed
	const ivItems = Array.from(rootEl.querySelectorAll(".iv-item")).filter(isOwned);

	// 2. Custom selector — additive on top of iv-item
	let custom = [];
	if (selector) {
		try {
			custom = Array.from(rootEl.querySelectorAll(selector)).filter(isOwned);
		} catch (_) {
			// Invalid selector — ignore
		}
	}

	// 3. Auto-detect — only when nothing found by the above two sources
	if (ivItems.length === 0 && custom.length === 0) {
		const parent = findNaturalParent(rootEl);
		const autoDetected = Array.from(parent.childNodes).filter(isVisibleElement).filter(isOwned);
		return autoDetected;
	}

	// Deduplicate and merge (iv-item first for consistent stagger order)
	return [...new Set([...ivItems, ...custom])];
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
 * are adopted into the cascade and re-prepared by prepareElementWrite(), which
 * removes --inview/--ready and sets the correct stagger delay.
 *
 * Returns: Array<{ el: HTMLElement, cfg: Object }>
 */
export const prepareCascade = (rootEl, cfg) => {
	const selector = typeof cfg?.cascadeSelector === "string" ? cfg.cascadeSelector.trim() : "";
	const children = findCascadeElements(rootEl, selector);

	const limit = clampInt(cfg?.cascadeLimit, 1, 200);

	const baseDelay = Number(cfg?.delay) || 0;
	const fallbackStep = clampInt(cfg?.cascadeStep, 0, 5000);

	// Block delay overrides the global step when set.
	const step = baseDelay > 0 ? baseDelay : fallbackStep;

	const out = [];

	for (let i = 0; i < children.length && out.length < limit; i++) {
		const el = children[i];
		if (!(el instanceof HTMLElement)) continue;

		el.classList.add("wp-inview", `wp-inview--preset-${cfg.preset}`, "wp-inview--cascade-item");

		if (cfg.preset === "mask") {
			el.classList.add(cfg.maskVariant === "radial" ? "wp-inview--mask-radial" : "wp-inview--mask-wipe", `wp-inview--mask-${cfg.maskDirection || "up"}`);
		}
		if (cfg.preset === "zoom") {
			el.classList.add(cfg.zoomMode === "out" ? "wp-inview--zoom-out" : "wp-inview--zoom-in");
			if (cfg.rubber) el.classList.add("wp-inview--rubber");
		}

		const childCfg = { ...cfg, delay: i * step };

		out.push({ el, cfg: childCfg });
	}

	return out;
};
