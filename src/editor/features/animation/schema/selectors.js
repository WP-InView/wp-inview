const isObj = (v) => v && typeof v === "object" && !Array.isArray(v);

export const selectUI = (globals) => (isObj(globals?.ui) ? globals.ui : {});
export const selectAnimationUI = (globals) => (isObj(globals?.ui?.animation) ? globals.ui.animation : {});

export const selectDefaults = (globals) => (isObj(globals?.defaults) ? globals.defaults : {});

// No more globals.settings, current settings are top level
export const selectAnimationDefaults = (globals) => (isObj(globals?.defaults?.animation) ? globals.defaults.animation : {});
export const selectAnimationSettings = (globals) => (isObj(globals?.animation) ? globals.animation : {});

export const selectPresetDefaults = (globals, presetKey) => {
	const presets = globals?.defaults?.animation?.presets;
	return isObj(presets?.[presetKey]) ? presets[presetKey] : {};
};

export const selectPresetSettings = (globals, presetKey) => {
	const presets = globals?.animation?.presets;
	return isObj(presets?.[presetKey]) ? presets[presetKey] : {};
};
