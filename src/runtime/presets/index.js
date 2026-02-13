// src/runtime/presets/index.js

const MOVE_PRESET = "move";
const FADE_PRESET = "fade";
const ZOOM_PRESET = "zoom";

export const REGISTERED_PRESETS = [MOVE_PRESET, FADE_PRESET, ZOOM_PRESET];

export const registerPresets = () => REGISTERED_PRESETS;
