import { createHigherOrderComponent } from "@wordpress/compose";
import { InspectorControls } from "@wordpress/block-editor";
import { Fragment } from "@wordpress/element";

import AnimationPanel from "../../ui/panels/AnimationPanel";

const withControls = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		const { name, attributes, setAttributes, isSelected } = props;

		const sfAnim = attributes.sfAnim || {};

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
						/>
					</InspectorControls>
				)}
			</Fragment>
		);
	};
}, "withSfAnimationControls");

export default withControls;
