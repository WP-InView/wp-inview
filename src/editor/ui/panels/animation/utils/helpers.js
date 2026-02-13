export const isObj = (v) => v && typeof v === "object";

export const pickMeta = (obj, fallback) => (isObj(obj) ? obj : fallback);

export const getAnimationUI = () => window?.WP_INVIEW_GLOBALS?.ui?.animation || {};

export const findEasingKeyFromValue = (value, easingList) => {
	const v = String(value || "").trim();
	const hit = easingList.find((x) => x?.type === "preset" && String(x.value || "").trim() === v);
	return hit ? hit.key : "custom";
};

export const findTriggerKeyFromValue = (threshold, rootMargin, triggerList) => {
	const t = Number(threshold);
	const rm = String(rootMargin || "").trim();
	const hit = triggerList.find((x) => x?.type === "preset" && Number(x.threshold) === t && String(x.rootMargin || "").trim() === rm);
	return hit ? hit.key : "custom";
};
