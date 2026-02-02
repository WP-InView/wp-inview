import { useBlockProps, InnerBlocks } from "@wordpress/block-editor";

export default function Save({ attributes }) {
	const { preset, useGlobal, direction, distance, duration, delay, once } = attributes;

	const props = {
		className: "sf-anim",
		"data-sf-anim-preset": preset || "move",
	};

	// Only emit overrides when useGlobal is disabled.
	if (!useGlobal) {
		if (direction) props["data-sf-anim-direction"] = direction;

		if (typeof distance === "number") props["data-sf-anim-distance"] = String(distance);
		if (typeof duration === "number") props["data-sf-anim-duration"] = String(duration);
		if (typeof delay === "number") props["data-sf-anim-delay"] = String(delay);
		if (typeof once === "boolean") props["data-sf-anim-once"] = once ? "1" : "0";
	}

	const blockProps = useBlockProps.save(props);

	return (
		<div {...blockProps}>
			<InnerBlocks.Content />
		</div>
	);
}
