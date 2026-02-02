import { useBlockProps, InnerBlocks } from "@wordpress/block-editor";

export default function Save({ attributes }) {
	const { preset = "move", useGlobal = true, direction, distance, duration, delay, once } = attributes || {};

	const dataAttrs = {
		"data-sf-anim-preset": preset || "move",
	};

	if (!useGlobal) {
		if (direction) dataAttrs["data-sf-anim-direction"] = direction;
		if (Number.isFinite(distance)) dataAttrs["data-sf-anim-distance"] = String(distance);
		if (Number.isFinite(duration)) dataAttrs["data-sf-anim-duration"] = String(duration);
		if (Number.isFinite(delay)) dataAttrs["data-sf-anim-delay"] = String(delay);
		if (typeof once === "boolean") dataAttrs["data-sf-anim-once"] = once ? "1" : "0";
	}

	const blockProps = useBlockProps.save({
		className: "sf-anim",
		...dataAttrs,
	});

	return (
		<div {...blockProps}>
			<InnerBlocks.Content />
		</div>
	);
}
