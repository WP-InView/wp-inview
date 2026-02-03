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
			sfAnim: {
				type: "object",
				default: {
					enabled: false,
					preset: "move",
					useGlobal: true,
					direction: undefined,
					distance: undefined,
					duration: undefined,
					delay: undefined,
					once: undefined,
				},
			},
		},
	};
};

// Na razie passthrough, bo “injection” robimy po stronie PHP (Render.php)
export const passthroughExtraProps = (extraProps) => extraProps;
