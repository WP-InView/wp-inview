/**
 * Schema defaults.
 * Used ONLY when globals are unavailable (edge case).
 */

import { presets_registry } from "../schema.js";

export const getPresetDefaults = (presetKey) => {
	const def = presets_registry[presetKey];
	if (!def || !def.fields) return {};

	const out = {};
	Object.keys(def.fields).forEach((field) => {
		out[field] = def.fields[field].default;
	});
	return out;
};
