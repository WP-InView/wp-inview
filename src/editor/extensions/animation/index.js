import { addFilter } from "@wordpress/hooks";

import withControls from "./with-controls";
import { addAttributes, passthroughExtraProps } from "./filters";

export const registerAnimationExtension = () => {
	addFilter("blocks.registerBlockType", "sf-anim/add-attributes", addAttributes);
	addFilter("editor.BlockEdit", "sf-anim/with-controls", withControls);

	// Kadence-safe: frontend injection is done in PHP Render.php
	addFilter("blocks.getSaveContent.extraProps", "sf-anim/extra-props", passthroughExtraProps);
};
