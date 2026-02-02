import { addFilter } from "@wordpress/hooks";

import withControls from "./with-controls";
import { addAttributes, passthroughExtraProps } from "./filters";
import { registerNestingGuard } from "./guard-nesting";

export const registerAnimationExtension = () => {
	addFilter("blocks.registerBlockType", "sf-anim/add-attributes", addAttributes);

	addFilter("editor.BlockEdit", "sf-anim/with-controls", withControls);

	// Frontend HTML injection is handled in PHP render_block for Kadence stability.
	addFilter("blocks.getSaveContent.extraProps", "sf-anim/extra-props", passthroughExtraProps);

	registerNestingGuard();
};
