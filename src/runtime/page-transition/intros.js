// src/runtime/page-transition/intros.js
//
// Per-variant intro sequences: run on the incoming page after navigation.
// Each function receives a fully-sanitized `state` object (from parseSafeState)
// and the overlay element — no raw sessionStorage data reaches this layer.

import { OPPOSITE } from "./constants.js";
import { sanitizeDirection } from "./validators.js";
import { setState, setDirection, clearAll, unlockBody } from "./overlay.js";

function wait(ms) {
	return new Promise((r) => setTimeout(r, ms));
}
function raf() {
	return new Promise((r) => requestAnimationFrame(r));
}

function getTargets(overlayId) {
	const main = document.getElementById("page") || document.getElementById("content") || document.querySelector("main");
	if (main) return [main];
	return Array.from(document.body.children).filter((el) => el.id !== overlayId);
}

/**
 * Fade intro: content fades in while the overlay fades out.
 */
export async function introFade(overlay, state, duration, overlayId) {
	const targets = getTargets(overlayId);
	// state.easing is already sanitized by parseSafeState — safe to interpolate.
	const easing = state.easing;

	for (const el of targets) {
		el.style.transition = "none";
		el.style.opacity = "0";
	}
	unlockBody();
	setState(overlay, "out");

	await raf();
	await raf();

	for (const el of targets) {
		el.style.transition = `opacity ${duration}ms ${easing}`;
		el.style.opacity = "1";
	}
	setState(overlay, "in");

	await wait(duration);

	clearAll(overlay);
	for (const el of targets) {
		el.style.transition = "";
		el.style.opacity = "";
	}
}

/**
 * Blur intro: content un-blurs and fades in while the overlay fades out.
 */
export async function introBlur(overlay, state, duration, overlayId) {
	const targets = getTargets(overlayId);
	// Both fields are sanitized by parseSafeState — safe for style interpolation.
	const blurAmount = state.blurAmount;
	const easing = state.easing;

	for (const el of targets) {
		el.style.transition = "none";
		el.style.opacity = "0";
		el.style.filter = `blur(${blurAmount}px)`;
		el.style.willChange = "filter, opacity";
	}
	unlockBody();
	setState(overlay, "out");

	await raf();
	await raf();

	for (const el of targets) {
		el.style.transition = `filter ${duration}ms ${easing}, opacity ${duration}ms ${easing}`;
		el.style.opacity = "1";
		el.style.filter = "blur(0px)";
	}
	setState(overlay, "in");

	await wait(duration);

	clearAll(overlay);
	for (const el of targets) {
		el.style.transition = "";
		el.style.opacity = "";
		el.style.filter = "";
		el.style.willChange = "";
	}
}

/**
 * Curtain intro: the curtain (already covering the screen from outro) slides
 * out in the opposite direction, revealing the new page.
 */
export async function introCurtain(overlay, state, duration) {
	const entryDir = state.direction;
	const exitDir = state.direction;

	// The exit direction is the opposite of the entry (curtain slides in from the same side it slid out to).
	//const exitDir = sanitizeDirection(OPPOSITE[entryDir], "right");

	// Start at the covering "out" position, then flip direction so it exits.
	setDirection(overlay, entryDir);
	setState(overlay, "out");
	unlockBody();

	void overlay.offsetHeight; // force reflow — commit covering position
	await raf();

	setDirection(overlay, exitDir);
	setState(overlay, "in");

	await wait(duration);
	clearAll(overlay);
}
