window.SF_ANIM_EDITOR_LOADED = true;

import { registerBlockType } from "@wordpress/blocks";

import wrapperMetadata from "../blocks/animation/block.json";
import WrapperEdit from "./editor/blocks/animation/edit";
import WrapperSave from "./editor/blocks/animation/save";

import { registerEditorExtensions } from "./editor/index";

registerBlockType(wrapperMetadata.name, {
	...wrapperMetadata,
	edit: WrapperEdit,
	save: WrapperSave,
});

registerEditorExtensions();
