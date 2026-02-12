import { SelectControl } from "@wordpress/components";
import { useMemo } from "@wordpress/element";

import NumberInput from "./NumberInput";
import { clampNumber, getAllowed, getFieldMeta, getModeRange, toKey } from "./animation-utils";

export default function ZoomOverrides({ fieldsUI, zoomModeValue, scaleFromValue, scaleMeta, rubberModeValue, rubberAmpValue, rubberAmpMeta, onPatchOverrides }) {
	const zoomModeOptions = useMemo(() => {
		const allowed = getAllowed(getFieldMeta(fieldsUI, "zoomMode"), ["in", "out"]);
		return allowed.map((k) => ({ label: k === "in" ? "Zoom in" : "Zoom out", value: k }));
	}, [fieldsUI]);

	const rubberModeAllowed = getAllowed(getFieldMeta(fieldsUI, "rubberMode"), ["off", "soft", "medium", "hard", "custom"]);
	const rubberModeOptions = useMemo(() => rubberModeAllowed.map((k) => ({ label: k === "custom" ? "Custom" : k, value: k })), [rubberModeAllowed]);

	// mode-dependent min/max for scaleFrom
	const modeRange = getModeRange(fieldsUI, "scaleFrom", zoomModeValue, {
		min: Number.isFinite(scaleMeta?.min) ? Number(scaleMeta.min) : undefined,
		max: Number.isFinite(scaleMeta?.max) ? Number(scaleMeta.max) : undefined,
	});

	const scaleMetaForMode = {
		...scaleMeta,
		min: modeRange.min,
		max: modeRange.max,
	};

	return (
		<>
			<SelectControl label={String(getFieldMeta(fieldsUI, "zoomMode")?.label || "Zoom mode")} help={String(getFieldMeta(fieldsUI, "zoomMode")?.help || "")} value={zoomModeValue} options={zoomModeOptions} onChange={(next) => onPatchOverrides({ zoomMode: toKey(next, "in") })} />

			<NumberInput
				label={String(getFieldMeta(fieldsUI, "scaleFrom")?.label || "Scale start")}
				help={String(getFieldMeta(fieldsUI, "scaleFrom")?.help || "")}
				value={scaleFromValue}
				meta={scaleMetaForMode}
				onChange={(n) => {
					if (n === undefined) return;
					onPatchOverrides({ scaleFrom: clampNumber(n, Number(scaleMetaForMode.min), Number(scaleMetaForMode.max)) });
				}}
			/>

			<SelectControl label={String(getFieldMeta(fieldsUI, "rubberMode")?.label || "Rubber")} help={String(getFieldMeta(fieldsUI, "rubberMode")?.help || "")} value={rubberModeValue} options={rubberModeOptions} onChange={(next) => onPatchOverrides({ rubberMode: toKey(next, "off") })} />

			{rubberModeValue === "custom" && (
				<NumberInput
					label={String(getFieldMeta(fieldsUI, "rubberAmp")?.label || "Rubber amplitude")}
					help={String(getFieldMeta(fieldsUI, "rubberAmp")?.help || "")}
					value={rubberAmpValue}
					meta={rubberAmpMeta}
					onChange={(n) => {
						if (n === undefined) return;
						onPatchOverrides({ rubberAmp: clampNumber(n, Number(rubberAmpMeta.min), Number(rubberAmpMeta.max)) });
					}}
				/>
			)}
		</>
	);
}
