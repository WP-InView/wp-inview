const ROOT_MARGIN_RE = /^-?\d+(\.\d+)?(px|%)$/;

export function validateRootMargin(value, fallback = null) {
	if (typeof value !== "string") return fallback;

	const raw = value.trim();
	if (!raw) return fallback;

	const parts = raw.split(/\s+/);
	if (parts.length < 1 || parts.length > 4) return fallback;

	for (const part of parts) {
		if (!ROOT_MARGIN_RE.test(part)) return fallback;
	}

	return raw;
}
