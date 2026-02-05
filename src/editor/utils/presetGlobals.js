/**
 * Single source of truth for GLOBAL preset values.
 * Pulled from localized SF_ANIM_GLOBALS (admin settings).
 */

export const getAllPresetGlobals = () => {
	if (typeof window === "undefined" || !window.SF_ANIM_GLOBALS || !window.SF_ANIM_GLOBALS.defaults || !window.SF_ANIM_GLOBALS.defaults.animation) {
		return {};
	}

	return window.SF_ANIM_GLOBALS.defaults.animation.presets || {};
};

export const getPresetGlobals = (presetKey) => {
	const all = getAllPresetGlobals();
	return all[presetKey] || {};
};
