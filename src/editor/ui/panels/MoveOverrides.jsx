import { SelectControl } from "@wordpress/components";
import { useMemo } from "@wordpress/element";

import NumberInput from "./NumberInput";
import { clampNumber, getAllowed, getFieldMeta, labelize, toKey } from "./animation-utils";

export default function MoveOverrides({ fieldsUI, directionValue, distanceValue, distanceMeta, onPatchOverrides }) {
	const directionOptions = useMemo(() => {
		const allowed = getAllowed(getFieldMeta(fieldsUI, "direction"), ["up", "down", "left", "right"]);
		return allowed.map((k) => ({ label: labelize(k), value: k }));
	}, [fieldsUI]);

	return (
		<>
			<SelectControl label={String(getFieldMeta(fieldsUI, "direction")?.label || "Direction")} help={String(getFieldMeta(fieldsUI, "direction")?.help || "")} value={directionValue} options={directionOptions} onChange={(next) => onPatchOverrides({ direction: toKey(next, "up") })} />

			<NumberInput
				label={String(getFieldMeta(fieldsUI, "distance")?.label || "Distance")}
				help={String(getFieldMeta(fieldsUI, "distance")?.help || "")}
				value={distanceValue}
				meta={distanceMeta}
				onChange={(n) => {
					if (n === undefined) return;
					onPatchOverrides({ distance: clampNumber(n, Number(distanceMeta.min), Number(distanceMeta.max)) });
				}}
			/>
		</>
	);
}
