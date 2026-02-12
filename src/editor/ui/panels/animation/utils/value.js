/**
 * Low-level value helpers.
 * Used across entire Animation sidebar.
 */

export const isObj = (v) => v && typeof v === "object" && !Array.isArray(v);

export const toKey = (v, fallback = "") => String(v ?? "").trim() || fallback;

export const labelize = (key) => {
	const s = String(key || "").trim();
	if (!s) return "—";
	return s.charAt(0).toUpperCase() + s.slice(1);
};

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
