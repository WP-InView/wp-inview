import { PanelBody, SelectControl, ToggleControl, RangeControl } from "@wordpress/components";

const PRESET_OPTIONS = [{ label: "Move", value: "move" }];

const DIRECTION_OPTIONS = [
	{ label: "Up", value: "up" },
	{ label: "Down", value: "down" },
	{ label: "Left", value: "left" },
	{ label: "Right", value: "right" },
];

export default function WrapperPanel({ attributes, setAttributes }) {
	const { preset = "move", useGlobal = true, direction, distance, duration, delay, once = true } = attributes || {};

	return (
		<PanelBody title="SF Animation (Wrapper)" initialOpen={true}>
			<SelectControl label="Preset" value={preset} options={PRESET_OPTIONS} onChange={(next) => setAttributes({ preset: next })} />

			<ToggleControl label="Use global defaults" checked={useGlobal} onChange={(next) => setAttributes({ useGlobal: next })} />

			{!useGlobal && (
				<>
					<SelectControl label="Direction" value={direction} options={DIRECTION_OPTIONS} onChange={(next) => setAttributes({ direction: next })} />

					<RangeControl label="Distance" value={distance} onChange={(next) => setAttributes({ distance: next })} min={0} max={200} step={1} />

					<RangeControl label="Duration (ms)" value={duration} onChange={(next) => setAttributes({ duration: next })} min={100} max={3000} step={50} />

					<RangeControl label="Delay (ms)" value={delay} onChange={(next) => setAttributes({ delay: next })} min={0} max={3000} step={50} />

					<ToggleControl label="Animate once" checked={!!once} onChange={(next) => setAttributes({ once: next })} />
				</>
			)}
		</PanelBody>
	);
}
