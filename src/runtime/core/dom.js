export const getAnimElements = (selector) => Array.from(document.querySelectorAll(selector));

export const attr = (el, name) => el.getAttribute(`data-wp-inview-${name}`);

export const clamp = (n, min, max) => Math.min(max, Math.max(min, n));

export const num = (v) => {
	if (v === null || v === undefined) return undefined;
	const s = String(v).trim();
	if (s === "") return undefined;
	const n = Number(s);
	return Number.isFinite(n) ? n : undefined;
};

export const bool = (v) => {
	if (v === null || v === undefined) return undefined;
	const s = String(v).toLowerCase().trim();
	if (s === "") return undefined;
	if (s === "1" || s === "true" || s === "yes") return true;
	if (s === "0" || s === "false" || s === "no") return false;
	return undefined;
};
