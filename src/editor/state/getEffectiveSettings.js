import { mergePreset } from "../extensions/animation/filters";
import { selectPresetDefaults, selectPresetSettings } from "../schema/selectors";

const isObj = (v) => v && typeof v === "object" && !Array.isArray(v);

export const getEffectivePresetGlobals = (globals, presetKey) => {
	const defs = selectPresetDefaults(globals, presetKey);
	const set = selectPresetSettings(globals, presetKey);
	return mergePreset(defs, set);
};

export const getOverrides = (wpInView) => {
	return isObj(wpInView?.overrides) ? wpInView.overrides : {};
};

export const getEffectiveValue = ({ globals, presetKey, wpInView, key, fallback }) => {
	const globalsPreset = getEffectivePresetGlobals(globals, presetKey);
	const overrides = getOverrides(wpInView);

	if (Object.prototype.hasOwnProperty.call(overrides, key)) return overrides[key];
	if (Object.prototype.hasOwnProperty.call(globalsPreset, key)) return globalsPreset[key];

	return fallback;
};
