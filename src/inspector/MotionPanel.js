import { PanelBody, RangeControl, ToggleControl, SelectControl } from "@wordpress/components";

export default function MotionPanel({ attributes, setAttributes }) {
	const { useGlobal, direction, distance, duration, delay, once } = attributes;

	if (useGlobal) return null;

	return (
		<PanelBody title="Motion overrides" initialOpen>
			<SelectControl
				label="Direction"
				value={direction || "up"}
				options={[
					{ label: "Up", value: "up" },
					{ label: "Down", value: "down" },
					{ label: "Left", value: "left" },
					{ label: "Right", value: "right" },
				]}
				onChange={(value) => setAttributes({ direction: value })}
			/>

			<RangeControl label="Distance (px)" min={0} max={160} value={typeof distance === "number" ? distance : 24} onChange={(value) => setAttributes({ distance: value })} />

			<RangeControl label="Duration (ms)" min={100} max={2000} step={10} value={typeof duration === "number" ? duration : 650} onChange={(value) => setAttributes({ duration: value })} />

			<RangeControl label="Delay (ms)" min={0} max={2000} step={10} value={typeof delay === "number" ? delay : 0} onChange={(value) => setAttributes({ delay: value })} />

			<ToggleControl label="Animate once" checked={typeof once === "boolean" ? once : true} onChange={(value) => setAttributes({ once: !!value })} />
		</PanelBody>
	);
}
