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

					// move
					direction: undefined,
					distance: undefined,

					// shared move plus fade
					opacityFrom: undefined,
					duration: undefined,
					delay: undefined,
					easing: undefined,
					threshold: undefined,
					rootMargin: undefined,

					// ważne, domyślnie true, inaczej UX udaje że nie działa
					once: true,

					// cascade
					cascade: false,
					cascadeUseGlobal: true,
					cascadeStep: undefined,
					cascadeLimit: undefined,
					cascadeSelector: undefined,
				},
			},
		},
	};
};

// Na razie passthrough, bo injection robimy po stronie PHP
export const passthroughExtraProps = (extraProps) => extraProps;
