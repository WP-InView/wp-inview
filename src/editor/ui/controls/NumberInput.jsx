// src/editor/ui/controls/NumberInput.jsx
import { TextControl } from "@wordpress/components";

const parseNumber = (raw) => {
	const s = String(raw ?? "").trim();
	if (s === "") return undefined;
	const n = Number(s);
	return Number.isFinite(n) ? n : undefined;
};

export default function NumberInput({ value, onChange, min, max, step, ...rest }) {
	// Keep the input controlled. Empty string is allowed during typing.
	const v = value === undefined || value === null ? "" : String(value);

	return <TextControl {...rest} type="number" value={v} min={Number.isFinite(min) ? min : undefined} max={Number.isFinite(max) ? max : undefined} step={Number.isFinite(step) ? step : undefined} onChange={(next) => onChange?.(parseNumber(next))} />;
}
