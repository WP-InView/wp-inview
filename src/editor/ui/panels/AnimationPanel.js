// src/editor/ui/panels/AnimationPanel.js

import { PanelBody, ToggleControl, SelectControl, RangeControl, TextControl } from "@wordpress/components";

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

const getUiAnim = () => window?.SF_ANIM_GLOBALS?.ui?.animation || {};
const pickMeta = (obj, fallback) => (obj && typeof obj === "object" ? obj : fallback);

const getEasingKeyFromValue = (value, easingList) => {
	const v = String(value || "").trim();
	const hit = easingList.find((x) => x?.type === "preset" && String(x.value || "").trim() === v);
	return hit ? hit.key : "custom";
};

const getTriggerKeyFromValues = (threshold, rootMargin, triggerList) => {
	const t = Number(threshold);
	const rm = String(rootMargin || "").trim();
	const hit = triggerList.find((x) => x?.type === "preset" && Number(x.threshold) === t && String(x.rootMargin || "").trim() === rm);
	return hit ? hit.key : "custom";
};

export default function AnimationPanel({ value, onChange }) {
	const v = value || {};

	const enabled = !!v.enabled;
	const preset = v.preset || "move";
	const useGlobal = v.useGlobal !== false;

	const isCustom = !useGlobal;
	const isMove = preset === "move";
	const isFade = preset === "fade";

	const ui = getUiAnim();
	const fields = pickMeta(ui.fields, {});
	const easingList = Array.isArray(ui.easing) ? ui.easing : [];
	const triggerList = Array.isArray(ui.triggers) ? ui.triggers : [];

	const durationMeta = pickMeta(fields.duration, { min: 100, max: 1200, extendedMax: 5000, step: 50 });
	const delayMeta = pickMeta(fields.delay, { min: 0, max: 5000, step: 50 });
	const distanceMeta = pickMeta(fields.distance, { min: 0, max: 200, step: 1 });
	const opacityMeta = pickMeta(fields.opacityFrom, { min: 0, max: 1, step: 0.05 });
	const thresholdMeta = pickMeta(fields.threshold, { min: 0, max: 1, step: 0.05 });
	const rootMarginHelp = String(fields.rootMargin?.help || 'Example: "0px 0px -10% 0px"');

	// Local values (custom only). Defaults are safe and do not duplicate preset lists.
	const easingValue = String(v.easing || "cubic-bezier(0.22, 1, 0.36, 1)").trim();
	const easingKey = getEasingKeyFromValue(easingValue, easingList);

	const thresholdValue = Number(v.threshold ?? 0.15);
	const rootMarginValue = String(v.rootMargin ?? "0px 0px -10% 0px").trim();
	const triggerKey = getTriggerKeyFromValues(thresholdValue, rootMarginValue, triggerList);

	return (
		<PanelBody title="SF Animation" initialOpen={true}>
			<ToggleControl label="Enable animation" checked={enabled} onChange={(next) => onChange({ enabled: !!next })} />

			{!!enabled && (
				<>
					<SelectControl label="Effect" value={preset} options={PRESET_OPTIONS} onChange={(next) => onChange({ preset: next || "move" })} />

					<ToggleControl
						label="Use global defaults"
						checked={useGlobal}
						onChange={(next) => {
							const use = !!next;

							// Meta contract: parent handler removes overrides on global mode.
							if (use) {
								onChange({ useGlobal: true }, { removeKeys: [] });
								return;
							}

							onChange({ useGlobal: false });
						}}
						help="Global mode inherits settings from the plugin configuration. Custom mode allows per-block overrides."
					/>

					{isCustom && (
						<>
							<ToggleControl label="Animate once" checked={v.once !== undefined ? !!v.once : true} onChange={(next) => onChange({ once: !!next })} />

							{isMove && (
								<>
									<SelectControl label="Direction" value={v.direction || "up"} options={DIRECTION_OPTIONS} onChange={(next) => onChange({ direction: next })} />

									<RangeControl label="Distance (px)" value={typeof v.distance === "number" ? v.distance : 24} onChange={(next) => onChange({ distance: Number(next) })} min={Number(distanceMeta.min)} max={Number(distanceMeta.max)} step={Number(distanceMeta.step)} />
								</>
							)}

							{(isMove || isFade) && (
								<>
									<RangeControl label="Opacity from" value={typeof v.opacityFrom === "number" ? v.opacityFrom : 0} onChange={(next) => onChange({ opacityFrom: Number(next) })} min={Number(opacityMeta.min)} max={Number(opacityMeta.max)} step={Number(opacityMeta.step)} />

									<RangeControl label="Duration (ms)" value={typeof v.duration === "number" ? v.duration : 650} onChange={(next) => onChange({ duration: Number(next) })} min={Number(durationMeta.min)} max={Number(durationMeta.extendedMax ?? durationMeta.max)} step={Number(durationMeta.step)} />

									<RangeControl label="Delay (ms)" value={typeof v.delay === "number" ? v.delay : 0} onChange={(next) => onChange({ delay: Number(next) })} min={Number(delayMeta.min)} max={Number(delayMeta.max)} step={Number(delayMeta.step)} />

									<SelectControl
										label="Easing"
										value={easingKey === "custom" ? "custom" : easingKey}
										options={[...easingList.filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
										onChange={(k) => {
											if (k === "custom") {
												// Seed value so input is never empty.
												if (!v.easing) onChange({ easing: easingValue });
												return;
											}
											const row = easingList.find((x) => x.key === k);
											if (!row) return;
											onChange({ easing: String(row.value || "").trim() });
										}}
									/>

									{easingKey === "custom" && <TextControl label="Custom easing" value={easingValue} onChange={(next) => onChange({ easing: String(next || "").trim() })} help="Example: cubic-bezier(0.2, 0.9, 0.2, 1)" />}

									<SelectControl
										label="Trigger"
										value={triggerKey === "custom" ? "custom" : triggerKey}
										options={[...triggerList.filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
										onChange={(k) => {
											if (k === "custom") return;
											const row = triggerList.find((x) => x.key === k);
											if (!row) return;

											onChange({
												threshold: Number(row.threshold),
												rootMargin: String(row.rootMargin || "").trim(),
											});
										}}
									/>

									<RangeControl label="Threshold" value={thresholdValue} onChange={(next) => onChange({ threshold: Number(next) })} min={Number(thresholdMeta.min)} max={Number(thresholdMeta.max)} step={Number(thresholdMeta.step)} />

									<TextControl label="Root margin" value={rootMarginValue} onChange={(next) => onChange({ rootMargin: String(next || "").trim() })} help={rootMarginHelp} />
								</>
							)}
						</>
					)}
				</>
			)}
		</PanelBody>
	);
}
