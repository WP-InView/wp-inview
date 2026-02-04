import { PanelBody, ToggleControl, SelectControl, RangeControl, TextControl, __experimentalDivider as Divider } from "@wordpress/components";
import { InspectorControls } from "@wordpress/block-editor";
import { createHigherOrderComponent } from "@wordpress/compose";
import { ANIM_OVERRIDE_KEYS } from "./constants";
import { resolvePresetField, getPresetGlobals, getPresetDefaults } from "../../utils/presetValue";

const PRESET_OPTIONS = [
	{ label: "Move", value: "move" },
	{ label: "Fade", value: "fade" },
];

const getUI = () => window?.SF_ANIM_GLOBALS?.ui?.animation || {};

const pick = (v, fallback) => (v === undefined || v === null ? fallback : v);

const findEasingKey = (easingValue, easingList) => {
	const v = String(easingValue || "").trim();
	const hit = easingList.find((x) => x?.type === "preset" && String(x.value || "").trim() === v);
	return hit ? hit.key : "custom";
};

const findTriggerKey = (threshold, rootMargin, triggerList) => {
	const t = Number(threshold);
	const rm = String(rootMargin || "").trim();
	const hit = triggerList.find((x) => x?.type === "preset" && Number(x.threshold) === t && String(x.rootMargin || "").trim() === rm);
	return hit ? hit.key : "custom";
};

export function registerInspector() {
	const withInspector = createHigherOrderComponent((BlockEdit) => {
		return (props) => {
			const { attributes, setAttributes, isSelected } = props;
			const cfg = attributes?.sfAnim;

			if (!isSelected || !cfg) return <BlockEdit {...props} />;

			const ui = getUI();
			const fields = ui.fields || {};
			const easingList = Array.isArray(ui.easing) ? ui.easing : [];
			const triggerList = Array.isArray(ui.triggers) ? ui.triggers : [];

			const update = (patch, removeKeys = []) => {
				const next = { ...cfg, ...patch };
				for (const k of removeKeys) delete next[k];
				setAttributes({ sfAnim: next });
			};

			const preset = (cfg.preset || "move").trim();
			const isMove = preset === "move";
			const useGlobal = cfg.useGlobal !== false;

			const durationMeta = fields.duration || { min: 100, max: 1200, extendedMax: 5000, step: 50 };
			const delayMeta = fields.delay || { min: 0, max: 5000, step: 50 };
			const distanceMeta = fields.distance || { min: 0, max: 200, step: 1 };
			const opacityMeta = fields.opacityFrom || { min: 0, max: 1, step: 0.05 };
			const thresholdMeta = fields.threshold || { min: 0, max: 1, step: 0.05 };
			const rootMarginHelp = fields.rootMargin?.help || 'IntersectionObserver rootMargin. Example: "0px 0px -10% 0px".';

			const eff = (field) =>
				resolvePresetField({
					cfg,
					useGlobal,
					presetKey: preset,
					field,
				});

			// Defaults used only for seeding custom inputs.
			const defaultsPreset = getPresetDefaults(preset);

			const resolvedOnce = Boolean(eff("once"));

			const easingValue = String(eff("easing") || "").trim();
			const easingKey = findEasingKey(easingValue, easingList);

			const thresholdValue = Number(eff("threshold"));
			const rootMarginValue = String(eff("rootMargin") || "").trim();
			const triggerKey = findTriggerKey(thresholdValue, rootMarginValue, triggerList);

			// Seed custom overrides from "effective global preset" (defaults merged with saved).
			// This avoids drift and avoids hardcoding.
			const applyGlobalsToCustom = (nextPreset = preset) => {
				const g = getPresetGlobals(nextPreset);
				if (!g) return;

				const patch = {
					opacityFrom: pick(g.opacityFrom, cfg.opacityFrom),
					duration: pick(g.duration, cfg.duration),
					delay: pick(g.delay, cfg.delay),
					easing: pick(g.easing, cfg.easing),
					threshold: pick(g.threshold, cfg.threshold),
					rootMargin: pick(g.rootMargin, cfg.rootMargin),
					once: typeof g.once === "boolean" ? g.once : resolvedOnce,
				};

				if (nextPreset === "move") {
					patch.direction = pick(g.direction, cfg.direction);
					patch.distance = pick(g.distance, cfg.distance);
				}

				update(patch);
			};

			const onChangePreset = (v) => {
				const nextPreset = (v || "move").trim();
				update({ preset: nextPreset });

				// If in custom mode, re-seed from globals for the new preset.
				if (cfg.useGlobal === false) {
					applyGlobalsToCustom(nextPreset);
				}
			};

			const onToggleUseGlobal = (v) => {
				const next = !!v;

				// Switching custom -> global: remove all per-block overrides.
				if (next) {
					update({ useGlobal: true }, ANIM_OVERRIDE_KEYS);
					return;
				}

				// Switching global -> custom: seed custom values from effective globals.
				update({ useGlobal: false });
				applyGlobalsToCustom(preset);
			};

			const applyTriggerPreset = (key) => {
				if (key === "custom") return;
				const row = triggerList.find((x) => x.key === key);
				if (!row) return;
				update({ threshold: Number(row.threshold), rootMargin: String(row.rootMargin || "").trim() });
			};

			return (
				<>
					<BlockEdit {...props} />

					<InspectorControls>
						<PanelBody title="Animation" initialOpen={true}>
							<SelectControl label="Preset" value={preset} options={PRESET_OPTIONS} onChange={onChangePreset} />

							<ToggleControl label="Use global settings" checked={useGlobal} onChange={onToggleUseGlobal} help="Global uses plugin settings. Custom allows per-block overrides." />

							{cfg.useGlobal === false && (
								<>
									<Divider />

									<ToggleControl label="Animate once" checked={resolvedOnce} onChange={(v) => update({ once: !!v })} help="If disabled, the animation can replay when the block re-enters the viewport." />

									{isMove && (
										<>
											<SelectControl
												label="Direction"
												value={String(eff("direction") || "up")}
												options={[
													{ label: "Up", value: "up" },
													{ label: "Down", value: "down" },
													{ label: "Left", value: "left" },
													{ label: "Right", value: "right" },
												]}
												onChange={(v) => update({ direction: v })}
											/>

											<RangeControl label="Distance (px)" value={Number(eff("distance"))} min={distanceMeta.min} max={distanceMeta.max} step={distanceMeta.step} onChange={(v) => update({ distance: Number(v) })} />
										</>
									)}

									<Divider />

									<RangeControl label="Duration (ms)" value={Number(eff("duration"))} min={durationMeta.min} max={durationMeta.extendedMax} step={durationMeta.step} onChange={(v) => update({ duration: Number(v) })} />

									<RangeControl label="Delay (ms)" value={Number(eff("delay"))} min={delayMeta.min} max={delayMeta.max} step={delayMeta.step} onChange={(v) => update({ delay: Number(v) })} />

									<SelectControl
										label="Easing"
										value={easingKey === "custom" ? "custom" : easingKey}
										options={[...easingList.filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
										onChange={(k) => {
											if (k === "custom") {
												// Seed once to avoid empty input; use defaults (single source of truth).
												if (!cfg.easing) {
													const seed = String(defaultsPreset?.easing || easingValue || "").trim();
													if (seed) update({ easing: seed });
												}
												return;
											}
											const row = easingList.find((x) => x.key === k);
											if (!row) return;
											update({ easing: String(row.value || "").trim() });
										}}
									/>

									{easingKey === "custom" && <TextControl label="Custom easing" value={easingValue} onChange={(v) => update({ easing: String(v || "").trim() })} help="Example: cubic-bezier(0.2, 0.9, 0.2, 1)" />}

									<Divider />

									<SelectControl
										label="Trigger"
										value={triggerKey === "custom" ? "custom" : triggerKey}
										options={[...triggerList.filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
										onChange={(k) => {
											if (k === "custom") return;
											applyTriggerPreset(k);
										}}
									/>

									<RangeControl label="Threshold" value={thresholdValue} min={thresholdMeta.min} max={thresholdMeta.max} step={thresholdMeta.step} onChange={(v) => update({ threshold: Number(v) })} />

									<TextControl label="Root margin" value={rootMarginValue} onChange={(v) => update({ rootMargin: String(v || "").trim() })} help={rootMarginHelp} />

									<RangeControl label="Opacity from" value={Number(eff("opacityFrom"))} min={opacityMeta.min} max={opacityMeta.max} step={opacityMeta.step} onChange={(v) => update({ opacityFrom: Number(v) })} />
								</>
							)}
						</PanelBody>

						<PanelBody title="Cascade" initialOpen={false}>
							<ToggleControl label="Cascade children" checked={!!cfg.cascade} onChange={(v) => update({ cascade: !!v })} help="Adds incremental delay to child elements for list-like content." />

							{cfg.cascade && (
								<>
									<ToggleControl label="Use global cascade settings" checked={cfg.cascadeUseGlobal !== false} onChange={(v) => update({ cascadeUseGlobal: !!v })} />

									{cfg.cascadeUseGlobal === false && (
										<>
											<RangeControl label="Step delay (ms)" value={Number(cfg.cascadeStep ?? 100)} min={0} max={2000} step={20} onChange={(v) => update({ cascadeStep: Number(v) })} />

											<RangeControl label="Limit" value={Number(cfg.cascadeLimit ?? 12)} min={1} max={100} step={1} onChange={(v) => update({ cascadeLimit: Number(v) })} />

											<TextControl label="Child selector" value={cfg.cascadeSelector || "> *"} onChange={(v) => update({ cascadeSelector: v })} help='CSS selector relative to the block root. Default is "> *".' />
										</>
									)}
								</>
							)}
						</PanelBody>
					</InspectorControls>
				</>
			);
		};
	}, "withSFAnimInspector");

	wp.hooks.addFilter("editor.BlockEdit", "sf-anim/animation/inspector", withInspector);
}
