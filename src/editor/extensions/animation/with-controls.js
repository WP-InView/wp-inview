import { createHigherOrderComponent } from "@wordpress/compose";
import { InspectorControls } from "@wordpress/block-editor";
import { Fragment } from "@wordpress/element";
import { ANIM_OVERRIDE_KEYS } from "./constants";
import AnimationPanel from "../../ui/panels/animation/AnimationPanel";

const withControls = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		const { name, attributes, setAttributes, isSelected } = props;

		const wpInView = attributes.wpInView || {};

		const applyChange = (patch, removeKeys = []) => {
			const next = { ...wpInView, ...(patch || {}) };

			for (const k of removeKeys) {
				delete next[k];
			}

			setAttributes({ wpInView: next });
		};

		return (
			<Fragment>
				<BlockEdit {...props} />

				{isSelected && (
					<InspectorControls>
						<AnimationPanel
							blockName={name}
							value={wpInView}
							onChange={(patch, meta) => {
								const removeKeys = Array.isArray(meta?.removeKeys) ? meta.removeKeys : [];

								// Switching to globals must remove per-block overrides (source of past bugs).
								if (patch && patch.useGlobal === true) {
									applyChange(patch, [...ANIM_OVERRIDE_KEYS, ...removeKeys]);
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
}, "withwpInViewationControls");

export default withControls;
