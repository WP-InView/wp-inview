export function getGlobalPreset(presetKey) {
	const g = window.WP_INVIEW_GLOBALS || {};
	// Backward/forward compatible access
	const anim = g?.animation || g?.settings?.animation || {};
	const current = anim?.presets?.[presetKey] || {};
	const def = g?.defaults?.animation?.presets?.[presetKey] || {};
	return { ...def, ...current };
}
