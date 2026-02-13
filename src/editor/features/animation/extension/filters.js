const isEligibleBlock = (name) => {
	if (!name) return false;
	if (name === "core/block") return false;
	return true;
};

export const addAttributes = (settings, name) => {
	if (!isEligibleBlock(name)) return settings;

	return {
		...settings,
		attributes: {
			...settings.attributes,
			wpInView: {
				type: "object",
				default: {
					enabled: false,
					preset: "move",
					useGlobal: true,

					// Per-block toggle. Global cascade parameters live in plugin settings.
					cascade: false,
				},
			},
		},
	};
};

// passthrough, bo injection robimy po stronie PHP
export const passthroughExtraProps = (extraProps) => extraProps;
