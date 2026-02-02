import { createHigherOrderComponent } from "@wordpress/compose";
import { InspectorControls } from "@wordpress/block-editor";
import { Fragment } from "@wordpress/element";

import AnimationPanel from "../../ui/panels/AnimationPanel";

const withControls = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		const { name, attributes, setAttributes, isSelected } = props;

		// Never show sidebar controls for our wrapper block
		if (name === "sf/animation") {
			return <BlockEdit {...props} />;
		}

		const sfAnim = attributes.sfAnim || {};
		const enabled = sfAnim.enabled === true;

		return (
			<Fragment>
				<BlockEdit {...props} />

				{isSelected && (
					<InspectorControls>
						<AnimationPanel
							blockName={name}
							value={sfAnim}
							onChange={(next) =>
								setAttributes({
									sfAnim: {
										...sfAnim,
										...next,
									},
								})
							}
							enabled={enabled}
						/>
					</InspectorControls>
				)}
			</Fragment>
		);
	};
}, "withSfAnimationControls");

export default withControls;
