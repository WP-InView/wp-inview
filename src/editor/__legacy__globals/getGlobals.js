import { isGlobalsShape } from "./shape";

export const getGlobals = () => {
	// Provided by PHP into editor context.
	const raw = window?.WP_INVIEW_GLOBALS;

	if (isGlobalsShape(raw)) return raw;

	return {
		defaults: {},
		ui: {},
		animation: {},
		pageTransition: {},
	};
};
