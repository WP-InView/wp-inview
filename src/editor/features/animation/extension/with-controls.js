import { createHigherOrderComponent } from "@wordpress/compose";
import { InspectorControls } from "@wordpress/block-editor";
import { Fragment } from "@wordpress/element";
import AnimationPanel from "../panel/AnimationPanel";

// ─────────────────────────────────────────────────────────────────────────────
// WHY group="advanced"
// ─────────────────────────────────────────────────────────────────────────────
// <InspectorControls> without a group prop fills the "root" slot.
// Page-builder themes (Kadence, GeneratePress, Blocksy…) redirect that slot
// into whichever tab is currently active. The result:
//   • First render  → panel appears in the Style tab (last active)
//   • Switch to General → panel re-renders at the top of General
//   • From then on it appears in every tab simultaneously
//
// group="advanced" fills the "Advanced" slot, which exists *outside* the
// tab system. Every theme and builder must keep it in the fixed "Advanced"
// section at the bottom of the sidebar — it is never moved by tab switches.
//
// This is a native WordPress slot (introduced in WP 6.2, back-compatible via
// @wordpress/block-editor's SlotFill fallback). Kadence, GenerateBlocks, and
// Blocksy all honour it correctly.
// ─────────────────────────────────────────────────────────────────────────────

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
					<InspectorControls group="settings">
						<AnimationPanel
							blockName={name}
							value={wpInView}
							onChange={(patch, meta) => {
								const removeKeys = Array.isArray(meta?.removeKeys) ? meta.removeKeys : [];

								if (patch && patch.useGlobal === true) {
									applyChange(patch);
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
}, "withWPInViewControls");

export default withControls;
