import { useEffect, useMemo, useState } from "@wordpress/element";
import { isObj, getAnimationUI, pickMeta, findEasingKeyFromValue, findTriggerKeyFromValue } from "./helpers";
import { getPresetGlobals } from "../../domain/presetValue";

export default function useAnimationPanelState(value) {
	const v = isObj(value) ? value : {};

	const enabled = !!v.enabled;
	const preset = String(v.preset || "move").trim() || "move";
	const useGlobal = v.useGlobal !== false;

	const isCustom = !useGlobal;
	const isMove = preset === "move";
	const isZoom = preset === "zoom";
	const isBlur = preset === "blur";
	const isMask = preset === "mask";
	const ui = getAnimationUI();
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
	const blurMeta = getField("blurFrom", { min: 0, max: 40, step: 1 });
	const rootMarginHelp = String(fields?.rootMargin?.help || 'IntersectionObserver rootMargin. Example "0px 0px -10% 0px".');

	const defaults = useMemo(() => getPresetGlobals(preset), [preset]);
	const blurFromValue = Number(typeof v.blurFrom === "number" ? v.blurFrom : defaults.blurFrom);

	const zoomModeValue = String(v.zoomMode ?? defaults.zoomMode ?? "in").trim() || "in";

	// rubberMode: new select-based control (off|soft|medium|hard|custom)
	// Falls back to legacy `rubber` bool: true → "soft", false → "off"
	const rubberModeValue = (() => {
		const fromBlock = v.rubberMode;
		const fromGlobals = defaults.rubberMode;
		const legacyBlock = v.rubber;
		const legacyGlobal = defaults.rubber;

		if (typeof fromBlock === "string" && fromBlock !== "") return fromBlock;
		if (typeof fromGlobals === "string" && fromGlobals !== "") return fromGlobals;
		// Legacy bool → mode string
		if (typeof legacyBlock === "boolean") return legacyBlock ? "soft" : "off";
		if (typeof legacyGlobal === "boolean") return legacyGlobal ? "soft" : "off";
		return "off";
	})();

	// Legacy `rubber` bool — kept for backwards compat (runtime + PHP both read it)
	const rubberValue = rubberModeValue !== "off";

	const rubberAmpValue = Number(v.rubberAmp ?? defaults.rubberAmp ?? 0.035);

	const rubberModeMeta = getField("rubberMode", {
		allowed: ["off", "soft", "medium", "hard", "custom"],
	});
	const rubberAmpMeta = getField("rubberAmp", { min: 0, max: 0.1, step: 0.005, placeholder: "0.035" });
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

	// Only sync mode from value when the user is NOT already in custom mode.
	// If the user is typing in a custom input and happens to match a preset value,
	// we must NOT auto-switch them to the preset chip — it would hide the input
	// mid-edit. Mode can only change to a preset by explicit chip click (setEasingMode /
	// setTriggerMode called from the chip onChange handler in AnimationPanel).
	useEffect(() => {
		setEasingMode((prev) => (prev === "custom" ? "custom" : initialEasingMode));
	}, [initialEasingMode]);

	useEffect(() => {
		setTriggerMode((prev) => (prev === "custom" ? "custom" : initialTriggerMode));
	}, [initialTriggerMode]);

	return {
		v,

		enabled,
		preset,
		useGlobal,
		isCustom,
		isMove,
		isZoom,
		isBlur,
		isMask,

		ui,
		fields,
		easingList,
		triggerList,

		durationMeta,
		delayMeta,
		distanceMeta,
		opacityMeta,
		thresholdMeta,
		blurMeta,
		rootMarginHelp,
		blurFromValue,
		defaults,

		zoomModeValue,
		rubberValue,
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
	};
}
