import { CLASS_INVIEW, CLASS_INSTANT } from "./constants.js";

// Elements shown at once (no transition) instead of waiting for the observer:
// visible on load (animateOnLoad off), focused by keyboard, or an anchor target.
// The observer must not hide them again while they are still on screen.
const revealed = new WeakSet();

export const isRevealed = (el) => revealed.has(el);

export const isInViewport = (rect) => {
	const vh = window.innerHeight || document.documentElement.clientHeight;
	const vw = window.innerWidth || document.documentElement.clientWidth;
	if (rect.width === 0 && rect.height === 0) return false;
	return rect.bottom > 0 && rect.top < vh && rect.right > 0 && rect.left < vw;
};

/**
 * Final state at once: --instant switches off transitions, delays and the
 * rubber keyframes, --inview applies the end values.
 */
export const revealNow = (el) => {
	if (!el || revealed.has(el)) return;
	revealed.add(el);
	el.classList.add(CLASS_INSTANT, CLASS_INVIEW);
};

/**
 * Called by the observer when a revealed element reports "not intersecting".
 * Returns true when the leave must be ignored (the element is still on screen,
 * e.g. only below the trigger line). Once it has left the viewport completely,
 * it goes back to normal behaviour.
 */
export const holdRevealed = (el, rect) => {
	if (!revealed.has(el)) return false;
	if (isInViewport(rect)) return true;

	revealed.delete(el);
	el.classList.remove(CLASS_INSTANT);
	return false;
};

/**
 * Keyboard focus and anchor targets: never leave the user on content that is
 * still hidden (WCAG 2.4.7 / 2.4.11).
 *
 * @param {Map<HTMLElement, HTMLElement[]>} groups element -> elements to show with it
 *                                                  (a cascade item maps to its whole cascade)
 */
export const initRevealTriggers = (groups) => {
	if (!groups || groups.size === 0) return;

	const revealFor = (target) => {
		if (!(target instanceof Element)) return;

		const hit = new Set();

		// The target and every animated ancestor.
		for (let n = target; n && n !== document.documentElement; n = n.parentElement) {
			if (groups.has(n)) hit.add(n);
		}
		// Animated descendants (an anchor to a section with animated content).
		for (const el of groups.keys()) {
			if (target.contains(el)) hit.add(el);
		}

		for (const el of hit) {
			for (const member of groups.get(el) || [el]) revealNow(member);
		}
	};

	const revealHash = () => {
		const hash = window.location.hash;
		if (!hash || hash.length < 2) return;
		let id = hash.slice(1);
		try {
			id = decodeURIComponent(id);
		} catch (_) {}
		const target = document.getElementById(id);
		if (target) revealFor(target);
	};

	document.addEventListener("focusin", (e) => revealFor(e.target));
	window.addEventListener("hashchange", revealHash);
	revealHash();
};
