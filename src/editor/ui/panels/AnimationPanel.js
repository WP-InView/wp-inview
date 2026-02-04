import { PanelBody, ToggleControl, SelectControl, RangeControl, TextControl, __experimentalDivider as Divider } from "@wordpress/components";

import { getPresetDefaults } from "../../utils/presetValue";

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

const getUI = () => window?.SF_ANIM_GLOBALS?.ui?.animation || {};

const isObj = (v) => v && typeof v === "object";
const pickMeta = (obj, fallback) => (isObj(obj) ? obj : fallback);

const findEasingKey = (value, easingList) => {
	const v = String(value || "").trim();
	const hit = easingList.find((x) => x?.type === "preset" && String(x.value || "").trim() === v);
	return hit ? hit.key : "custom";
};

const findTriggerKey = (threshold, rootMargin, triggerList) => {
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

	const ui = getUI();
	const fields = pickMeta(ui.fields, {});
	const easingList = Array.isArray(ui.easing) ? ui.easing : [];
	const triggerList = Array.isArray(ui.triggers) ? ui.triggers : [];

	const durationMeta = pickMeta(fields.duration, { min: 100, max: 1200, extendedMax: 5000, step: 50 });
	const delayMeta = pickMeta(fields.delay, { min: 0, max: 5000, step: 50 });
	const distanceMeta = pickMeta(fields.distance, { min: 0, max: 200, step: 1 });
	const opacityMeta = pickMeta(fields.opacityFrom, { min: 0, max: 1, step: 0.05 });
	const thresholdMeta = pickMeta(fields.threshold, { min: 0, max: 1, step: 0.05 });
	const rootMarginHelp = String(fields.rootMargin?.help || 'IntersectionObserver rootMargin. Example: "0px 0px -10% 0px".');

	const defaults = getPresetDefaults(preset);

	// Custom-only values. Defaults used only for UI safety.
	const easingValue = String(v.easing ?? defaults.easing ?? "").trim();
	const easingKey = findEasingKey(easingValue, easingList);

	const thresholdValue = Number(v.threshold ?? defaults.threshold ?? 0);
	const rootMarginValue = String(v.rootMargin ?? defaults.rootMargin ?? "").trim();
	const triggerKey = findTriggerKey(thresholdValue, rootMarginValue, triggerList);

	return (
		<PanelBody title="SF Animation" initialOpen={true}>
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
							onChange({ useGlobal: false });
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

							<Divider />

							<RangeControl label="Opacity from" value={Number(typeof v.opacityFrom === "number" ? v.opacityFrom : defaults.opacityFrom)} onChange={(next) => onChange({ opacityFrom: Number(next) })} min={Number(opacityMeta.min)} max={Number(opacityMeta.max)} step={Number(opacityMeta.step)} />

							<RangeControl label="Duration (ms)" value={Number(typeof v.duration === "number" ? v.duration : defaults.duration)} onChange={(next) => onChange({ duration: Number(next) })} min={Number(durationMeta.min)} max={Number(durationMeta.extendedMax ?? durationMeta.max)} step={Number(durationMeta.step)} />

							<RangeControl label="Delay (ms)" value={Number(typeof v.delay === "number" ? v.delay : defaults.delay)} onChange={(next) => onChange({ delay: Number(next) })} min={Number(delayMeta.min)} max={Number(delayMeta.max)} step={Number(delayMeta.step)} />

							<SelectControl
								label="Easing"
								value={easingKey === "custom" ? "custom" : easingKey}
								options={[...easingList.filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
								onChange={(k) => {
									if (k === "custom") {
										// Seed once to avoid empty input.
										if (!v.easing && defaults.easing) onChange({ easing: String(defaults.easing).trim() });
										return;
									}
									const row = easingList.find((x) => x.key === k);
									if (!row) return;
									onChange({ easing: String(row.value || "").trim() });
								}}
							/>

							{easingKey === "custom" && <TextControl label="Custom easing" value={easingValue} onChange={(next) => onChange({ easing: String(next || "").trim() })} help="Example: cubic-bezier(0.2, 0.9, 0.2, 1)" />}

							<Divider />

							<SelectControl
								label="Trigger"
								value={triggerKey === "custom" ? "custom" : triggerKey}
								options={[...triggerList.filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
								onChange={(k) => {
									if (k === "custom") return;
									const row = triggerList.find((x) => x.key === k);
									if (!row) return;
									onChange({ threshold: Number(row.threshold), rootMargin: String(row.rootMargin || "").trim() });
								}}
							/>

							<RangeControl label="Threshold" value={thresholdValue} onChange={(next) => onChange({ threshold: Number(next) })} min={Number(thresholdMeta.min)} max={Number(thresholdMeta.max)} step={Number(thresholdMeta.step)} />

							<TextControl label="Root margin" value={rootMarginValue} onChange={(next) => onChange({ rootMargin: String(next || "").trim() })} help={rootMarginHelp} />
						</>
					)}
				</>
			)}
		</PanelBody>
	);
}
