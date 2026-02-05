export function getGlobalPreset(presetKey) {
	const g = window.WP_INVIEW_GLOBALS || {};
	const current = g?.animation?.presets?.[presetKey] || {};
	const def = g?.defaults?.animation?.presets?.[presetKey] || {};
	return { ...def, ...current };
}
