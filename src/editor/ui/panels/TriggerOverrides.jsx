import { SelectControl, TextControl } from "@wordpress/components";
import { useMemo } from "@wordpress/element";

import NumberInput from "./NumberInput";
import { clampNumber, getFieldMeta, toKey } from "./animation-utils";

export default function TriggerOverrides({
	animUI,
	fieldsUI,

	triggerPresetValue,
	thresholdValue,
	rootMarginValue,

	thresholdMeta,

	onPatchOverrides,
}) {
	const triggerOptions = useMemo(() => {
		const list = Array.isArray(animUI?.triggers) ? animUI.triggers : [];
		return list.map((t) => ({ label: String(t.label || t.key), value: String(t.key) }));
	}, [animUI]);

	return (
		<>
			<SelectControl
				label={String(getFieldMeta(fieldsUI, "triggerPreset")?.label || "Trigger preset")}
				help={String(getFieldMeta(fieldsUI, "triggerPreset")?.help || "")}
				value={triggerPresetValue}
				options={triggerOptions}
				onChange={(next) => {
					const k = toKey(next, "natural");
					const list = Array.isArray(animUI?.triggers) ? animUI.triggers : [];
					const chosen = list.find((t) => String(t.key) === k);

					if (k !== "custom" && chosen) {
						onPatchOverrides({
							triggerPreset: k,
							threshold: Number(chosen.threshold),
							rootMargin: String(chosen.rootMargin || ""),
						});
						return;
					}

					onPatchOverrides({ triggerPreset: "custom" });
				}}
			/>

			{triggerPresetValue === "custom" && (
				<>
					<NumberInput
						label={String(getFieldMeta(fieldsUI, "threshold")?.label || "Trigger threshold")}
						help={String(getFieldMeta(fieldsUI, "threshold")?.help || "")}
						value={thresholdValue}
						meta={thresholdMeta}
						onChange={(n) => {
							if (n === undefined) return;
							onPatchOverrides({ threshold: clampNumber(n, Number(thresholdMeta.min), Number(thresholdMeta.max)) });
						}}
					/>

					<TextControl label={String(getFieldMeta(fieldsUI, "rootMargin")?.label || "Root margin")} help={String(getFieldMeta(fieldsUI, "rootMargin")?.help || "")} value={rootMarginValue} onChange={(next) => onPatchOverrides({ rootMargin: String(next || "").trim() })} />
				</>
			)}
		</>
	);
}
