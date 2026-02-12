// src/editor/ui/controls/SelectControl.jsx
import { SelectControl as WPSelectControl } from "@wordpress/components";

export default function SelectControl(props) {
	// WP SelectControl expects options as array. Never pass undefined.
	const options = Array.isArray(props?.options) ? props.options : [];
	return <WPSelectControl {...props} options={options} />;
}
