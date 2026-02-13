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
