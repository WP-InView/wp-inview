import { getEffectivePresetGlobals } from "./__getEffectiveSettings";
import { getFieldsUI } from "../schema/mapSchemaToControls";

const isObj = (v) => v && typeof v === "object" && !Array.isArray(v);

// Seed local overrides from CURRENT globals, not factory defaults.
export const seedOverridesFromGlobals = (globals, presetKey, currentOverrides) => {
	const merged = getEffectivePresetGlobals(globals, presetKey);
	const fieldsUI = getFieldsUI(globals);

	const seed = {};

	for (const k of Object.keys(fieldsUI || {})) {
		if (k === "triggerPreset") continue;
		if (Object.prototype.hasOwnProperty.call(currentOverrides || {}, k)) continue;
		if (Object.prototype.hasOwnProperty.call(merged || {}, k)) seed[k] = merged[k];
	}

	if (currentOverrides?.triggerPreset === undefined && typeof merged?.triggerPreset === "string") {
		seed.triggerPreset = merged.triggerPreset;
	}

	return seed;
};

export const safeObj = (v) => (isObj(v) ? v : {});
