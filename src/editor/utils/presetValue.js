export const getWpInViewGlobals = () => window.WP_INVIEW_GLOBALS || {};

// Convenience accessors for schema-driven UI.
export const getUI = () => getWpInViewGlobals()?.ui || {};

export const getPresetDefaults = (presetKey) => {
	const g = getWpInViewGlobals();
	return g?.defaults?.animation?.presets?.[presetKey] || {};
};

export const getPresetGlobals = (presetKey) => {
	const g = getWpInViewGlobals();
	const def = g?.defaults?.animation?.presets?.[presetKey] || {};
	const cur = g?.settings?.animation?.presets?.[presetKey] || {};
	return { ...def, ...cur };
};

/**
 * Resolve a preset field for the editor UI.
 *
 * Priority:
 * 1) explicit local override (cfg[field])
 * 2) current global preset value (defaults merged with saved)
 * 3) schema default value (last fallback)
 *
 * Why:
 * When user turns off "Use global" but doesn't touch any control,
 * we still want UI to show the *effective* values (global).
 * Actual snapshotting into local overrides is handled in inspector.js.
 */
export const resolvePresetField = ({ cfg, presetKey, field }) => {
	if (cfg && cfg[field] !== undefined && cfg[field] !== null) {
		return cfg[field];
	}

	const fromGlobals = getPresetGlobals(presetKey)[field];
	const fromDefaults = getPresetDefaults(presetKey)[field];

	return typeof fromGlobals !== "undefined" ? fromGlobals : fromDefaults;
};

/**
 * Build a patch that fills missing local fields from the current global preset.
 *
 * This is used when switching from "Use global" off, or when a block has
 * custom mode but still doesn't have a full local snapshot (edge cases).
 *
 * We only fill keys that are missing (undefined/null), so existing overrides stay.
 */
export const seedPresetMissingFromGlobals = (presetKey, cfg) => {
	const g = getPresetGlobals(presetKey);
	const out = {};

	const fill = (key) => {
		if (cfg && cfg[key] !== undefined && cfg[key] !== null) return;
		if (g[key] === undefined || g[key] === null) return;
		out[key] = g[key];
	};

	// Common fields (move + fade)
	fill("once");
	fill("opacityFrom");
	fill("duration");
	fill("delay");
	fill("easing");
	fill("threshold");
	fill("rootMargin");

	// Move-only fields
	if (presetKey === "move") {
		fill("direction");
		fill("distance");
	}

	// Zoom-only fields
	if (presetKey === "zoom") {
		fill("zoomMode");
		fill("scaleFrom");
		fill("rubber");
	}

	return out;
};
