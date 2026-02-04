import { attr, num, bool, clamp } from "./dom.js";
import { getGlobalPreset as _getGlobalPreset } from "./getPreset.js";

const getGlobalPresetCompat = (presetKey, globals) => {
	// Compatible with both signatures:
	// getGlobalPreset(presetKey, globals) or getGlobalPreset(presetKey)
	try {
		if (typeof _getGlobalPreset === "function") {
			return _getGlobalPreset.length >= 2 ? _getGlobalPreset(presetKey, globals) : _getGlobalPreset(presetKey);
		}
	} catch (_) {}
	return null;
};

const getUiField = (globals, key) => {
	const fields = globals?.ui?.animation?.fields;
	const meta = fields?.[key];
	return meta && typeof meta === "object" ? meta : null;
};

const clampByUi = (globals, key, value, fallbackMin, fallbackMax) => {
	const meta = getUiField(globals, key);
	const min = Number.isFinite(meta?.min) ? meta.min : fallbackMin;
	const max = Number.isFinite(meta?.max) ? meta.max : fallbackMax;
	return clamp(value, min, max);
};

const normalizePresetKey = (raw) => {
	const s = (raw || "").trim();
	return s ? s : "move";
};

const normalizeDirection = (value, fallback) => {
	const v = (value || "").trim();
	if (v && ["up", "down", "left", "right"].includes(v)) return v;
	return fallback;
};

const normalizeString = (value, fallback) => {
	const v = typeof value === "string" ? value.trim() : "";
	return v ? v : fallback;
};
const hasNestedTargets = (el) => {
	try {
		return !!el.querySelector?.(SELECTOR);
	} catch (_) {
		return false;
	}
};
export const resolveElementConfig = (el, globals) => {
	const preset = normalizePresetKey(attr(el, "preset"));
	const base = getGlobalPresetCompat(preset, globals);
	//if (cfg.opacityFrom < 1 && hasNestedTargets(el)) {
	//	cfg.opacityFrom = 1;
	//}

	// If preset is unknown or globals are missing, treat as not configured.
	if (!base || typeof base !== "object") return null;

	// Base values come only from Schema defaults merged with saved settings inside getGlobalPreset.
	const cfg = {
		preset,
		// move-only
		direction: normalizeDirection(base.direction, "up"),
		distance: Number.isFinite(base.distance) ? base.distance : 0,
		// shared
		opacityFrom: Number.isFinite(base.opacityFrom) ? base.opacityFrom : 0,
		duration: Number.isFinite(base.duration) ? base.duration : 650,
		delay: Number.isFinite(base.delay) ? base.delay : 0,
		easing: normalizeString(base.easing, ""),
		once: bool(base.once) ?? true,
		threshold: Number.isFinite(base.threshold) ? base.threshold : 0.15,
		rootMargin: normalizeString(base.rootMargin, "0px 0px -10% 0px"),
		// cascade (children-only)
		cascade: bool(attr(el, "cascade")) ?? false,
		cascadeStep: Number.isFinite(globals?.animation?.cascade?.step) ? Number(globals.animation.cascade.step) : 120,
		cascadeLimit: Number.isFinite(globals?.animation?.cascade?.limit) ? Number(globals.animation.cascade.limit) : 12,
		cascadeSelector: normalizeString(globals?.animation?.cascade?.selector, "> *"),
		// resolved
		x: 0,
		y: 0,
	};

	// Element-level overrides (only when attribute exists and is parseable)
	const directionAttr = attr(el, "direction");
	if (directionAttr) cfg.direction = normalizeDirection(directionAttr, cfg.direction);

	const distanceAttr = num(attr(el, "distance"));
	if (distanceAttr !== undefined) cfg.distance = clampByUi(globals, "distance", distanceAttr, 0, 200);

	const opacityFromAttr = num(attr(el, "opacity-from"));
	if (opacityFromAttr !== undefined) cfg.opacityFrom = clampByUi(globals, "opacityFrom", opacityFromAttr, 0, 1);

	const durationAttr = num(attr(el, "duration"));
	if (durationAttr !== undefined) cfg.duration = clampByUi(globals, "duration", durationAttr, 100, 5000);

	const delayAttr = num(attr(el, "delay"));
	if (delayAttr !== undefined) cfg.delay = clampByUi(globals, "delay", delayAttr, 0, 5000);

	const easingAttr = attr(el, "easing");
	if (easingAttr && easingAttr.trim()) cfg.easing = easingAttr.trim();

	const onceAttr = bool(attr(el, "once"));
	if (onceAttr !== undefined) cfg.once = onceAttr;

	const thresholdAttr = num(attr(el, "threshold"));
	if (thresholdAttr !== undefined) cfg.threshold = clampByUi(globals, "threshold", thresholdAttr, 0, 1);

	const rootMarginAttr = attr(el, "rootmargin");
	if (rootMarginAttr && rootMarginAttr.trim()) cfg.rootMargin = rootMarginAttr.trim();

	// Resolve translation vector only for move preset.
	cfg.x = 0;
	cfg.y = 0;

	if (cfg.preset === "move") {
		if (cfg.direction === "up") cfg.y = cfg.distance;
		if (cfg.direction === "down") cfg.y = -cfg.distance;
		if (cfg.direction === "left") cfg.x = cfg.distance;
		if (cfg.direction === "right") cfg.x = -cfg.distance;
	}

	return cfg;
};
