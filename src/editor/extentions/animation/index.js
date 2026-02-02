import { addFilter } from "@wordpress/hooks";

import withControls from "./with-controls";
import { addAttributes, passthroughExtraProps } from "./filters";
import { registerNestingGuard } from "./guard-nesting";

export const registerAnimationExtension = () => {
	// Add sfAnim attribute to blocks
	addFilter("blocks.registerBlockType", "sf-anim/add-attributes", addAttributes);

	// Sidebar UI (InspectorControls)
	addFilter("editor.BlockEdit", "sf-anim/with-controls", withControls);

	// Frontend HTML injection is handled in PHP (render_block) for beta stability,
	// so this remains a passthrough to avoid Kadence inconsistencies.
	addFilter("blocks.getSaveContent.extraProps", "sf-anim/extra-props", passthroughExtraProps);

	// Beta rule: disable nested sf/animation wrappers at editor level
	registerNestingGuard();
};
