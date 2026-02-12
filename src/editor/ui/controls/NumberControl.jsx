import { TextControl } from "@wordpress/components";
import { parseNumber } from "../../state/sanitizePatch";

export default function NumberInput({ label, help, value, meta, onChange }) {
	const min = Number.isFinite(meta?.min) ? Number(meta.min) : undefined;
	const max = Number.isFinite(meta?.max) ? Number(meta.max) : undefined;
	const step = Number.isFinite(meta?.step) ? Number(meta.step) : undefined;

	return <TextControl label={label} help={help} type="number" value={value ?? ""} min={min} max={max} step={step} onChange={(next) => onChange(parseNumber(next))} />;
}
