// src/runtime/core/config.js
import { attr, num, bool, clamp } from "./dom.js";
import { getGlobalPreset as _getGlobalPreset } from "../utils/getPreset.js";
import { normalizePresetKey, normalizeEnum, normalizeString } from "../utils/normalize.js";

const DIRECTIONS = ["up", "down", "left", "right"];
const ZOOM_MODES = ["in", "out"];
const MASK_DIRECTIONS = ["up", "down", "left", "right", "horizontal", "vertical"];
// -----------------------------
// Compat + UI helpers
// -----------------------------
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

// -----------------------------
// Base config (from globals preset)
// -----------------------------
const buildBaseCfg = (preset, base, globals, el) => {
	return {
		preset,

		// move-only
		direction: normalizeEnum(base.direction, DIRECTIONS, "up"),
		distance: Number.isFinite(base.distance) ? base.distance : 0,

		// blur-only
		blurFrom: Number.isFinite(base.blurFrom) ? base.blurFrom : 0,
		blur: 0,

		// mask-only
		maskVariant: normalizeEnum(base.maskVariant, ["wipe"], ""),
		maskDirection: normalizeEnum(base.maskDirection, MASK_DIRECTIONS, ""),
		maskFeather: Number.isFinite(base.maskFeather) ? base.maskFeather : undefined,
		maskInset: Number.isFinite(base.maskInset) ? base.maskInset : undefined,

		// shared
		opacityFrom: Number.isFinite(base.opacityFrom) ? base.opacityFrom : 0,
		duration: Number.isFinite(base.duration) ? base.duration : 650,
		delay: Number.isFinite(base.delay) ? base.delay : 0,
		easing: normalizeString(base.easing, ""),
		once: bool(base.once) ?? true,
		threshold: Number.isFinite(base.threshold) ? base.threshold : 0.15,
		rootMargin: normalizeString(base.rootMargin, "0px 0px -10% 0px"),

		// zoom-only
		zoomMode: normalizeEnum(base.zoomMode, ZOOM_MODES, "in"),
		scaleFrom: Number.isFinite(base.scaleFrom) ? base.scaleFrom : 0.85,
		// rubberMode: "off"|"soft"|"medium"|"hard"|"custom"
		// Legacy `rubber: boolean` is also supported for blocks saved before rubberMode existed
		rubberMode: normalizeEnum(base.rubberMode, ["off", "soft", "medium", "hard", "custom"], null)
			?? (bool(base.rubber) ? "soft" : "off"),
		rubberAmp: Number.isFinite(Number(base.rubberAmp)) ? Number(base.rubberAmp) : 0.035,
		// Keep legacy `rubber` flag in sync — runtime CSS uses it
		rubber: base.rubberMode ? base.rubberMode !== "off" : bool(base.rubber) ?? false,

		// cascade (children-only)
		cascade: bool(attr(el, "cascade")) ?? false,
		cascadeMode: normalizeString(globals?.animation?.cascade?.mode, "useDelay"),
		cascadeStep: Number.isFinite(globals?.animation?.cascade?.step) ? Number(globals.animation.cascade.step) : 120,
		cascadeLimit: Number.isFinite(globals?.animation?.cascade?.limit) ? Number(globals.animation.cascade.limit) : 12,
		cascadeSelector: normalizeString(globals?.animation?.cascade?.selector, "> *"),

		// resolved
		x: 0,
		y: 0,
		scale: 1,
	};
};

// -----------------------------
// Element-level overrides (attributes)
// -----------------------------
const applyElementOverrides = (el, cfg, globals) => {
	// move
	const directionAttr = attr(el, "direction");
	if (directionAttr) cfg.direction = normalizeEnum(directionAttr, DIRECTIONS, cfg.direction);

	const distanceAttr = num(attr(el, "distance"));
	if (distanceAttr !== undefined) cfg.distance = clampByUi(globals, "distance", distanceAttr, 0, 200);

	//blur
	const blurFromAttr = num(attr(el, "blur-from"));
	if (blurFromAttr !== undefined) cfg.blurFrom = clampByUi(globals, "blurFrom", blurFromAttr, 0, 250);

	// Mask element-level overrides
	const maskVariantAttr = attr(el, "mask-variant");
	if (maskVariantAttr) cfg.maskVariant = normalizeEnum(maskVariantAttr, ["wipe"], cfg.maskVariant);

	const maskDirectionAttr = attr(el, "mask-direction");
	if (maskDirectionAttr) cfg.maskDirection = normalizeEnum(maskDirectionAttr, MASK_DIRECTIONS, cfg.maskDirection);

	const maskFeatherAttr = num(attr(el, "mask-feather"));
	if (maskFeatherAttr !== undefined) cfg.maskFeather = clamp(maskFeatherAttr, 0, 250);

	const maskInsetAttr = num(attr(el, "mask-inset"));
	if (maskInsetAttr !== undefined) cfg.maskInset = clamp(maskInsetAttr, 0, 100);

	// zoom
	const zoomModeAttr = attr(el, "zoom-mode");
	if (zoomModeAttr) cfg.zoomMode = normalizeEnum(zoomModeAttr, ZOOM_MODES, cfg.zoomMode);
	if (cfg.preset === "blur") {
		cfg.blur = Number.isFinite(cfg.blurFrom) ? cfg.blurFrom : 10;
	}

	const scaleFromAttr = num(attr(el, "scale-from"));
	if (scaleFromAttr !== undefined) {
		cfg.scaleFrom = cfg.zoomMode === "out" ? clamp(scaleFromAttr, 1.01, 3.0) : clamp(scaleFromAttr, 0.05, 0.99);
	}

	const rubberAttr = bool(attr(el, "rubber"));
	if (rubberAttr !== undefined) {
		cfg.rubber = rubberAttr;
		// Sync rubberMode for legacy rubber boolean blocks
		if (!attr(el, "rubber-mode")) {
			cfg.rubberMode = rubberAttr ? "soft" : "off";
		}
	}

	const rubberModeAttr = attr(el, "rubber-mode");
	if (rubberModeAttr) {
		cfg.rubberMode = normalizeEnum(rubberModeAttr, ["off", "soft", "medium", "hard", "custom"], cfg.rubberMode);
		cfg.rubber = cfg.rubberMode !== "off";
	}

	const rubberAmpAttr = num(attr(el, "rubber-amp"));
	if (rubberAmpAttr !== undefined) cfg.rubberAmp = clamp(rubberAmpAttr, 0, 0.1);

	// shared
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
};

// -----------------------------
// Derived / resolved values per preset
// (tu dodasz kolejny efekt jako kolejny handler)
// -----------------------------
const presetResolvers = {
	move: (cfg) => {
		cfg.x = 0;
		cfg.y = 0;
		cfg.scale = 1;

		if (cfg.direction === "up") cfg.y = cfg.distance;
		if (cfg.direction === "down") cfg.y = -cfg.distance;
		if (cfg.direction === "left") cfg.x = cfg.distance;
		if (cfg.direction === "right") cfg.x = -cfg.distance;
	},
	zoom: (cfg) => {
		cfg.x = 0;
		cfg.y = 0;
		cfg.scale = Number.isFinite(cfg.scaleFrom) ? cfg.scaleFrom : cfg.zoomMode === "out" ? 1.15 : 0.85;
	},
	// fade: no derived fields needed (keep defaults x/y/scale)
	fade: (cfg) => {
		cfg.x = 0;
		cfg.y = 0;
		cfg.scale = 1;
	},
};

const resolveDerived = (cfg) => {
	const fn = presetResolvers[cfg.preset];
	if (typeof fn === "function") {
		fn(cfg);
		return;
	}

	// Unknown preset: keep sane defaults (contract-safe)
	cfg.x = 0;
	cfg.y = 0;
	cfg.scale = 1;
};

// -----------------------------
// Public API
// -----------------------------
export const resolveElementConfig = (el, globals) => {
	const preset = normalizePresetKey(attr(el, "preset"));
	const base = getGlobalPresetCompat(preset, globals);

	// If preset is unknown or globals are missing, treat as not configured.
	if (!base || typeof base !== "object") return null;

	const cfg = buildBaseCfg(preset, base, globals, el);
	applyElementOverrides(el, cfg, globals);
	resolveDerived(cfg);

	return cfg;
};
