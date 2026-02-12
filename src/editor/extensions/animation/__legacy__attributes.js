/**
 * Block attribute schema for WP InView.
 *
 * Top-level only:
 * - enabled
 * - preset
 * - useGlobal
 * - cascade
 * - overrides (used when useGlobal === false)
 */

export const getAnimationAttributes = () => ({
	wpInView: {
		type: "object",
		default: {
			enabled: false,
			preset: "move",
			useGlobal: true,
			cascade: false,
			overrides: {},
		},
	},
});

export const normalizeWpInViewAttr = (value) => {
	const v = value && typeof value === "object" && !Array.isArray(value) ? value : {};

	const overrides = v.overrides && typeof v.overrides === "object" && !Array.isArray(v.overrides) ? v.overrides : {};

	return {
		enabled: typeof v.enabled === "boolean" ? v.enabled : false,
		preset: typeof v.preset === "string" && v.preset ? v.preset : "move",
		useGlobal: typeof v.useGlobal === "boolean" ? v.useGlobal : true,
		cascade: typeof v.cascade === "boolean" ? v.cascade : false,
		overrides,
	};
};
