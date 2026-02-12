// src/editor/ui/controls/TextControl.jsx
import { TextControl as WPTextControl } from "@wordpress/components";

export default function TextControl({ value, onChange, ...rest }) {
	return <WPTextControl {...rest} value={value ?? ""} onChange={onChange} />;
}
