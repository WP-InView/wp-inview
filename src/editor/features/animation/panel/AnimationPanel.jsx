// src/editor/features/animation/panel/AnimationPanel.jsx

import { __ } from "@wordpress/i18n";
import {
	PanelBody,
	ToggleControl,
	SelectControl,
	RangeControl,
	TextControl,
	__experimentalDivider as Divider,
} from "@wordpress/components";
import useAnimationPanelState from "./utils/useAnimationPanelState";
import { seedPresetMissingFromGlobals } from "../domain/presetValue";

// ─── Static option lists ──────────────────────────────────────────────────────

const PRESET_OPTIONS = [
	{ label: __("Move",        "wp-inview"), value: "move" },
	{ label: __("Fade",        "wp-inview"), value: "fade" },
	{ label: __("Zoom",        "wp-inview"), value: "zoom" },
	{ label: __("Blur",        "wp-inview"), value: "blur" },
	{ label: __("Mask reveal", "wp-inview"), value: "mask" },
];

const DIRECTION_OPTIONS = [
	{ label: __("Up",    "wp-inview"), value: "up"    },
	{ label: __("Down",  "wp-inview"), value: "down"  },
	{ label: __("Left",  "wp-inview"), value: "left"  },
	{ label: __("Right", "wp-inview"), value: "right" },
];

const RUBBER_OPTIONS = [
	{ label: __("Off",         "wp-inview"), value: "off"    },
	{ label: __("Soft",        "wp-inview"), value: "soft"   },
	{ label: __("Medium",      "wp-inview"), value: "medium" },
	{ label: __("Hard",        "wp-inview"), value: "hard"   },
	{ label: __("Custom\u2026","wp-inview"), value: "custom" },
];

// ─── Panel ────────────────────────────────────────────────────────────────────
//
// Rendered inside <InspectorControls group="advanced">.
//
// The "advanced" slot lives outside the tab system used by themes like Kadence.
// It maps to the "Advanced" accordion panel at the bottom of every block
// sidebar, which is stable and never duplicated.
//
// PanelBody is correct here: the "advanced" slot renders its children inside
// an existing accordion container (the "Advanced" section), so PanelBody gives
// us a clearly labelled collapsible sub-panel without double borders.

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
		rubberModeValue,
		rubberAmpValue,
		rubberModeMeta,
		rubberAmpMeta,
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

			{/* ── Enable / disable ──────────────────────────────────────── */}
			<ToggleControl
				label={!enabled
					? __("Animation Disabled", "wp-inview")
					: __("Animation Enabled",  "wp-inview")
				}
				checked={enabled}
				onChange={(next) => onChange({ enabled: !!next })}
			/>

			{!!enabled && (
				<>
					{/* ── Preset ──────────────────────────────────────────── */}
					<SelectControl
						label={__("Effect", "wp-inview")}
						value={preset}
						options={PRESET_OPTIONS}
						onChange={(next) => {
							const newPreset = String(next || "move").trim() || "move";
							if (newPreset === preset) return;

							const removeKeys = [];
							if (preset === "move") {
								removeKeys.push("direction", "distance");
							} else if (preset === "zoom") {
								removeKeys.push("zoomMode", "scaleFrom", "rubberMode", "rubberAmp", "rubber");
							} else if (preset === "blur") {
								removeKeys.push("blurFrom");
							} else if (preset === "mask") {
								removeKeys.push("maskVariant", "maskDirection", "maskFeather", "maskInset");
							}

							if (!useGlobal) {
								const seeded = seedPresetMissingFromGlobals(newPreset, {});
								onChange({ preset: newPreset, ...seeded }, { removeKeys });
							} else {
								onChange({ preset: newPreset }, { removeKeys });
							}
						}}
					/>

					{/* ── Cascade ─────────────────────────────────────────── */}
					<ToggleControl
						label={__("Cascade", "wp-inview")}
						checked={!!v.cascade}
						onChange={(next) => onChange({ cascade: !!next })}
						help={__("Animate inner elements in a cascade.", "wp-inview")}
					/>

					<Divider />

					{/* ── Use global settings ─────────────────────────────── */}
					<ToggleControl
						label={__("Global settings", "wp-inview")}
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
						help={__("When off you can customize your animation.", "wp-inview")}
					/>

					{/* ── Per-block overrides (only when useGlobal = off) ─── */}
					{isCustom && (
						<>
							<Divider />

							{/* once */}
							<ToggleControl
								label={__("Animate once", "wp-inview")}
								checked={typeof v.once === "boolean" ? v.once : !!defaults.once}
								onChange={(next) => onChange({ once: !!next })}
								help={__("Replay the animation when the block re-enters the viewport.", "wp-inview")}
							/>

							{/* ── Move ──────────────────────────────────────── */}
							{isMove && (
								<>
									<SelectControl
										label={__("Direction", "wp-inview")}
										value={String(v.direction || defaults.direction || "up")}
										options={DIRECTION_OPTIONS}
										onChange={(next) => onChange({ direction: next })}
									/>
									<RangeControl
										label={__("Distance (px)", "wp-inview")}
										value={Number(typeof v.distance === "number" ? v.distance : defaults.distance)}
										onChange={(next) => onChange({ distance: Number(next) })}
										min={Number(distanceMeta.min)}
										max={Number(distanceMeta.max)}
										step={Number(distanceMeta.step)}
									/>
								</>
							)}

							{/* ── Zoom ──────────────────────────────────────── */}
							{isZoom && (
								<>
									<SelectControl
										label={__("Zoom mode", "wp-inview")}
										value={zoomModeValue}
										options={[
											{ label: __("Zoom in",  "wp-inview"), value: "in"  },
											{ label: __("Zoom out", "wp-inview"), value: "out" },
										]}
										onChange={(next) => {
											const mode    = String(next || "in").trim() || "in";
											const current = Number.isFinite(scaleFromValue) ? scaleFromValue : mode === "out" ? 1.15 : 0.85;
											const min     = mode === "out" ? 1.01 : 0.05;
											const max     = mode === "out" ? 3.0  : 0.99;
											onChange({ zoomMode: mode, scaleFrom: Math.min(max, Math.max(min, current)) });
										}}
									/>

									<RangeControl
										label={__("Scale from", "wp-inview")}
										value={Number.isFinite(scaleFromValue) ? scaleFromValue : zoomModeValue === "out" ? 1.15 : 0.85}
										onChange={(next) => onChange({ scaleFrom: Number(next) })}
										min={zoomScaleMin}
										max={zoomScaleMax}
										step={zoomScaleStep}
									/>

									<SelectControl
										label={__("Rubber", "wp-inview")}
										help={__("Adds a small overshoot at the end.", "wp-inview")}
										value={rubberModeValue}
										options={RUBBER_OPTIONS}
										onChange={(next) => {
											const mode = String(next || "off").trim() || "off";
											onChange({ rubberMode: mode, rubber: mode !== "off" });
										}}
									/>

									{rubberModeValue === "custom" && (
										<RangeControl
											label={__("Rubber amplitude", "wp-inview")}
											help={__("How strong the overshoot is. Example: 3.5% equals 0.035.", "wp-inview")}
											value={Number.isFinite(rubberAmpValue) ? rubberAmpValue : 0.035}
											onChange={(next) => onChange({ rubberAmp: Number(next) })}
											min={Number(rubberAmpMeta?.min   ?? 0)}
											max={Number(rubberAmpMeta?.max   ?? 0.1)}
											step={Number(rubberAmpMeta?.step ?? 0.005)}
										/>
									)}
								</>
							)}

							{/* ── Blur ──────────────────────────────────────── */}
							{isBlur && (
								<RangeControl
									label={__("Blur from (px)", "wp-inview")}
									value={Number.isFinite(blurFromValue) ? blurFromValue : 10}
									onChange={(next) => onChange({ blurFrom: Number(next) })}
									min={Number(blurMeta.min)}
									max={Number(blurMeta.max)}
									step={Number(blurMeta.step)}
								/>
							)}

							{/* ── Mask ──────────────────────────────────────── */}
							{isMask && (
								<>
									<SelectControl
										label={__("Mask variant", "wp-inview")}
										value={String(v.maskVariant ?? defaults.maskVariant ?? "wipe")}
										options={[{ label: __("Wipe", "wp-inview"), value: "wipe" }]}
										onChange={(next) => onChange({ maskVariant: String(next || "wipe").trim() || "wipe" })}
									/>
									<SelectControl
										label={__("Direction", "wp-inview")}
										value={String(v.maskDirection ?? defaults.maskDirection ?? "up")}
										options={[
											{ label: __("Up",         "wp-inview"), value: "up"         },
											{ label: __("Down",       "wp-inview"), value: "down"       },
											{ label: __("Left",       "wp-inview"), value: "left"       },
											{ label: __("Right",      "wp-inview"), value: "right"      },
											{ label: __("Vertical",   "wp-inview"), value: "vertical"   },
											{ label: __("Horizontal", "wp-inview"), value: "horizontal" },
										]}
										onChange={(next) => onChange({ maskDirection: String(next || "up").trim() || "up" })}
									/>
									<RangeControl
										label={__("Feather (px)", "wp-inview")}
										value={Number(typeof v.maskFeather === "number" ? v.maskFeather : defaults.maskFeather ?? 24)}
										onChange={(next) => onChange({ maskFeather: Number(next) })}
										min={0} max={250} step={1}
									/>
									<RangeControl
										label={__("Inset (%)", "wp-inview")}
										value={Number(typeof v.maskInset === "number" ? v.maskInset : defaults.maskInset ?? 20)}
										onChange={(next) => onChange({ maskInset: Number(next) })}
										min={5} max={100} step={1}
									/>
								</>
							)}

							<Divider />

							{/* ── Timing ────────────────────────────────────── */}
							<RangeControl
								label={__("Opacity from", "wp-inview")}
								value={Number(typeof v.opacityFrom === "number" ? v.opacityFrom : defaults.opacityFrom)}
								onChange={(next) => onChange({ opacityFrom: Number(next) })}
								min={Number(opacityMeta.min)}
								max={Number(opacityMeta.max)}
								step={Number(opacityMeta.step)}
							/>
							<RangeControl
								label={__("Duration (ms)", "wp-inview")}
								value={Number(typeof v.duration === "number" ? v.duration : defaults.duration)}
								onChange={(next) => onChange({ duration: Number(next) })}
								min={Number(durationMeta.min)}
								max={Number(durationMeta.max)}
								step={Number(durationMeta.step)}
							/>
							<RangeControl
								label={__("Delay (ms)", "wp-inview")}
								value={Number(typeof v.delay === "number" ? v.delay : defaults.delay)}
								onChange={(next) => onChange({ delay: Number(next) })}
								min={Number(delayMeta.min)}
								max={Number(delayMeta.max)}
								step={Number(delayMeta.step)}
							/>

							{/* ── Easing ────────────────────────────────────── */}
							<SelectControl
								label={__("Easing", "wp-inview")}
								value={easingMode === "custom" ? "custom" : easingMode}
								options={[
									...easingList
										.filter((x) => x?.type === "preset")
										.map((x) => ({ label: x.label, value: x.key })),
									{ label: __("Custom\u2026", "wp-inview"), value: "custom" },
								]}
								onChange={(k) => {
									if (k === "custom") {
										setEasingMode("custom");
										if (!v.easing && defaults.easing) {
											onChange({ easing: String(defaults.easing).trim() });
										}
										return;
									}
									const row = easingList.find((x) => x.key === k);
									if (!row) return;
									setEasingMode(k);
									onChange({ easing: String(row.value || "").trim() });
								}}
							/>
							{easingMode === "custom" && (
								<TextControl
									label={__("Custom easing", "wp-inview")}
									value={easingValue}
									onChange={(next) => onChange({ easing: String(next || "").trim() })}
									help={__("Only if you know what you're doing. If not, pick a preset and save your future self.", "wp-inview")}
								/>
							)}

							<Divider />

							{/* ── Trigger ───────────────────────────────────── */}
							<SelectControl
								label={__("Trigger", "wp-inview")}
								value={triggerMode === "custom" ? "custom" : triggerMode}
								options={[
									...triggerList
										.filter((x) => x?.type === "preset")
										.map((x) => ({ label: x.label, value: x.key })),
									{ label: __("Custom\u2026", "wp-inview"), value: "custom" },
								]}
								onChange={(k) => {
									if (k === "custom") {
										setTriggerMode("custom");
										return;
									}
									const row = triggerList.find((x) => x.key === k);
									if (!row) return;
									setTriggerMode(k);
									onChange({
										threshold:  Number(row.threshold),
										rootMargin: String(row.rootMargin || "").trim(),
									});
								}}
							/>
							{triggerMode === "custom" && (
								<>
									<RangeControl
										label={__("Threshold", "wp-inview")}
										value={Number(thresholdValue)}
										onChange={(next) => onChange({ threshold: Number(next) })}
										min={Number(thresholdMeta.min)}
										max={Number(thresholdMeta.max)}
										step={Number(thresholdMeta.step)}
									/>
									<TextControl
										label={__("Root margin", "wp-inview")}
										value={rootMarginValue}
										onChange={(next) => onChange({ rootMargin: String(next || "").trim() })}
										help={rootMarginHelp}
									/>
								</>
							)}
						</>
					)}
				</>
			)}
		</PanelBody>
	);
}
