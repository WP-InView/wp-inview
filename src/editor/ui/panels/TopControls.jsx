import { SelectControl, ToggleControl } from "@wordpress/components";
import { useMemo } from "@wordpress/element";

import { getPresetKeys, labelize, seedOverridesFromGlobals, toKey } from "./animation-utils";

export default function TopControls({ globals, enabled, preset, useGlobal, cascade, currentOverrides, onPatchTop, onSeedOverrides }) {
	const presetOptions = useMemo(() => getPresetKeys(globals).map((k) => ({ label: labelize(k), value: String(k) })), [globals]);

	return (
		<>
			<ToggleControl label="Enable animation" checked={enabled} onChange={(next) => onPatchTop({ enabled: !!next })} />

			{enabled && (
				<>
					<SelectControl label="Animation preset" value={preset} options={presetOptions} onChange={(next) => onPatchTop({ preset: toKey(next, "move") })} />

					<ToggleControl
						label="Use global settings"
						checked={useGlobal}
						onChange={(next) => {
							const use = !!next;

							if (use) {
								onPatchTop({ useGlobal: true });
								return;
							}

							const seed = globals ? seedOverridesFromGlobals(globals, preset, currentOverrides) : {};
							onPatchTop({ useGlobal: false });
							if (Object.keys(seed).length) onSeedOverrides(seed);
						}}
					/>

					<ToggleControl label="Cascade" checked={!!cascade} onChange={(next) => onPatchTop({ cascade: !!next })} help="Per-block toggle only. Cascade parameters remain global." />
				</>
			)}
		</>
	);
}
