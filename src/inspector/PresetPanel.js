import { PanelBody, SelectControl, ToggleControl } from "@wordpress/components";

export default function PresetPanel({ attributes, setAttributes }) {
	const { preset, useGlobal } = attributes;

	return (
		<PanelBody title="Animation preset" initialOpen>
			<SelectControl label="Preset" value={preset} options={[{ label: "Move", value: "move" }]} onChange={(value) => setAttributes({ preset: value })} />

			<ToggleControl label="Use global preset defaults" checked={useGlobal} onChange={(value) => setAttributes({ useGlobal: value })} />
		</PanelBody>
	);
}
