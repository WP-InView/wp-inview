// src/runtime/page-transition/constants.js

export const STORAGE_KEY = "wp_inview_page_transition_v1";
export const OVERLAY_ID = "wp-inview-pt-overlay";
export const PRE_CLASS = "wp-inview-pt-pre";

export const VARIANT_CLASSES = ["wp-inview-pt-fade", "wp-inview-pt-curtain", "wp-inview-pt-blur"];
export const DIRECTION_CLASSES = ["wp-inview-pt-from-left", "wp-inview-pt-from-right", "wp-inview-pt-from-top", "wp-inview-pt-from-bottom"];
export const STATE_CLASSES = ["wp-inview-pt-out", "wp-inview-pt-in", "wp-inview-pt-active"];

export const OPPOSITE = { left: "right", right: "left", top: "bottom", bottom: "top" };

export const KNOWN_VARIANTS = ["fade", "curtain", "blur"];
export const KNOWN_DIRECTIONS = ["left", "right", "top", "bottom"];
