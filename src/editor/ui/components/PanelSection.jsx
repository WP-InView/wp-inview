// src/editor/ui/components/PanelSection.jsx
export default function PanelSection({ title, children }) {
	return (
		<div className="wp-inview-panel-section">
			{title ? <div className="wp-inview-panel-section__title">{title}</div> : null}
			<div className="wp-inview-panel-section__body">{children}</div>
		</div>
	);
}
