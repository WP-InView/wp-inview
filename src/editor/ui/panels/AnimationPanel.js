import { PanelBody, ToggleControl, SelectControl, RangeControl, TextControl, __experimentalDivider as Divider } from "@wordpress/components";
import { useEffect, useMemo, useState } from "@wordpress/element";

import { getPresetGlobals, seedPresetMissingFromGlobals } from "../../utils/presetValue";

const PRESET_OPTIONS = [
	{ label: "Move", value: "move" },
	{ label: "Fade", value: "fade" },
	{ label: "Zoom", value: "zoom" },
];

const DIRECTION_OPTIONS = [
	{ label: "Up", value: "up" },
	{ label: "Down", value: "down" },
	{ label: "Left", value: "left" },
	{ label: "Right", value: "right" },
];

const getUI = () => window?.WP_INVIEW_GLOBALS?.ui?.animation || {};

const isObj = (v) => v && typeof v === "object";
const pickMeta = (obj, fallback) => (isObj(obj) ? obj : fallback);

const findEasingKeyFromValue = (value, easingList) => {
	const v = String(value || "").trim();
	const hit = easingList.find((x) => x?.type === "preset" && String(x.value || "").trim() === v);
	return hit ? hit.key : "custom";
};

const findTriggerKeyFromValue = (threshold, rootMargin, triggerList) => {
	const t = Number(threshold);
	const rm = String(rootMargin || "").trim();
	const hit = triggerList.find((x) => x?.type === "preset" && Number(x.threshold) === t && String(x.rootMargin || "").trim() === rm);
	return hit ? hit.key : "custom";
};

export default function AnimationPanel({ value, onChange }) {
	const v = isObj(value) ? value : {};

	const enabled = !!v.enabled;
	const preset = String(v.preset || "move").trim() || "move";
	const useGlobal = v.useGlobal !== false;
	const isCustom = !useGlobal;
	const isMove = preset === "move";
	const isZoom = preset === "zoom";

	const ui = getUI();
	const fields = pickMeta(ui.fields, {});
	const easingList = Array.isArray(ui.easing) ? ui.easing : [];
	const triggerList = Array.isArray(ui.triggers) ? ui.triggers : [];

	const getField = (key, fallback) => pickMeta(fields?.[key], fallback);

	const durationMeta = getField("duration", { min: 100, max: 6000, step: 50 });
	const delayMeta = getField("delay", { min: 0, max: 5000, step: 50 });
	const distanceMeta = getField("distance", { min: 0, max: 200, step: 1 });
	const opacityMeta = getField("opacityFrom", { min: 0, max: 1, step: 0.05 });
	const thresholdMeta = getField("threshold", { min: 0, max: 1, step: 0.05 });
	const scaleMeta = getField("scaleFrom", { min: 0.05, max: 3, step: 0.01 });

	const rootMarginHelp = String(fields?.rootMargin?.help || 'IntersectionObserver rootMargin. Example "0px 0px -10% 0px".');

	const defaults = useMemo(() => getPresetGlobals(preset), [preset]);

	const zoomModeValue = String(v.zoomMode ?? defaults.zoomMode ?? "in").trim() || "in";
	const rubberValue = typeof v.rubber === "boolean" ? v.rubber : !!defaults.rubber;
	const scaleFromValue = Number(typeof v.scaleFrom === "number" ? v.scaleFrom : defaults.scaleFrom);

	const zoomScaleMin = zoomModeValue === "out" ? 1.01 : 0.05;
	const zoomScaleMax = zoomModeValue === "out" ? 3.0 : 0.99;
	const zoomScaleStep = Number(scaleMeta.step) || 0.01;

	const easingValue = String(v.easing ?? defaults.easing ?? "").trim();
	const thresholdValue = Number(v.threshold ?? defaults.threshold ?? 0);
	const rootMarginValue = String(v.rootMargin ?? defaults.rootMargin ?? "").trim();

	const initialEasingMode = useMemo(() => findEasingKeyFromValue(easingValue, easingList), [easingValue, easingList]);
	const initialTriggerMode = useMemo(() => findTriggerKeyFromValue(thresholdValue, rootMarginValue, triggerList), [thresholdValue, rootMarginValue, triggerList]);

	const [easingMode, setEasingMode] = useState(initialEasingMode);
	const [triggerMode, setTriggerMode] = useState(initialTriggerMode);

	useEffect(() => {
		setEasingMode(initialEasingMode);
	}, [initialEasingMode]);

	useEffect(() => {
		setTriggerMode(initialTriggerMode);
	}, [initialTriggerMode]);

	return (
		<PanelBody title="WP InView" initialOpen={true}>
			<ToggleControl label="Animation" checked={enabled} onChange={(next) => onChange({ enabled: !!next })} />

			{!!enabled && (
				<>
					<SelectControl label="Effect" value={preset} options={PRESET_OPTIONS} onChange={(next) => onChange({ preset: String(next || "move").trim() || "move" })} />

					<ToggleControl label="Cascade" checked={!!v.cascade} onChange={(next) => onChange({ cascade: !!next })} help="Staggers the animation across direct children. The container itself is not animated. Use another wrapper if you also want the parent to animate." />

					<Divider />

					<ToggleControl
						label="Use global settings"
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
						help="Global uses plugin defaults. Custom lets you override this block only."
					/>

					{isCustom && (
						<>
							<Divider />

							<ToggleControl label="Animate once" checked={typeof v.once === "boolean" ? v.once : !!defaults.once} onChange={(next) => onChange({ once: !!next })} help="If disabled, the animation can replay when the block re-enters the viewport." />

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
											onChange({ zoomMode: mode });

											// Keep the value within the new bounds so UI does not jump to NaN.
											const n = Number.isFinite(scaleFromValue) ? scaleFromValue : mode === "out" ? 1.15 : 0.85;
											const min = mode === "out" ? 1.01 : 0.05;
											const max = mode === "out" ? 3.0 : 0.99;
											const clamped = Math.min(max, Math.max(min, n));
											onChange({ scaleFrom: clamped });
										}}
									/>

									<RangeControl label="Scale from" value={Number.isFinite(scaleFromValue) ? scaleFromValue : zoomModeValue === "out" ? 1.15 : 0.85} onChange={(next) => onChange({ scaleFrom: Number(next) })} min={zoomScaleMin} max={zoomScaleMax} step={zoomScaleStep} />

									<ToggleControl label="Rubber" checked={!!rubberValue} onChange={(next) => onChange({ rubber: !!next })} help="Subtle overshoot on finish. Looks nice once. Looks messy everywhere." />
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
