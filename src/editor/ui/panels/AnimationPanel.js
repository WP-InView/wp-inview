import { PanelBody, ToggleControl, SelectControl, RangeControl } from "@wordpress/components";

const PRESET_OPTIONS = [{ label: "Move", value: "move" }];

const DIRECTION_OPTIONS = [
	{ label: "Up", value: "up" },
	{ label: "Down", value: "down" },
	{ label: "Left", value: "left" },
	{ label: "Right", value: "right" },
];

export default function AnimationPanel({ blockName, value, onChange, enabled }) {
	const { enabled: isEnabled = false, preset = "move", useGlobal = true, direction, distance, duration, delay, once } = value || {};

	return (
		<PanelBody title="SF Animation" initialOpen={false}>
			<ToggleControl label="Enable animation" checked={isEnabled} onChange={(next) => onChange({ enabled: next })} />

			{isEnabled && (
				<>
					<SelectControl label="Preset" value={preset} options={PRESET_OPTIONS} onChange={(next) => onChange({ preset: next })} />

					<ToggleControl label="Use global defaults" checked={useGlobal} onChange={(next) => onChange({ useGlobal: next })} />

					{!useGlobal && (
						<>
							<SelectControl label="Direction" value={direction} options={DIRECTION_OPTIONS} onChange={(next) => onChange({ direction: next })} />

							<RangeControl label="Distance" value={distance} onChange={(next) => onChange({ distance: next })} min={0} max={200} step={1} />

							<RangeControl label="Duration (ms)" value={duration} onChange={(next) => onChange({ duration: next })} min={100} max={3000} step={50} />

							<RangeControl label="Delay (ms)" value={delay} onChange={(next) => onChange({ delay: next })} min={0} max={3000} step={50} />

							<ToggleControl label="Animate once" checked={!!once} onChange={(next) => onChange({ once: next })} />
						</>
					)}
				</>
			)}
		</PanelBody>
	);
}
