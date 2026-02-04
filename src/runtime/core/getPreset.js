export function getGlobalPreset(presetKey) {
	const g = window.SF_ANIM_GLOBALS || {};
	const current = g?.animation?.presets?.[presetKey] || {};
	const def = g?.defaults?.animation?.presets?.[presetKey] || {};
	return { ...def, ...current };
}
