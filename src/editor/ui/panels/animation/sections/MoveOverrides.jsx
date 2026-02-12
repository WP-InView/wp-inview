// src/editor/ui/panels/animation/sections/MoveOverrides.jsx

/**
 * Move preset overrides section.
 *
 * Pure UI section.
 * - No globals merging
 * - No schema logic
 * - Only receives effectivePreset + onOverridesPatch
 */

import { mapSchemaToControls } from "../../../../schema/mapSchemaToControls";

export default function MoveOverrides({ globals, effectivePreset, onOverridesPatch }) {
	return (
		<>
			{mapSchemaToControls({
				globals,
				presetKey: "move",
				effectivePreset,
				onOverridesPatch,
			})}
		</>
	);
}
