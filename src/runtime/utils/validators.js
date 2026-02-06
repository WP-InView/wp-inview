const ROOT_MARGIN_RE = /^-?\d+(\.\d+)?(px|%)$/;

export function validateRootMargin(value, fallback = null) {
	if (typeof value !== "string") {
		return fallback;
	}

	const raw = value.trim();
	if (!raw) {
		return fallback;
	}

	const parts = raw.split(/\s+/);
	if (parts.length < 1 || parts.length > 4) {
		console.info(
			"Message from:[WP InView plugin] \nInvalid rootMargin value:",
			value,
			"\nThe value must contain 1–4 parts (px or %).",
			"\nPlease update this value in either:",
			"\n– WP Admin → Settings → WP InView (global animation settings)",
			"\n– or the block Sidebar → Animation → Trigger → Root margin",
			"\nExample of a valid value:",
			'"0px 0px -10% 0px"',
		);

		return fallback;
	}

	for (const part of parts) {
		if (!ROOT_MARGIN_RE.test(part)) {
			console.info("Message from:[WP InView plugin] \nInvalid rootMargin value:", value, "\nPlease update this value in either:", "\n– WP Admin → Settings → WP InView (global animation settings)", "\n– or the block Sidebar → Animation → Trigger → Root margin", "\nExample of a valid value:", '"0px 0px -10% 0px"');

			return fallback;
		}
	}

	return raw;
}
