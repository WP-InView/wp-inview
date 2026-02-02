export const SELECTOR = ".sf-anim[data-sf-anim-preset]";

export const CLASS_READY = "sf-anim--ready";
export const CLASS_INVIEW = "sf-anim--inview";

export const isBlockedContext = () => {
	// Do not run in wp-admin/editor UI
	const b = document.body;
	if (!b) return false;
	if (b.classList.contains("wp-admin")) return true;
	if (b.classList.contains("block-editor-page")) return true;
	return false;
};

export const prefersReducedMotion = () => {
	return window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
};
