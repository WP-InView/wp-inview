import { createHigherOrderComponent } from "@wordpress/compose";
import { InspectorControls } from "@wordpress/block-editor";
import { Fragment } from "@wordpress/element";

import AnimationPanel from "../../ui/panels/AnimationPanel";

const OVERRIDE_KEYS = ["once", "direction", "distance", "opacityFrom", "duration", "delay", "easing", "threshold", "rootMargin"];

const withControls = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		const { name, attributes, setAttributes, isSelected } = props;

		const sfAnim = attributes.sfAnim || {};

		const applyChange = (patch, removeKeys = []) => {
			const next = { ...sfAnim, ...(patch || {}) };

			for (const k of removeKeys) {
				delete next[k];
			}

			setAttributes({ sfAnim: next });
		};

		return (
			<Fragment>
				<BlockEdit {...props} />

				{isSelected && (
					<InspectorControls>
						<AnimationPanel
							blockName={name}
							value={sfAnim}
							onChange={(patch, meta) => {
								const removeKeys = Array.isArray(meta?.removeKeys) ? meta.removeKeys : [];

								// Switching to globals must remove per-block overrides (source of past bugs).
								if (patch && patch.useGlobal === true) {
									applyChange(patch, [...OVERRIDE_KEYS, ...removeKeys]);
									return;
								}

								applyChange(patch, removeKeys);
							}}
						/>
					</InspectorControls>
				)}
			</Fragment>
		);
	};
}, "withSfAnimationControls");

export default withControls;
