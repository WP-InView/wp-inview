// src/editor/ui/controls/RangeControl.jsx

import { RangeControl as WPRangeControl } from "@wordpress/components";

export default function RangeControl({ label, help, value, min, max, step, onChange }) {
	return (
		<WPRangeControl
			label={label}
			help={help}
			value={typeof value === "number" ? value : 0}
			min={Number.isFinite(min) ? min : undefined}
			max={Number.isFinite(max) ? max : undefined}
			step={Number.isFinite(step) ? step : undefined}
			onChange={(next) => {
				if (typeof onChange === "function") onChange(next);
			}}
		/>
	);
}
