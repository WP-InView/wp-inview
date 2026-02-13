/**
 * Schema and globals read helpers.
 * Read-only, defensive, no side effects.
 */

import { isObj } from "./value";

export const getAnimUI = (globals) => globals?.ui?.animation || {};

export const getFieldsUI = (animUI) => (isObj(animUI?.fields) ? animUI.fields : {});

export const getFieldMeta = (fieldsUI, key) => {
	const meta = fieldsUI?.[key];
	return meta && typeof meta === "object" ? meta : null;
};

export const getAllowed = (meta, fallback = []) => {
	const allowed = meta?.allowed;
	return Array.isArray(allowed) ? allowed.map((x) => String(x)) : fallback;
};

export const getPresetKeys = (globals) => {
	const keys = Object.keys(globals?.defaults?.animation?.presets || {});
	return keys.length ? keys : Object.keys(globals?.animation?.presets || {});
};

export const mergePreset = (defaultsPreset, settingsPreset) => {
	const a = isObj(defaultsPreset) ? defaultsPreset : {};
	const b = isObj(settingsPreset) ? settingsPreset : {};
	return { ...a, ...b };
};

export const getPresetGlobals = (globals, preset) => {
	const defs = globals?.defaults?.animation?.presets?.[preset];
	const set = globals?.animation?.presets?.[preset];
	return mergePreset(defs, set);
};
