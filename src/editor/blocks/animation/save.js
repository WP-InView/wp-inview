import { useBlockProps, InnerBlocks } from "@wordpress/block-editor";

export default function Save({ attributes }) {
	const { preset = "move", useGlobal = true, direction, distance, duration, delay, once } = attributes || {};

	const dataAttrs = {
		"data-wp-inview-preset": preset || "move",
	};

	if (!useGlobal) {
		if (direction) dataAttrs["data-wp-inview-direction"] = direction;
		if (Number.isFinite(distance)) dataAttrs["data-wp-inview-distance"] = String(distance);
		if (Number.isFinite(duration)) dataAttrs["data-wp-inview-duration"] = String(duration);
		if (Number.isFinite(delay)) dataAttrs["data-wp-inview-delay"] = String(delay);
		if (typeof once === "boolean") dataAttrs["data-wp-inview-once"] = once ? "1" : "0";
	}

	const blockProps = useBlockProps.save({
		className: "wp-inview",
		...dataAttrs,
	});

	return (
		<div {...blockProps}>
			<InnerBlocks.Content />
		</div>
	);
}
