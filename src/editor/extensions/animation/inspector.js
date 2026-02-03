import { PanelBody, ToggleControl, SelectControl, RangeControl, TextControl } from "@wordpress/components";
import { InspectorControls } from "@wordpress/block-editor";
import { createHigherOrderComponent } from "@wordpress/compose";

const easingPresets = [
	{ label: "Smooth", value: "cubic-bezier(0.22, 1, 0.36, 1)" },
	{ label: "Standard", value: "cubic-bezier(0.4, 0, 0.2, 1)" },
	{ label: "Soft", value: "cubic-bezier(0.25, 0.1, 0.25, 1)" },
];

const triggerPresets = [
	{ label: "Early", value: "0px 0px -25% 0px" },
	{ label: "Balanced", value: "0px 0px -10% 0px" },
	{ label: "Late", value: "0px 0px 0px 0px" },
];

export function registerInspector() {
	const withInspector = createHigherOrderComponent((BlockEdit) => {
		return (props) => {
			const { attributes, setAttributes, name, isSelected } = props;
			const cfg = attributes?.sfAnim;

			if (!isSelected || !cfg) return <BlockEdit {...props} />;

			const update = (patch) => {
				setAttributes({ sfAnim: { ...cfg, ...patch } });
			};

			const globals = window?.SF_ANIM_GLOBALS?.animation?.presets?.move;
			const globalCascade = window?.SF_ANIM_GLOBALS?.animation?.cascade;

			return (
				<>
					<BlockEdit {...props} />

					<InspectorControls>
						<PanelBody title="SF Animation" initialOpen={true}>
							<ToggleControl label="Enable animation" checked={!!cfg.enabled} onChange={(v) => update({ enabled: !!v })} />

							{cfg.enabled && (
								<>
									<SelectControl label="Preset" value={cfg.preset || "move"} options={[{ label: "Move", value: "move" }]} onChange={(v) => update({ preset: v })} />

									<ToggleControl label="Use global preset settings" checked={!!cfg.useGlobal} onChange={(v) => update({ useGlobal: !!v })} />

									<ToggleControl label="Animate once" checked={!!cfg.once} onChange={(v) => update({ once: !!v })} help="If disabled, the animation can replay when the block re-enters the viewport." />

									{!cfg.useGlobal && (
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

											<RangeControl label="Distance (px)" value={Number(cfg.distance ?? 24)} min={0} max={200} step={1} onChange={(v) => update({ distance: Number(v) })} />

											<RangeControl label="Duration (ms)" value={Number(cfg.duration ?? 650)} min={100} max={5000} step={50} onChange={(v) => update({ duration: Number(v) })} />

											<RangeControl label="Delay (ms)" value={Number(cfg.delay ?? 0)} min={0} max={5000} step={50} onChange={(v) => update({ delay: Number(v) })} />

											<SelectControl label="Easing" value={cfg.easing || easingPresets[0].value} options={easingPresets} onChange={(v) => update({ easing: v })} />

											<RangeControl label="Opacity from" value={Number(cfg.opacityFrom ?? 0)} min={0} max={1} step={0.05} onChange={(v) => update({ opacityFrom: Number(v) })} />

											<SelectControl label="Trigger timing" value={cfg.rootMargin || triggerPresets[1].value} options={triggerPresets} onChange={(v) => update({ rootMargin: v })} />

											<RangeControl label="Trigger threshold" value={Number(cfg.threshold ?? 0.15)} min={0} max={1} step={0.05} onChange={(v) => update({ threshold: Number(v) })} />
										</>
									)}

									<PanelBody title="Cascade" initialOpen={false}>
										<ToggleControl label="Cascade children" checked={!!cfg.cascade} onChange={(v) => update({ cascade: !!v })} help="Adds incremental delay to child elements for list-like content." />

										{cfg.cascade && (
											<>
												<ToggleControl label="Use global cascade settings" checked={!!cfg.cascadeUseGlobal} onChange={(v) => update({ cascadeUseGlobal: !!v })} />

												{!cfg.cascadeUseGlobal && (
													<>
														<RangeControl label="Step delay (ms)" value={Number(cfg.cascadeStep ?? 120)} min={0} max={2000} step={25} onChange={(v) => update({ cascadeStep: Number(v) })} />

														<RangeControl label="Limit" value={Number(cfg.cascadeLimit ?? 12)} min={1} max={100} step={1} onChange={(v) => update({ cascadeLimit: Number(v) })} />

														<TextControl label="Child selector" value={cfg.cascadeSelector || "> *"} onChange={(v) => update({ cascadeSelector: v })} help='CSS selector relative to the block root. Default is "> *".' />
													</>
												)}
											</>
										)}
									</PanelBody>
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
