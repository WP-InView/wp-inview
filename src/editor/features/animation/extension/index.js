import { addFilter } from "@wordpress/hooks";

import withControls from "./with-controls";
import { addAttributes, passthroughExtraProps } from "./filters";

export const registerAnimationExtension = () => {
	addFilter("blocks.registerBlockType", "wp-inview/add-attributes", addAttributes);
	addFilter("editor.BlockEdit", "wp-inview/with-controls", withControls);

	// Kadence-safe: frontend injection is done in PHP Render.php
	addFilter("blocks.getSaveContent.extraProps", "wp-inview/extra-props", passthroughExtraProps);
};
