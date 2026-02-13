export const isObj = (v) => v && typeof v === "object" && !Array.isArray(v);

export const toKey = (v, fallback = "") => String(v ?? "").trim() || fallback;

export const parseNumber = (raw) => {
	const s = String(raw ?? "").trim();
	if (s === "") return undefined;
	const n = Number(s);
	return Number.isFinite(n) ? n : undefined;
};

export const clampNumber = (n, min, max) => {
	if (!Number.isFinite(n)) return n;
	if (Number.isFinite(min)) n = Math.max(min, n);
	if (Number.isFinite(max)) n = Math.min(max, n);
	return n;
};

export const labelize = (key) => {
	const s = String(key || "").trim();
	if (!s) return "—";
	return s.charAt(0).toUpperCase() + s.slice(1);
};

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

export const seedOverridesFromGlobals = (globals, presetKey, currentOverrides) => {
	const defs = globals?.defaults?.animation?.presets?.[presetKey];
	const set = globals?.animation?.presets?.[presetKey];
	const merged = mergePreset(defs, set);
};

/**
 * mode-dependent min/max support, e.g. scaleFrom for zoomMode in/out.
 * reads fieldsUI[fieldKey].modes[mode].min/max if available.
 */
export const getModeRange = (fieldsUI, fieldKey, mode, fallback = { min: undefined, max: undefined }) => {
	const meta = getFieldMeta(fieldsUI, fieldKey);

	const baseMin = Number.isFinite(meta?.min) ? Number(meta.min) : fallback.min;
	const baseMax = Number.isFinite(meta?.max) ? Number(meta.max) : fallback.max;

	const modes = meta?.modes;
	const mr = modes && typeof modes === "object" ? modes?.[mode] : null;

	const min = mr && mr.min !== undefined ? Number(mr.min) : baseMin;
	const max = mr && mr.max !== undefined ? Number(mr.max) : baseMax;

	return { min, max };
};
