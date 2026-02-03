import { PanelBody, ToggleControl, SelectControl, RangeControl, TextControl, __experimentalDivider as Divider } from "@wordpress/components";
import { InspectorControls } from "@wordpress/block-editor";
import { createHigherOrderComponent } from "@wordpress/compose";

const PRESET_OPTIONS = [
	{ label: "Move", value: "move" },
	{ label: "Fade", value: "fade" },
];

const getUI = () => window?.SF_ANIM_GLOBALS?.ui?.animation || {};
const getGlobalPreset = (preset) => {
	const p = window?.SF_ANIM_GLOBALS?.animation?.presets?.[preset];
	return p && typeof p === "object" ? p : null;
};

const pick = (v, fallback) => (v === undefined || v === null ? fallback : v);

const findEasingKey = (easingValue, easingList) => {
	const v = String(easingValue || "").trim();
	const hit = easingList.find((x) => x.type === "preset" && String(x.value).trim() === v);
	return hit ? hit.key : "custom";
};

const findTriggerKey = (threshold, rootMargin, triggerList) => {
	const t = Number(threshold);
	const rm = String(rootMargin || "").trim();
	const hit = triggerList.find((x) => x.type === "preset" && Number(x.threshold) === t && String(x.rootMargin).trim() === rm);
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

			const preset = cfg.preset || "move";
			const isMove = preset === "move";

			const globalPreset = getGlobalPreset(preset);

			const resolvedOnce = (() => {
				if (typeof cfg.once === "boolean") return cfg.once;
				if (globalPreset && typeof globalPreset.once === "boolean") return globalPreset.once;
				return true;
			})();

			const durationMeta = fields.duration || { min: 100, max: 1200, extendedMax: 5000, step: 50 };
			const delayMeta = fields.delay || { min: 0, max: 5000, step: 50 };
			const distanceMeta = fields.distance || { min: 0, max: 200, step: 1 };
			const opacityMeta = fields.opacityFrom || { min: 0, max: 1, step: 0.05 };
			const thresholdMeta = fields.threshold || { min: 0, max: 1, step: 0.05 };

			const easingValue = String(cfg.easing ?? globalPreset?.easing ?? "cubic-bezier(0.22, 1, 0.36, 1)").trim();
			const easingKey = findEasingKey(easingValue, easingList);

			const thresholdValue = Number(cfg.threshold ?? globalPreset?.threshold ?? 0.15);
			const rootMarginValue = String(cfg.rootMargin ?? globalPreset?.rootMargin ?? "0px 0px -10% 0px").trim();
			const triggerKey = findTriggerKey(thresholdValue, rootMarginValue, triggerList);

			const applyGlobalsToCustom = (nextPreset = preset) => {
				const g = getGlobalPreset(nextPreset);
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
				const nextPreset = v || "move";
				update({ preset: nextPreset });

				if (cfg.useGlobal === false) {
					applyGlobalsToCustom(nextPreset);
				}
			};

			const onToggleUseGlobal = (v) => {
				const next = !!v;

				// Switching custom -> global: remove all per-block overrides.
				if (next) {
					update({ useGlobal: true }, ["once", "direction", "distance", "opacityFrom", "duration", "delay", "easing", "threshold", "rootMargin"]);
					return;
				}

				// Switching global -> custom: seed custom values from globals.
				update({ useGlobal: false });
				applyGlobalsToCustom(preset);
			};

			const applyTriggerPreset = (key) => {
				if (key === "custom") return;
				const row = triggerList.find((x) => x.key === key);
				if (!row) return;
				update({ threshold: Number(row.threshold), rootMargin: String(row.rootMargin) });
			};

			return (
				<>
					<BlockEdit {...props} />

					<InspectorControls>
						<PanelBody title="Animation" initialOpen={true}>
							<ToggleControl label="Enable animation" checked={!!cfg.enabled} onChange={(v) => update({ enabled: !!v })} />

							{cfg.enabled && (
								<>
									<SelectControl label="Preset" value={preset} options={PRESET_OPTIONS} onChange={onChangePreset} />

									<ToggleControl label="Use global preset settings" checked={cfg.useGlobal !== false} onChange={onToggleUseGlobal} help="When enabled, this block inherits global settings. Use Custom mode to override per-block." />

									{cfg.useGlobal === false && (
										<>
											<Divider />

											<ToggleControl label="Animate once" checked={resolvedOnce} onChange={(v) => update({ once: !!v })} help="If disabled, the animation can replay when the block re-enters the viewport." />

											{isMove && (
												<>
													<SelectControl
														label="Direction"
														value={cfg.direction || "up"}
														options={[
															{ label: "Up", value: "up" },
															{ label: "Down", value: "down" },
															{ label: "Left", value: "left" },
															{ label: "Right", value: "right" },
														]}
														onChange={(v) => update({ direction: v })}
													/>

													<RangeControl label="Distance (px)" value={Number(cfg.distance ?? globalPreset?.distance ?? 24)} min={distanceMeta.min} max={distanceMeta.max} step={distanceMeta.step} onChange={(v) => update({ distance: Number(v) })} />
												</>
											)}

											<Divider />

											<RangeControl label="Duration (ms)" value={Number(cfg.duration ?? globalPreset?.duration ?? 650)} min={durationMeta.min} max={durationMeta.extendedMax} step={durationMeta.step} onChange={(v) => update({ duration: Number(v) })} />

											<RangeControl label="Delay (ms)" value={Number(cfg.delay ?? globalPreset?.delay ?? 0)} min={delayMeta.min} max={delayMeta.max} step={delayMeta.step} onChange={(v) => update({ delay: Number(v) })} />

											<SelectControl
												label="Easing"
												value={easingKey === "custom" ? "custom" : easingKey}
												options={[...easingList.filter((x) => x.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
												onChange={(k) => {
													if (k === "custom") {
														// keep current string, just show custom input
														if (!cfg.easing) update({ easing: easingValue });
														return;
													}
													const row = easingList.find((x) => x.key === k);
													if (!row) return;
													update({ easing: String(row.value) });
												}}
											/>

											{easingKey === "custom" && <TextControl label="Custom easing" value={easingValue} onChange={(v) => update({ easing: String(v || "").trim() })} help="Example: cubic-bezier(0.2, 0.9, 0.2, 1)" />}

											<Divider />

											<SelectControl
												label="Trigger"
												value={triggerKey === "custom" ? "custom" : triggerKey}
												options={[...triggerList.filter((x) => x.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: "Custom…", value: "custom" }]}
												onChange={(k) => {
													if (k === "custom") return;
													applyTriggerPreset(k);
												}}
											/>

											<RangeControl label="Threshold" value={thresholdValue} min={thresholdMeta.min} max={thresholdMeta.max} step={thresholdMeta.step} onChange={(v) => update({ threshold: Number(v) })} />

											<TextControl label="Root margin" value={rootMarginValue} onChange={(v) => update({ rootMargin: String(v || "").trim() })} help={fields.rootMargin?.help || 'Example: "0px 0px -10% 0px"'} />

											<RangeControl label="Opacity from" value={Number(cfg.opacityFrom ?? globalPreset?.opacityFrom ?? 0)} min={opacityMeta.min} max={opacityMeta.max} step={opacityMeta.step} onChange={(v) => update({ opacityFrom: Number(v) })} />
										</>
									)}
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
											<RangeControl label="Step delay (ms)" value={Number(cfg.cascadeStep ?? 120)} min={0} max={2000} step={25} onChange={(v) => update({ cascadeStep: Number(v) })} />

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
