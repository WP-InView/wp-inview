export const normalizePresetKey = (raw) => {
	const s = String(raw || "").trim();
	return s ? s : "move";
};

export const normalizeEnum = (value, allowed, fallback) => {
	const v = String(value || "").trim();
	return v && allowed.includes(v) ? v : fallback;
};

export const normalizeString = (value, fallback) => {
	const v = typeof value === "string" ? value.trim() : "";
	return v ? v : fallback;
};
