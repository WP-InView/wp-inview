import { useId, useState, useEffect, useRef } from "@wordpress/element";
import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import { __experimentalDivider as Divider } from "@wordpress/components";
import useAnimationPanelState from "./utils/useAnimationPanelState";
import { seedPresetMissingFromGlobals } from "../domain/presetValue";

const DOCS_NESTED_CASCADE = "https://wpinview.com/docs/";

const PRESET_KEYS = {
	move: ["direction", "distance"],
	zoom: ["zoomMode", "scaleFrom", "rubberMode", "rubberAmp", "rubber"],
	blur: ["blurFrom"],
	mask: ["maskVariant", "maskDirection", "maskFeather", "maskInset"],
	fade: [],
};

// Build a clean snapshot of current values — everything except _cache itself.
const buildSnapshot = (v) => {
	const snap = { ...v };
	delete snap._cache;
	delete snap.useGlobal;
	return snap;
};

// Merge _cache update into a patch without touching other keys.
const withCacheUpdate = (v, presetKey, snapshot) => {
	const cache = v._cache ? { ...v._cache } : {};
	cache[presetKey] = snapshot;
	return { _cache: cache };
};

// Chip — single selectable pill

function Chip({ label, active, onClick }) {
	return (
		<button type="button" className={"iv-chip" + (active ? " iv-chip--active" : "")} onClick={onClick} aria-pressed={active}>
			{label}
		</button>
	);
}

// ChipGroup — label + row of chips

function ChipGroup({ label, options, value, onChange, help }) {
	return (
		<div className="iv-field">
			{label && <div className="iv-field__label">{label}</div>}
			<div className="iv-chips">
				{options.map((opt) => (
					<Chip key={opt.value} label={opt.label} active={value === opt.value} onClick={() => onChange(opt.value)} />
				))}
			</div>
			{help && <div className="iv-field__help">{help}</div>}
		</div>
	);
}

// NumInput — plain number input with optional unit suffix
//
// Uses a local `draft` string so the user can freely edit the field
// (clear it, type mid-number, etc.) without React immediately fighting
// the controlled value.  The parent only receives a committed number on
// blur or Enter — never during mid-edit.

function NumInput({ label, value, onChange, min, max, step = 1, unit, help }) {
	// `draft` is the raw string shown in the input while the user is typing.
	// It is initialised from `value` and re-synced whenever `value` changes
	// from the outside (e.g. preset switch, undo), but ONLY when the input
	// is not currently focused — so we never interrupt the user mid-edit.
	const [draft, setDraft] = useState(value != null ? String(value) : "");
	const focused = useRef(false);

	useEffect(() => {
		if (!focused.current) {
			setDraft(value != null ? String(value) : "");
		}
	}, [value]);

	const commit = (raw) => {
		if (raw === "" || raw === "-") return;
		const n = parseFloat(raw);
		if (!Number.isFinite(n)) {
			// Revert draft to last good value on garbage input
			setDraft(value != null ? String(value) : "");
			return;
		}
		const clamped = min != null && max != null ? Math.min(max, Math.max(min, n)) : min != null ? Math.max(min, n) : max != null ? Math.min(max, n) : n;
		setDraft(String(clamped));
		onChange(clamped);
	};

	return (
		<div className="iv-field">
			{label && <div className="iv-field__label">{label}</div>}
			<div className="iv-num">
				<input
					type="number"
					className="iv-num__input"
					value={draft}
					min={min}
					max={max}
					step={step}
					onChange={(e) => setDraft(e.target.value)}
					onFocus={() => {
						focused.current = true;
					}}
					onBlur={(e) => {
						focused.current = false;
						commit(e.target.value);
					}}
					onKeyDown={(e) => {
						if (e.key === "Enter") commit(e.target.value);
					}}
					onKeyUp={(e) => {
						if (e.key === "ArrowUp" || e.key === "ArrowDown") commit(e.target.value);
					}}
				/>
				{unit && <span className="iv-num__unit">{unit}</span>}
			</div>
			{help && <div className="iv-field__help">{help}</div>}
		</div>
	);
}

// TxtInput — plain text input

function TxtInput({ label, value, onChange, placeholder, help }) {
	return (
		<div className="iv-field">
			{label && <div className="iv-field__label">{label}</div>}
			<input type="text" className="iv-txt" value={value ?? ""} placeholder={placeholder} onChange={(e) => onChange(e.target.value)} />
			{help && <div className="iv-field__help">{help}</div>}
		</div>
	);
}

// IvToggle — full-row clickable toggle
//
// Uses useId() for a stable, unique id — Math.random() was used previously,
// which breaks React's reconciliation and produces a new htmlFor on every
// render, making the label/input association unreliable (a11y issue).

function IvToggle({ label, checked, onChange, help }) {
	const id = useId();
	return (
		<label className="iv-toggle" htmlFor={id}>
			<span className={"iv-toggle__track" + (checked ? " iv-toggle__track--on" : "")}>
				<input id={id} type="checkbox" className="iv-toggle__input" checked={!!checked} onChange={(e) => onChange(e.target.checked)} />
				<span className="iv-toggle__thumb" />
			</span>
			<span className="iv-toggle__text">
				<span className="iv-toggle__label">{label}</span>
				{help && <span className="iv-toggle__help">{help}</span>}
			</span>
		</label>
	);
}

// Static option lists — defined at module level to avoid re-creating on render.
// All strings wrapped in __() for i18n.

const PRESET_OPTIONS = [
	{ label: __("Move", "wp-inview"), value: "move" },
	{ label: __("Fade", "wp-inview"), value: "fade" },
	{ label: __("Zoom", "wp-inview"), value: "zoom" },
	{ label: __("Blur", "wp-inview"), value: "blur" },
	{ label: __("Mask", "wp-inview"), value: "mask" },
];

const DIRECTION_OPTIONS = [
	{ label: __("Up", "wp-inview"), value: "up" },
	{ label: __("Down", "wp-inview"), value: "down" },
	{ label: __("Left", "wp-inview"), value: "left" },
	{ label: __("Right", "wp-inview"), value: "right" },
];

const ZOOM_MODE_OPTIONS = [
	{ label: __("Zoom In", "wp-inview"), value: "in" },
	{ label: __("Zoom Out", "wp-inview"), value: "out" },
];

const RUBBER_OPTIONS = [
	{ label: __("Off", "wp-inview"), value: "off" },
	{ label: __("Soft", "wp-inview"), value: "soft" },
	{ label: __("Medium", "wp-inview"), value: "medium" },
	{ label: __("Hard", "wp-inview"), value: "hard" },
	{ label: __("Custom…", "wp-inview"), value: "custom" },
];

const MASK_DIR_OPTIONS = [
	{ label: __("Up", "wp-inview"), value: "up" },
	{ label: __("Down", "wp-inview"), value: "down" },
	{ label: __("Left", "wp-inview"), value: "left" },
	{ label: __("Right", "wp-inview"), value: "right" },
	{ label: __("Horizontal", "wp-inview"), value: "horizontal" },
	{ label: __("Vertical", "wp-inview"), value: "vertical" },
];

// GloballyDisabledNotice — shown when the plugin-level "Enable animations"
// master switch is OFF in Settings → WP InView → Animation.
// Renders regardless of whether this specific block has animation enabled,
// because even if it does, nothing will animate on the frontend.

function getSettingsUrl() {
	try {
		return window.WP_INVIEW_GLOBALS?.settingsUrl ?? null;
	} catch (_) {
		return null;
	}
}

function isAnimationGloballyEnabled() {
	try {
		return window.WP_INVIEW_GLOBALS?.animation?.settings?.enabled !== false;
	} catch (_) {
		return true; // assume enabled if globals unavailable
	}
}

function GloballyDisabledNotice() {
	const settingsUrl = getSettingsUrl();

	return (
		<div className="iv-global-disabled-notice">
			<div className="iv-global-disabled-notice__icon" aria-hidden="true">
				⚠
			</div>
			<div className="iv-global-disabled-notice__body">
				<strong className="iv-global-disabled-notice__title">{__("Animations are disabled", "wp-inview")}</strong>
				<p className="iv-global-disabled-notice__text">{__("The master switch in WP InView settings is turned off. All animations are suppressed site-wide regardless of per-block settings.", "wp-inview")}</p>
				{settingsUrl && (
					<a href={settingsUrl} rel="noreferrer" className="iv-global-disabled-notice__link">
						{__("Enable animations in Settings →", "wp-inview")}
					</a>
				)}
			</div>
		</div>
	);
}

// NestedCascadeNotice — shown when this block is inside another cascade-enabled block.

function NestedCascadeNotice() {
	return (
		//<div className="iv-notice iv-notice--warning">
		//	<strong>{__("Nested cascade detected.", "wp-inview")}</strong> {__("This may cause timing conflicts.", "wp-inview")}{" "}
		//	<a href={DOCS_NESTED_CASCADE} target="_blank" rel="noreferrer">
		//		{__("Learn how to set it up correctly →", "wp-inview")}
		//	</a>
		//</div>
		<span></span>
	);
}

// AnimationPanel

export default function AnimationPanel({ value, onChange, clientId, hideEnableToggle = false }) {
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

	// Detect if any ancestor block has cascade enabled.
	const isInsideCascade = useSelect(
		(select) => {
			if (!clientId) return false;
			try {
				const { getBlockParents, getBlockAttributes } = select("core/block-editor");
				const parents = getBlockParents(clientId, true);
				return parents.some((id) => !!getBlockAttributes(id)?.wpInView?.cascade);
			} catch (_) {
				return false;
			}
		},
		[clientId],
	);

	// Easing chip options — built from schema, custom appended
	const easingChipOptions = [...(easingList ?? []).filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: __("Custom…", "wp-inview"), value: "custom" }];

	// Trigger chip options — built from schema
	const triggerChipOptions = [...(triggerList ?? []).filter((x) => x?.type === "preset").map((x) => ({ label: x.label, value: x.key })), { label: __("Custom…", "wp-inview"), value: "custom" }];

	return (
		<div className="wp-inview-panel">
			<div className="wp-inview-panel__header">
				<span className="wp-inview-panel__title">WP InView</span>
			</div>

			<div className="wp-inview-panel__body">
				{/* ── Global animations disabled warning ── */}
				{!isAnimationGloballyEnabled() && <GloballyDisabledNotice />}

				{/* Enable / disable — hidden in popup mode (toggle lives in float header) */}
				{!hideEnableToggle && <IvToggle label={enabled ? __("Animation Enabled", "wp-inview") : __("Animation Disabled", "wp-inview")} checked={enabled} onChange={(next) => onChange({ enabled: !!next })} />}

				{!!enabled && (
					<>
						{/* ── Effect (preset) ── */}
						<ChipGroup
							label={__("Effect", "wp-inview")}
							options={PRESET_OPTIONS}
							value={preset}
							onChange={(next) => {
								if (next === preset) return;

								// Snapshot current state before leaving this preset.
								const cacheUpdate = withCacheUpdate(v, preset, buildSnapshot(v));

								// Restore from cache if available, otherwise seed from globals.
								const cached = v._cache?.[next];
								const restored = cached ? { ...cached } : seedPresetMissingFromGlobals(next, {});

								onChange({ preset: next, ...cacheUpdate, ...restored }, { removeKeys: PRESET_KEYS[preset] ?? [] });
							}}
						/>

						{/* ── Cascade ── */}
						<IvToggle label={__("Cascade", "wp-inview")} checked={!!v.cascade} onChange={(next) => onChange({ cascade: !!next })} help={__("Animate inner elements in a cascade.", "wp-inview")} />

						{/* ── Nested cascade warning ── */}
						{!!v.cascade && isInsideCascade && <NestedCascadeNotice />}

						<Divider />

						{/* ── Global settings toggle ── */}
						<IvToggle
							label={__("Global settings", "wp-inview")}
							checked={useGlobal}
							onChange={(next) => {
								if (next) {
									// Switching to global — snapshot current custom state before leaving.
									onChange({ useGlobal: true, ...withCacheUpdate(v, preset, buildSnapshot(v)) });
									return;
								}
								// Switching to custom — restore from cache if available, otherwise seed from globals.
								const cached = v._cache?.[preset];
								const restored = cached ? { ...cached } : seedPresetMissingFromGlobals(preset, {});
								onChange({ useGlobal: false, ...restored });
							}}
							help={__("When off you can customize your animation.", "wp-inview")}
						/>

						{/* ── Per-block overrides (custom mode) ── */}
						{isCustom && (
							<>
								<Divider />

								<IvToggle label={__("Animate once", "wp-inview")} checked={typeof v.once === "boolean" ? v.once : !!defaults.once} onChange={(next) => onChange({ once: !!next })} help={__("When off, the animation replays every time the block re-enters the viewport.", "wp-inview")} />

								{/* ── Move ── */}
								{isMove && (
									<>
										<ChipGroup label={__("Direction", "wp-inview")} options={DIRECTION_OPTIONS} value={String(v.direction || defaults.direction || "up")} onChange={(next) => onChange({ direction: next })} />
										<NumInput label={__("Distance", "wp-inview")} value={typeof v.distance === "number" ? v.distance : Number(defaults.distance)} onChange={(next) => onChange({ distance: next })} min={Number(distanceMeta.min)} max={Number(distanceMeta.max)} step={Number(distanceMeta.step)} unit="px" />
									</>
								)}

								{/* ── Zoom ── */}
								{isZoom && (
									<>
										<ChipGroup
											label={__("Zoom mode", "wp-inview")}
											options={ZOOM_MODE_OPTIONS}
											value={zoomModeValue}
											onChange={(next) => {
												const min = next === "out" ? 1.01 : 0.05;
												const max = next === "out" ? 3.0 : 0.99;
												// Default scale per direction; fall back to schema default
												const defScale = next === "out" ? Number(defaults.scaleFrom ?? 1.15) : Number(defaults.scaleFrom ?? 0.85);
												const current = Number.isFinite(scaleFromValue) ? scaleFromValue : defScale;
												onChange({ zoomMode: next, scaleFrom: Math.min(max, Math.max(min, current)) });
											}}
										/>
										<NumInput label={__("Scale from", "wp-inview")} value={Number.isFinite(scaleFromValue) ? scaleFromValue : Number(defaults.scaleFrom ?? 0.95)} onChange={(next) => onChange({ scaleFrom: next })} min={zoomScaleMin} max={zoomScaleMax} step={zoomScaleStep} />
										<ChipGroup label={__("Rubber", "wp-inview")} options={RUBBER_OPTIONS} value={rubberModeValue} onChange={(next) => onChange({ rubberMode: next, rubber: next !== "off" })} help={__("Adds a small overshoot at the end.", "wp-inview")} />
										{rubberModeValue === "custom" && (
											<NumInput
												label={__("Rubber amplitude", "wp-inview")}
												value={Number.isFinite(rubberAmpValue) ? rubberAmpValue : Number(defaults.rubberAmp ?? 0.035)}
												onChange={(next) => onChange({ rubberAmp: next })}
												min={Number(rubberAmpMeta?.min ?? 0)}
												max={Number(rubberAmpMeta?.max ?? 0.1)}
												step={Number(rubberAmpMeta?.step ?? 0.005)}
												help={__("Example: 3.5% = 0.035", "wp-inview")}
											/>
										)}
									</>
								)}

								{/* ── Blur ── */}
								{isBlur && <NumInput label={__("Blur from", "wp-inview")} value={Number.isFinite(blurFromValue) ? blurFromValue : Number(defaults.blurFrom ?? 10)} onChange={(next) => onChange({ blurFrom: next })} min={Number(blurMeta.min)} max={Number(blurMeta.max)} step={Number(blurMeta.step)} unit="px" />}

								{/* ── Mask ── */}
								{isMask && (
									<>
										<ChipGroup label={__("Direction", "wp-inview")} options={MASK_DIR_OPTIONS} value={String(v.maskDirection ?? defaults.maskDirection ?? "up")} onChange={(next) => onChange({ maskDirection: next })} />
										<NumInput label={__("Feather", "wp-inview")} value={typeof v.maskFeather === "number" ? v.maskFeather : Number(defaults.maskFeather ?? 24)} onChange={(next) => onChange({ maskFeather: next })} min={0} max={250} step={1} unit="px" />
										<NumInput label={__("Inset", "wp-inview")} value={typeof v.maskInset === "number" ? v.maskInset : Number(defaults.maskInset ?? 20)} onChange={(next) => onChange({ maskInset: next })} min={5} max={100} step={1} unit="%" />
									</>
								)}

								<Divider />

								{/* ── Timing ── */}
								<NumInput label={__("Opacity from", "wp-inview")} value={typeof v.opacityFrom === "number" ? v.opacityFrom : Number(defaults.opacityFrom)} onChange={(next) => onChange({ opacityFrom: next })} min={Number(opacityMeta.min)} max={Number(opacityMeta.max)} step={Number(opacityMeta.step)} />
								<NumInput label={__("Duration", "wp-inview")} value={typeof v.duration === "number" ? v.duration : Number(defaults.duration)} onChange={(next) => onChange({ duration: next })} min={Number(durationMeta.min)} max={Number(durationMeta.max)} step={Number(durationMeta.step)} unit="ms" />
								<NumInput label={__("Delay", "wp-inview")} value={typeof v.delay === "number" ? v.delay : Number(defaults.delay)} onChange={(next) => onChange({ delay: next })} min={Number(delayMeta.min)} max={Number(delayMeta.max)} step={Number(delayMeta.step)} unit="ms" />

								{/* ── Easing ── */}
								<ChipGroup
									label={__("Easing", "wp-inview")}
									options={easingChipOptions}
									value={easingMode}
									onChange={(k) => {
										if (k === "custom") {
											setEasingMode("custom");
											return;
										}
										const row = easingList.find((x) => x.key === k);
										if (!row) return;
										setEasingMode(k);
										onChange({ easing: String(row.value || "").trim() });
									}}
								/>
								{easingMode === "custom" && <TxtInput label={__("Custom easing", "wp-inview")} value={easingValue} onChange={(next) => onChange({ easing: next.trim() })} placeholder="cubic-bezier(0.22, 1, 0.36, 1)" help={__("CSS easing value or cubic-bezier()", "wp-inview")} />}

								<Divider />

								{/* ── Trigger ── */}
								<ChipGroup
									label={__("Trigger", "wp-inview")}
									options={triggerChipOptions}
									value={triggerMode}
									onChange={(k) => {
										if (k === "custom") {
											setTriggerMode("custom");
											return;
										}
										const row = triggerList.find((x) => x.key === k);
										if (!row) return;
										setTriggerMode(k);
										// Save triggerPreset key alongside threshold/rootMargin so the
										// runtime can resolve the named profile without recalculating.
										onChange({
											triggerPreset: k,
											threshold: Number(row.threshold),
											rootMargin: String(row.rootMargin || "").trim(),
										});
									}}
								/>
								{triggerMode === "custom" && (
									<>
										<NumInput label={__("Threshold", "wp-inview")} value={Number(thresholdValue)} onChange={(next) => onChange({ threshold: next, triggerPreset: "custom" })} min={Number(thresholdMeta.min)} max={Number(thresholdMeta.max)} step={Number(thresholdMeta.step)} />
										<TxtInput label={__("Root margin", "wp-inview")} value={rootMarginValue} onChange={(next) => onChange({ rootMargin: next.trim(), triggerPreset: "custom" })} placeholder="0px 0px -10% 0px" help={rootMarginHelp} />
									</>
								)}

								<Divider />

								{/* ── Restore defaults ── */}
								<button
									type="button"
									className="iv-restore-defaults"
									onClick={() => {
										const fresh = seedPresetMissingFromGlobals(preset, {});
										const cacheUpdate = withCacheUpdate(v, preset, {});
										onChange({ ...fresh, ...cacheUpdate });
									}}
								>
									{__("Reset to global settings", "wp-inview")}
								</button>
							</>
						)}
					</>
				)}
			</div>
		</div>
	);
}
