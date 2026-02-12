import { SelectControl, TextControl, __experimentalDivider as Divider } from "@wordpress/components";
import { useMemo } from "@wordpress/element";

import NumberInput from "./NumberInput";
import { clampNumber, getFieldMeta, parseNumber, toKey } from "./animation-utils";

export default function CommonOverrides({
	animUI,
	fieldsUI,

	opacityMeta,
	opacityFromValue,

	durationMeta,
	durationValue,

	delayMeta,
	delayValue,

	easingValue,

	onPatchOverrides,
}) {
	const opacityChipOptions = useMemo(() => {
		const chips = getFieldMeta(fieldsUI, "opacityFrom")?.chips;
		const arr = Array.isArray(chips) ? chips : [];
		const hasCustom = arr.some((c) => String(c?.value) === "custom");
		const normalized = hasCustom ? arr : [...arr, { label: "Custom", value: "custom" }];
		return normalized.map((c) => ({ label: String(c.label || c.value), value: String(c.value) }));
	}, [fieldsUI]);

	const opacitySelectValue = useMemo(() => {
		const candidates = opacityChipOptions
			.map((o) => o.value)
			.filter((x) => x !== "custom")
			.map((x) => Number(x))
			.filter((n) => Number.isFinite(n));

		const match = candidates.find((n) => n === opacityFromValue);
		return match !== undefined ? String(match) : "custom";
	}, [opacityChipOptions, opacityFromValue]);

	const easingOptions = useMemo(() => {
		const list = Array.isArray(animUI?.easing) ? animUI.easing : [];
		return list.map((e) => ({
			label: String(e.label || e.key),
			value: String(e.key),
			_easingValue: String(e.value || ""),
			_type: String(e.type || ""),
		}));
	}, [animUI]);

	const easingSelectValue = useMemo(() => {
		const preset = easingOptions.find((o) => o._type === "preset" && o._easingValue === easingValue);
		if (preset) return preset.value;
		const hasCustom = easingOptions.some((o) => o._type === "custom" || o.value === "custom");
		return hasCustom ? "custom" : easingOptions[0]?.value || "custom";
	}, [easingOptions, easingValue]);

	return (
		<>
			<Divider />

			<SelectControl
				label={String(getFieldMeta(fieldsUI, "opacityFrom")?.label || "Opacity from")}
				help={String(getFieldMeta(fieldsUI, "opacityFrom")?.help || "")}
				value={opacitySelectValue}
				options={opacityChipOptions}
				onChange={(next) => {
					const k = toKey(next, "custom");
					if (k === "custom") return;
					const n = parseNumber(k);
					if (n === undefined) return;
					onPatchOverrides({ opacityFrom: clampNumber(n, Number(opacityMeta.min), Number(opacityMeta.max)) });
				}}
			/>

			{opacitySelectValue === "custom" && (
				<NumberInput
					label="Opacity value"
					help="Enter a number between 0 and 1."
					value={opacityFromValue}
					meta={opacityMeta}
					onChange={(n) => {
						if (n === undefined) return;
						onPatchOverrides({ opacityFrom: clampNumber(n, Number(opacityMeta.min), Number(opacityMeta.max)) });
					}}
				/>
			)}

			<NumberInput
				label={String(getFieldMeta(fieldsUI, "duration")?.label || "Duration")}
				help={String(getFieldMeta(fieldsUI, "duration")?.help || "")}
				value={durationValue}
				meta={durationMeta}
				onChange={(n) => {
					if (n === undefined) return;
					onPatchOverrides({ duration: clampNumber(n, Number(durationMeta.min), Number(durationMeta.max)) });
				}}
			/>

			<NumberInput
				label={String(getFieldMeta(fieldsUI, "delay")?.label || "Delay")}
				help={String(getFieldMeta(fieldsUI, "delay")?.help || "")}
				value={delayValue}
				meta={delayMeta}
				onChange={(n) => {
					if (n === undefined) return;
					onPatchOverrides({ delay: clampNumber(n, Number(delayMeta.min), Number(delayMeta.max)) });
				}}
			/>

			<SelectControl
				label={String(getFieldMeta(fieldsUI, "easing")?.label || "Easing")}
				help={String(getFieldMeta(fieldsUI, "easing")?.help || "")}
				value={easingSelectValue}
				options={easingOptions.map((o) => ({ label: o.label, value: o.value }))}
				onChange={(next) => {
					const k = toKey(next, "custom");
					const opt = easingOptions.find((o) => o.value === k);
					if (!opt) return;

					if (opt._type === "preset") {
						onPatchOverrides({ easing: opt._easingValue });
					} else {
						onPatchOverrides({ easing: easingValue || opt._easingValue || "" });
					}
				}}
			/>

			{easingSelectValue === "custom" && <TextControl label="Custom easing" help="CSS easing function, for example cubic-bezier(0.22, 1, 0.36, 1)." value={easingValue} onChange={(next) => onPatchOverrides({ easing: String(next || "").trim() })} />}
		</>
	);
}
