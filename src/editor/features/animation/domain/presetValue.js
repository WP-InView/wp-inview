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
	const cur = g?.animation?.presets?.[presetKey] || {};
	return { ...def, ...cur };
};

export const resolvePresetField = ({ cfg, presetKey, field }) => {
	if (cfg && cfg[field] !== undefined && cfg[field] !== null) {
		return cfg[field];
	}

	const fromGlobals = getPresetGlobals(presetKey)[field];
	const fromDefaults = getPresetDefaults(presetKey)[field];

	return typeof fromGlobals !== "undefined" ? fromGlobals : fromDefaults;
};

export const seedPresetMissingFromGlobals = (presetKey, cfg) => {
	const g = getPresetGlobals(presetKey);
	const out = {};

	const fill = (key) => {
		if (cfg && cfg[key] !== undefined && cfg[key] !== null) return;
		if (g[key] === undefined || g[key] === null) return;
		out[key] = g[key];
	};

	fill("once");
	fill("opacityFrom");
	fill("duration");
	fill("delay");
	fill("easing");
	fill("threshold");
	fill("rootMargin");

	if (presetKey === "move") {
		fill("direction");
		fill("distance");
	}

	if (presetKey === "zoom") {
		fill("zoomMode");
		fill("scaleFrom");
		fill("rubberMode");
		fill("rubberAmp");
		fill("rubber"); // legacy bool kept for runtime compatibility
	}

	if (presetKey === "blur") {
		fill("blurFrom");
	}

	if (presetKey === "mask") {
		fill("maskVariant");
		fill("maskDirection");
		fill("maskFeather");
		fill("maskInset");
	}

	return out;
};
