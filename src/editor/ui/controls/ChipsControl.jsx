// src/editor/ui/controls/ChipsControl.jsx

import { Button } from "@wordpress/components";

export default function ChipsControl({ options, value, onChange }) {
	const list = Array.isArray(options) ? options : [];

	return (
		<div className="wp-inview-chips">
			{list.map((opt) => {
				const v = String(opt?.value ?? "");
				const label = String(opt?.label ?? v);
				const active = String(value) === v;

				return (
					<Button
						key={v}
						isSmall
						variant={active ? "primary" : "secondary"}
						onClick={() => {
							if (typeof onChange === "function") onChange(v);
						}}
					>
						{label}
					</Button>
				);
			})}
		</div>
	);
}
