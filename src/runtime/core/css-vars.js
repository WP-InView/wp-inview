/**
 * Apply CSS custom properties for animation config
 */

export const applyCssVars = (el, cfg) => {
	el.style.setProperty("--sf-anim-duration", `${cfg.duration}ms`);
	el.style.setProperty("--sf-anim-delay", `${cfg.delay}ms`);
	el.style.setProperty("--sf-anim-easing", cfg.easing);
	el.style.setProperty("--sf-anim-opacity-from", cfg.opacityFrom);
	el.style.setProperty("--sf-anim-distance", `${cfg.distance}px`);
	el.style.setProperty("--sf-anim-x", `${cfg.x}px`);
	el.style.setProperty("--sf-anim-y", `${cfg.y}px`);
};
