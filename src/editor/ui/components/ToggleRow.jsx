import { ToggleControl } from "@wordpress/components";

/**
 * Small reusable UI row for on/off settings.
 * Keeps spacing and label style consistent across panels.
 */
export default function ToggleRow({ label, checked, onChange, help }) {
	return (
		<div className="wp-inview__toggle-row">
			<ToggleControl label={label} checked={checked} onChange={onChange} help={help} />
		</div>
	);
}
