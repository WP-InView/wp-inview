const isEligibleBlock = (name) => {
	if (!name) return false;

	// Do not extend our wrapper block with sfAnim attribute to avoid confusion
	if (name === "sf/animation") return false;

	// Skip "reusable block" wrapper
	if (name === "core/block") return false;

	return true;
};

export const addAttributes = (settings, name) => {
	if (!isEligibleBlock(name)) return settings;

	return {
		...settings,
		attributes: {
			...settings.attributes,

			// Stored in block attributes only.
			// Frontend injection is done via PHP render_block for consistent output across Kadence and dynamic blocks.
			sfAnim: {
				type: "object",
				default: {
					enabled: false,
					preset: "move",
					useGlobal: true,

					// overrides (used only when useGlobal is false)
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

// Beta stability: do not inject class/data-* here.
// Kadence blocks may not apply these props to the final wrapper element.
// PHP render_block injection is the single source of truth on frontend.
export const passthroughExtraProps = (extraProps) => extraProps;
