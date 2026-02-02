export const getAnimElements = (selector) => {
	return Array.from(document.querySelectorAll(selector));
};

export const attr = (el, name) => el.getAttribute(`data-sf-anim-${name}`);

export const num = (v) => {
	const n = Number(v);
	return Number.isFinite(n) ? n : undefined;
};

export const bool = (v) => {
	if (v === undefined || v === null) return undefined;
	const s = String(v).toLowerCase().trim();
	if (s === "1" || s === "true" || s === "yes") return true;
	if (s === "0" || s === "false" || s === "no") return false;
	return undefined;
};

export const clamp = (n, min, max) => Math.min(max, Math.max(min, n));
