// src/runtime/presets/index.js

import { MOVE_PRESET } from "./move.js";
import { FADE_PRESET } from "./fade.js";
import { ZOOM_PRESET } from "./zoom.js";
/**
 * Optional hook for future expansion.
 * For now it's enough that presets are imported so runtime/editor share the same names.
 */
export const REGISTERED_PRESETS = [MOVE_PRESET, FADE_PRESET, ZOOM_PRESET];

export const registerPresets = () => REGISTERED_PRESETS;
