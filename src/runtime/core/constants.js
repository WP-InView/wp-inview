export const SELECTOR = ".wp-inview[data-wp-inview-preset]";

export const CLASS_READY = "wp-inview--ready";
export const CLASS_INVIEW = "wp-inview--inview";
export const CLASS_INSTANT = "wp-inview--instant";

// On <html>. JS: set by the runtime, enables the hidden start states in style.css
// (without it every animated element shows in its final state). PRE: set by the
// inline <head> script only when elements visible on load are animated; hides
// them before the first paint until the runtime takes over.
export const HTML_CLASS_JS = "wp-inview-js";
export const HTML_CLASS_PRE = "wp-inview-pre";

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
