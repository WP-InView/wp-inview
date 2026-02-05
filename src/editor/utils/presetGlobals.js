/**
 * Single source of truth for GLOBAL preset values.
 * Pulled from localized WP_INVIEW_GLOBALS (admin settings).
 */

export const getAllPresetGlobals = () => {
	if (typeof window === "undefined" || !window.WP_INVIEW_GLOBALS || !window.WP_INVIEW_GLOBALS.defaults || !window.WP_INVIEW_GLOBALS.defaults.animation) {
		return {};
	}

	return window.WP_INVIEW_GLOBALS.defaults.animation.presets || {};
};

export const getPresetGlobals = (presetKey) => {
	const all = getAllPresetGlobals();
	return all[presetKey] || {};
};
