import { useBlockProps, InnerBlocks, InspectorControls } from "@wordpress/block-editor";
import { useSelect } from "@wordpress/data";

import WrapperPanel from "../../ui/panels/WrapperPanel";

export default function Edit({ attributes, setAttributes }) {
	const blockProps = useBlockProps({
		className: "wp-inview",
	});

	// Disallow nesting sf/animation inside sf/animation
	const allowedBlocks = useSelect((select) => {
		const types = select("core/blocks")?.getBlockTypes?.() || [];
		return types.map((t) => t.name).filter((name) => name !== "sf/animation");
	}, []);

	return (
		<>
			<InspectorControls>
				<WrapperPanel attributes={attributes} setAttributes={setAttributes} />
			</InspectorControls>

			<div {...blockProps}>
				<InnerBlocks allowedBlocks={allowedBlocks} />
			</div>
		</>
	);
}
