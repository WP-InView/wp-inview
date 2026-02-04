export const getSfGlobals = () => window.SF_ANIM_GLOBALS || {};

export const getPresetDefaults = (presetKey) => {
	const g = getSfGlobals();
	return g?.defaults?.animation?.presets?.[presetKey] || {};
};

export const getPresetGlobals = (presetKey) => {
	const g = getSfGlobals();
	const def = g?.defaults?.animation?.presets?.[presetKey] || {};
	const cur = g?.animation?.presets?.[presetKey] || {};
	return { ...def, ...cur };
};

/**
 * Returns value for editor UI based on:
 * - explicit cfg value (local)
 * - when useGlobal -> global preset (defaults merged with saved)
 * - otherwise -> defaults preset
 */
export const resolvePresetField = ({ cfg, useGlobal, presetKey, field }) => {
	if (cfg && cfg[field] !== undefined && cfg[field] !== null) return cfg[field];
	return useGlobal ? getPresetGlobals(presetKey)[field] : getPresetDefaults(presetKey)[field];
};
