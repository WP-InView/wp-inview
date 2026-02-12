// src/editor/schema.js
// JS mirror of Schema presets registry.
// This file is used only as a fallback when WP_INVIEW_GLOBALS is unavailable.

export const presets_registry = {
	move: {
		fields: {
			once: { default: true },
			direction: { default: "up" },
			distance: { default: 24 },
			opacityFrom: { default: 0 },
			duration: { default: 650 },
			delay: { default: 0 },
			easing: { default: "cubic-bezier(0.22, 1, 0.36, 1)" },
			threshold: { default: 0.15 },
			rootMargin: { default: "0px 0px -10% 0px" },
		},
	},
	fade: {
		fields: {
			once: { default: true },
			opacityFrom: { default: 0 },
			duration: { default: 650 },
			delay: { default: 0 },
			easing: { default: "cubic-bezier(0.22, 1, 0.36, 1)" },
			threshold: { default: 0.15 },
			rootMargin: { default: "0px 0px -10% 0px" },
		},
	},
	zoom: {
		fields: {
			once: { default: true },
			zoomMode: { default: "in" },
			scaleFrom: { default: 0.85 },
			rubber: { default: false },
			opacityFrom: { default: 0 },
			duration: { default: 650 },
			delay: { default: 0 },
			easing: { default: "cubic-bezier(0.22, 1, 0.36, 1)" },
			threshold: { default: 0.15 },
			rootMargin: { default: "0px 0px -10% 0px" },
		},
	},
};
