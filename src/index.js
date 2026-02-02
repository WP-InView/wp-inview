import { registerBlockType } from "@wordpress/blocks";

// Wrapper block registration
import wrapperMetadata from "../blocks/animation/block.json";
import WrapperEdit from "./editor/blocks/animation/edit";
import WrapperSave from "./editor/blocks/animation/save";

// Global editor extensions (sidebar animation for all blocks + beta guards)
import { registerEditorExtensions } from "./editor/index";

registerBlockType(wrapperMetadata.name, {
	...wrapperMetadata,
	edit: WrapperEdit,
	save: WrapperSave,
});

registerEditorExtensions();
