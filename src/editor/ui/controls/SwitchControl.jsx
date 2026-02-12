// src/editor/ui/controls/SwitchControl.jsx
import { ToggleControl } from "@wordpress/components";

export default function SwitchControl({ checked, onChange, ...rest }) {
	return <ToggleControl {...rest} checked={!!checked} onChange={onChange} />;
}
