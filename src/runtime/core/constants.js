export const SELECTOR = ".wp-inview[data-wp-inview-preset]";

export const CLASS_READY = "wp-inview--ready";
export const CLASS_INVIEW = "wp-inview--inview";

export const isBlockedContext = () => {
	const b = document.body;
	if (!b) return false;
	if (b.classList.contains("wp-admin")) return true;
	if (b.classList.contains("block-editor-page")) return true;
	return false;
};

export const prefersReducedMotion = () => {
	return window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
};
