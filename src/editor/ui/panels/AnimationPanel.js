// src/editor/ui/panels/AnimationPanel.js

import { PanelBody, ToggleControl, SelectControl, RangeControl } from "@wordpress/components";

const PRESET_OPTIONS = [
	{ label: "Move", value: "move" },
	{ label: "Fade", value: "fade" },
];

const DIRECTION_OPTIONS = [
	{ label: "Up", value: "up" },
	{ label: "Down", value: "down" },
	{ label: "Left", value: "left" },
	{ label: "Right", value: "right" },
];

export default function AnimationPanel({ value, onChange }) {
	const {
		enabled = false,
		preset = "move",
		useGlobal = true,

		direction,
		distance,

		opacityFrom,
		duration,
		delay,
		once,
	} = value || {};

	const isCustom = useGlobal === false;
	const isMove = preset === "move";
	const isFade = preset === "fade";

	return (
		<PanelBody title="SF Animation" initialOpen={true}>
			<ToggleControl label="Enable animation" checked={!!enabled} onChange={(next) => onChange({ enabled: next })} />

			{!!enabled && (
				<>
					<SelectControl label="Effect" value={preset} options={PRESET_OPTIONS} onChange={(next) => onChange({ preset: next })} />

					<ToggleControl label="Use global defaults" checked={useGlobal !== false} onChange={(next) => onChange({ useGlobal: next })} />

					{isCustom && (
						<>
							{isMove && (
								<>
									<SelectControl label="Direction" value={direction || "up"} options={DIRECTION_OPTIONS} onChange={(next) => onChange({ direction: next })} />

									<RangeControl label="Distance (px)" value={typeof distance === "number" ? distance : 24} onChange={(next) => onChange({ distance: next })} min={0} max={200} step={1} />
								</>
							)}

							{(isMove || isFade) && (
								<>
									<RangeControl label="Opacity from" value={typeof opacityFrom === "number" ? opacityFrom : 0} onChange={(next) => onChange({ opacityFrom: next })} min={0} max={1} step={0.05} />

									<RangeControl label="Duration (ms)" value={typeof duration === "number" ? duration : 650} onChange={(next) => onChange({ duration: next })} min={50} max={5000} step={10} />

									<RangeControl label="Delay (ms)" value={typeof delay === "number" ? delay : 0} onChange={(next) => onChange({ delay: next })} min={0} max={5000} step={10} />

									<ToggleControl label="Animate once" checked={once !== undefined ? !!once : true} onChange={(next) => onChange({ once: next })} />
								</>
							)}
						</>
					)}
				</>
			)}
		</PanelBody>
	);
}
