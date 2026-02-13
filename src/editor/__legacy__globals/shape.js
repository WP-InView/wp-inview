const isObj = (v) => v && typeof v === "object" && !Array.isArray(v);

export const isGlobalsShape = (v) => {
	if (!isObj(v)) return false;

	// Minimum safe shape we rely on.
	if (!isObj(v.defaults)) return false;
	if (!isObj(v.ui)) return false;
	if (!isObj(v.animation)) return false;

	return true;
};
