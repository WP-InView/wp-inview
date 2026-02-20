// src/runtime/page-transition/validators.js
//
// Sanitization helpers for values that pass through untrusted boundaries:
// sessionStorage payloads and HTML element attributes read at runtime.
// Each function is a pure validator with a safe fallback — no side-effects.

import { KNOWN_VARIANTS, KNOWN_DIRECTIONS } from "./constants.js";

const EASING_RE = /^[a-zA-Z0-9\-\.(),\s]+$/;
const MAX_EASING_LEN = 120;

function isHexColor(v) {
	return /^#([0-9a-fA-F]{3,4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/.test(v);
}
function isCssVar(v) {
	return /^var\(--[a-zA-Z0-9-]+\)$/.test(v);
}

export function sanitizeEasing(raw, fallback = "cubic-bezier(0.22, 1, 0.36, 1)") {
	if (typeof raw !== "string") return fallback;
	const trimmed = raw.trim();
	if (trimmed.length === 0 || trimmed.length > MAX_EASING_LEN) return fallback;
	if (!EASING_RE.test(trimmed)) return fallback;
	return trimmed;
}

export function sanitizeColor(raw, fallback = "#ffffff") {
	if (typeof raw !== "string") return fallback;
	const trimmed = raw.trim();
	if (isHexColor(trimmed) || isCssVar(trimmed)) return trimmed;
	return fallback;
}

export function sanitizeOpacity(raw, fallback = 1) {
	const n = parseFloat(raw);
	if (isNaN(n)) return fallback;
	return Math.min(1, Math.max(0, n));
}

export function sanitizeDuration(raw, fallback = 450) {
	const n = parseInt(raw, 10);
	if (isNaN(n)) return fallback;
	return Math.min(5000, Math.max(100, n));
}

export function sanitizeVariant(raw, fallback = "fade") {
	return KNOWN_VARIANTS.includes(raw) ? raw : fallback;
}

export function sanitizeDirection(raw, fallback = "left") {
	return KNOWN_DIRECTIONS.includes(raw) ? raw : fallback;
}

export function sanitizeBlurAmount(raw, fallback = 10) {
	const n = parseInt(raw, 10);
	if (isNaN(n)) return fallback;
	return Math.min(100, Math.max(0, n));
}

/**
 * Parse and fully sanitize the sessionStorage payload written by outro().
 * Every field is validated before it is used to set CSS custom properties or
 * class names. An attacker with sessionStorage write access (same-origin XSS)
 * cannot inject arbitrary CSS through this path.
 *
 * Returns null when the payload is missing, malformed, or expired (> 10 s).
 */
export function parseSafeState(raw) {
	if (!raw) return null;

	let parsed;
	try {
		parsed = JSON.parse(raw);
	} catch (_) {
		return null;
	}

	if (!parsed || typeof parsed !== "object") return null;

	const ts = parseInt(parsed.ts, 10);
	if (isNaN(ts) || Date.now() - ts > 10000) return null;

	return {
		ts,
		variant: sanitizeVariant(parsed.variant),
		duration: sanitizeDuration(parsed.duration),
		easing: sanitizeEasing(parsed.easing),
		overlayColor: sanitizeColor(parsed.overlayColor),
		overlayOpacity: sanitizeOpacity(parsed.overlayOpacity),
		direction: sanitizeDirection(parsed.direction),
		blurAmount: sanitizeBlurAmount(parsed.blurAmount),
	};
}
