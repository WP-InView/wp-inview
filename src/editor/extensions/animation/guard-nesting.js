import { addFilter } from "@wordpress/hooks";
import { createBlock } from "@wordpress/blocks";

/**
 * Beta guard:
 * - disallow nesting sf/animation inside sf/animation
 * - keep UX clean and predictable
 */
export const registerNestingGuard = () => {
	// Prevent inserting sf/animation when parent is sf/animation
	addFilter("blocks.allowedBlocks", "wp-inview/guard-nested-wrapper", (allowedBlocks, blockEditorContext) => {
		const { name: parentName } = blockEditorContext || {};

		if (parentName === "sf/animation") {
			return (allowedBlocks || []).filter((blockName) => blockName !== "sf/animation");
		}

		return allowedBlocks;
	});

	// Safety net: if a nested wrapper somehow appears (paste/import),
	// unwrap it automatically.
	addFilter("blocks.getBlockAttributes", "wp-inview/unwrap-nested-wrapper", (attributes, blockType, innerBlocks) => {
		if (blockType?.name !== "sf/animation") return attributes;

		const hasNestedWrapper = Array.isArray(innerBlocks) && innerBlocks.some((b) => b.name === "sf/animation");

		if (!hasNestedWrapper) return attributes;

		// Strip inner sf/animation blocks by replacing them with their children
		const flattened = innerBlocks.flatMap((block) => (block.name === "sf/animation" ? block.innerBlocks : block));

		// Recreate block without nested wrappers
		return createBlock("sf/animation", attributes, flattened).attributes;
	});
};
