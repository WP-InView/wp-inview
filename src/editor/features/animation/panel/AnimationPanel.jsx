// src/editor/ui/panels/animation/AnimationPanel.jsx

import { PanelBody, ToggleControl, SelectControl, RangeControl, TextControl, __experimentalDivider as Divider } from "@wordpress/components";
import useAnimationPanelState from "./utils/useAnimationPanelState";
import { seedPresetMissingFromGlobals } from "../domain/presetValue";

const PRESET_OPTIONS = [
	{ label: "Move", value: "move" },
	{ label: "Fade", value: "fade" },
	{ label: "Zoom", value: "zoom" },
	{ label: "Blur", value: "blur" },
	{ label: "Mask reveal", value: "mask" },
];

const DIRECTION_OPTIONS = [
	{ label: "Up", value: "up" },
	{ label: "Down", value: "down" },
	{ label: "Left", value: "left" },
	{ label: "Right", value: "right" },
];

export default function AnimationPanel({ value, onChange }) {
	const {
		v,

		enabled,
		preset,
		useGlobal,
		isCustom,
		isMove,
		isZoom,
		isBlur,
		isMask,

		easingList,
		triggerList,

		durationMeta,
		delayMeta,
		distanceMeta,
		opacityMeta,
		thresholdMeta,
		rootMarginHelp,
		blurFromValue,
		defaults,
		blurMeta,
		zoomModeValue,
		rubberValue,
		scaleFromValue,
		zoomScaleMin,
		zoomScaleMax,
		zoomScaleStep,

		easingValue,
		thresholdValue,
		rootMarginValue,

		easingMode,
		setEasingMode,
		triggerMode,
		setTriggerMode,
	} = useAnimationPanelState(value);

	return (
		<PanelBody title="WP InView" initialOpen={true}>
			<ToggleControl label={`Animation ${!enabled ? "Disabled" : "Enabled"}`} checked={enabled} onChange={(next) => onChange({ enabled: !!next })} />

			{!!enabled && (
				<>
					<SelectControl
						label="Effect"
						value={preset}
						options={PRESET_OPTIONS}
						onChange={(next) => {
							const newPreset = String(next || "move").trim() || "move";

							// No change, skip
							if (newPreset === preset) return;

							// Remove OLD preset-specific fields when changing presets
							const removeKeys = [];

							if (preset === "move") {
								removeKeys.push("direction", "distance");
							} else if (preset === "zoom") {
								removeKeys.push("zoomMode", "scaleFrom", "rubber");
							} else if (preset === "blur") {
								removeKeys.push("blurFrom");
							} else if (preset === "mask") {
								removeKeys.push("maskVariant", "maskDirection", "maskFeather", "maskInset");
							}

							// If custom, seed new preset's defaults
							if (!useGlobal) {
								const seeded = seedPresetMissingFromGlobals(newPreset, {});
								onChange({ preset: newPreset, ...seeded }, { removeKeys });
							} else {
								onChange({ preset: newPreset }, { removeKeys });
							}
						}}
					/>

					<ToggleControl title=" Cascade settings are available in the plugin settings." label="Cascade" checked={!!v.cascade} onChange={(next) => onChange({ cascade: !!next })} help="Animate inner elements in a cascade." />

					<Divider />

					<ToggleControl
						label="Global settings"
						checked={useGlobal}
						onChange={(next) => {
							const use = !!next;

							if (use) {
								onChange({ useGlobal: true }, { removeKeys: [] });
								return;
							}
							const seeded = seedPresetMissingFromGlobals(preset, v);
							onChange({ useGlobal: false, ...seeded });
						}}
						help="When off you can customize your animation."
					/>

					{isCustom && (
						<>
							<Divider />
							<ToggleControl label="Animate once" checked={typeof v.once === "boolean" ? v.once : !!defaults.once} onChange={(next) => onChange({ once: !!next })} help="Replay the animation when the block re-enters the viewport." />

							{isMove && (
								<>
									<SelectControl label="Direction" value={String(v.direction || defaults.direction || "up")} options={DIRECTION_OPTIONS} onChange={(next) => onChange({ direction: next })} />
									<RangeControl label="Distance (px)" value={Number(typeof v.distance === "number" ? v.distance : defaults.distance)} onChange={(next) => onChange({ distance: Number(next) })} min={Number(distanceMeta.min)} max={Number(distanceMeta.max)} step={Number(distanceMeta.step)} />
								</>
							)}

							{isZoom && (
								<>
									<SelectControl
										label="Zoom mode"
										value={zoomModeValue}
										options={[
											{ label: "Zoom in", value: "in" },
											{ label: "Zoom out", value: "out" },
										]}
										onChange={(next) => {
											const mode = String(next || "in").trim() || "in";

											// Keep the value within the new bounds so UI does not jump to NaN.
											const current = Number.isFinite(scaleFromValue) ? scaleFromValue : mode === "out" ? 1.15 : 0.85;
											const min = mode === "out" ? 1.01 : 0.05;
											const max = mode === "out" ? 3.0 : 0.99;
											const clamped = Math.min(max, Math.max(min, current));

											// SINGLE update -> no race/override
											onChange({ zoomMode: mode, scaleFrom: clamped });
										}}
									/>

									<RangeControl label="Scale from" value={Number.isFinite(scaleFromValue) ? scaleFromValue : zoomModeValue === "out" ? 1.15 : 0.85} onChange={(next) => onChange({ scaleFrom: Number(next) })} min={zoomScaleMin} max={zoomScaleMax} step={zoomScaleStep} />

									<ToggleControl label="Rubber" checked={!!rubberValue} onChange={(next) => onChange({ rubber: !!next })} help="Subtle overshoot on finish. Looks nice once. Looks messy everywhere." />
								</>
							)}
							{isBlur && <RangeControl label="Blur from (px)" value={Number.isFinite(blurFromValue) ? blurFromValue : 10} onChange={(next) => onChange({ blurFrom: Number(next) })} min={Number(blurMeta.min)} max={Number(blurMeta.max)} step={Number(blurMeta.step)} />}
							{isMask && (
								<>
									<SelectControl label="Mask variant" value={String(v.maskVariant ?? defaults.maskVariant ?? "wipe")} options={[{ label: "Wipe", value: "wipe" }]} onChange={(next) => onChange({ maskVariant: String(next || "wipe").trim() || "wipe" })} />

									<SelectControl
										label="Direction"
										value={String(v.maskDirection ?? defaults.maskDirection ?? "up")}
										options={[
											{ label: "Up", value: "up" },
											{ label: "Down", value: "down" },
											{ label: "Left", value: "left" },
											{ label: "Right", value: "right" },
											{ label: "Vertical", value: "vertical" },
											{ label: "Horizontal", value: "horizontal" },
										]}
										onChange={(next) => onChange({ maskDirection: String(next || "up").trim() || "up" })}
									/>

									<RangeControl label="Feather (px)" value={Number(typeof v.maskFeather === "number" ? v.maskFeather : defaults.maskFeather ?? 24)} onChange={(next) => onChange({ maskFeather: Number(next) })} min={0} max={250} step={1} />

									<RangeControl label="Inset (%)" value={Number(typeof v.maskInset === "number" ? v.maskInset : defaults.maskInset ?? 20)} onChange={(next) => onChange({ maskInset: Number(next) })} min={5} max={100} step={1} />
								</>
							)}

							<Divider />

							<RangeControl label="Opacity from" value={Number(typeof v.opacityFrom === "number" ? v.opacityFrom : defaults.opacityFrom)} onChange={(next) => onChange({ opacityFrom: Number(next) })} min={Number(opacityMeta.min)} max={Number(opacityMeta.max)} step={Number(opacityMeta.step)} />

							<RangeControl label="Duration (ms)" value={Number(typeof v.duration === "number" ? v.duration : defaults.duration)} onChange={(next) => onChange({ duration: Number(next) })} min={Number(durationMeta.min)} max={Number(durationMeta.max)} step={Number(durationMeta.step)} />

							<RangeControl label="Delay (ms)" value={Number(typeof v.delay === "number" ? v.delay : defaults.delay)} onChange={(next) => onChange({ delay: Number(next) })} min={Number(delayMeta.min)} max={Number(delayMeta.max)} step={Number(delayMeta.step)} />

							<SelectControl
								label="Easing"
								value={easingMode === "custom" ? "custom" : easingMode}
								options={[...easingList.filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
								onChange={(k) => {
									if (k === "custom") {
										setEasingMode("custom");
										if (!v.easing && defaults.easing) onChange({ easing: String(defaults.easing).trim() });
										return;
									}

									const row = easingList.find((x) => x.key === k);
									if (!row) return;

									setEasingMode(k);
									onChange({ easing: String(row.value || "").trim() });
								}}
							/>

							{easingMode === "custom" && <TextControl label="Custom easing" value={easingValue} onChange={(next) => onChange({ easing: String(next || "").trim() })} help="Only if you know what you're doing. If not, pick a preset and save your future self." />}

							<Divider />

							<SelectControl
								label="Trigger"
								value={triggerMode === "custom" ? "custom" : triggerMode}
								options={[...triggerList.filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
								onChange={(k) => {
									if (k === "custom") {
										setTriggerMode("custom");
										return;
									}

									const row = triggerList.find((x) => x.key === k);
									if (!row) return;

									setTriggerMode(k);
									onChange({ threshold: Number(row.threshold), rootMargin: String(row.rootMargin || "").trim() });
								}}
							/>

							{triggerMode === "custom" && (
								<>
									<RangeControl label="Threshold" value={Number(thresholdValue)} onChange={(next) => onChange({ threshold: Number(next) })} min={Number(thresholdMeta.min)} max={Number(thresholdMeta.max)} step={Number(thresholdMeta.step)} />

									<TextControl label="rootMargin" value={rootMarginValue} onChange={(next) => onChange({ rootMargin: String(next || "").trim() })} help={rootMarginHelp} />
								</>
							)}
						</>
					)}
				</>
			)}
		</PanelBody>
	);
}
