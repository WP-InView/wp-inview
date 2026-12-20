import { createHigherOrderComponent } from "@wordpress/compose";
import { BlockControls, InspectorControls } from "@wordpress/block-editor";
import { Fragment, useState, useCallback, useEffect } from "@wordpress/element";
import { createPortal } from "react-dom";
import { ToolbarGroup, ToolbarButton, PanelBody } from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import AnimationPanel from "../panel/AnimationPanel";
import { FloatingPanel } from "./FloatingPanel";
import iconUrl from "../../../../../assets/img/icons/plugin-icon.svg";

// Globals helpers

function getPanelMode() {
	try {
		return window.WP_INVIEW_GLOBALS?.ui?.editorPanelMode === "sidebar" ? "sidebar" : "popup";
	} catch (_) {
		return "popup";
	}
}

function getShowListViewBadges() {
	try {
		const val = window.WP_INVIEW_GLOBALS?.ui?.showListViewBadges;
		return val !== false;
	} catch (_) {
		return true;
	}
}

// PRESET_LABEL — translated preset names used in header badge and canvas badge.
// Defined as a function so __() is called after wp.i18n is loaded (not at
// module parse time, which can precede script l10n injection in some setups).

function getPresetLabel(preset) {
	const MAP = {
		move: __("Move", "wp-inview"),
		fade: __("Fade", "wp-inview"),
		zoom: __("Zoom", "wp-inview"),
		blur: __("Blur", "wp-inview"),
		mask: __("Mask", "wp-inview"),
	};
	return MAP[preset] ?? preset;
}

// Toolbar icon

const InViewIcon = ({ enabled = false }) => (
	<span
		style={{
			display: "inline-flex",
			alignItems: "center",
			justifyContent: "center",
			width: 36,
			height: 36,
			borderRadius: "50%",
			background: enabled ? "#D7F0E1" : "transparent",
			transition: "background 0.2s ease",
		}}
	>
		<img
			src={iconUrl}
			width="20"
			height="20"
			alt=""
			aria-hidden="true"
			style={{
				transition: "transform 0.2s ease",
				transform: enabled ? "scale(0.85)" : undefined,
			}}
		/>
	</span>
);

// SidebarPanel
// NOTE: InspectorControls is used intentionally here. The sidebar mode is an
// opt-in alternative to the floating popup (controlled via
// WP_INVIEW_GLOBALS.ui.editorPanelMode). If Kadence or another builder causes
// re-mount issues, users should switch to popup mode via plugin settings.

function SidebarPanel({ blockName, value, onChange, enabled, preset, clientId }) {
	const presetLabel = getPresetLabel(preset);
	const title = enabled ? `WP InView — ${presetLabel}` : __("WP InView", "wp-inview");

	return (
		<InspectorControls>
			<div className="wp-inview-sidebar">
				<PanelBody title={title} initialOpen={enabled}>
					<AnimationPanel blockName={blockName} value={value} onChange={onChange} clientId={clientId} />
				</PanelBody>
			</div>
		</InspectorControls>
	);
}

// HOC

const withControls = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		const { name, attributes, setAttributes, isSelected, clientId } = props;

		const wpInView = attributes.wpInView || {};
		const enabled = !!wpInView.enabled;
		const preset = String(wpInView.preset || "move");
		const cascade = !!wpInView.cascade;
		const mode = getPanelMode();

		const [isOpen, setIsOpen] = useState(false);

		// Close panel when block loses selection.
		useEffect(() => {
			if (!isSelected && isOpen) setIsOpen(false);
		}, [isSelected, isOpen]);

		const applyChange = useCallback(
			(patch, removeKeys = []) => {
				const next = { ...wpInView, ...(patch || {}) };
				for (const k of removeKeys) delete next[k];
				setAttributes({ wpInView: next });
			},
			[wpInView, setAttributes],
		);

		const handleChange = useCallback(
			(patch, meta) => {
				const removeKeys = Array.isArray(meta?.removeKeys) ? meta.removeKeys : [];
				applyChange(patch, removeKeys);
			},
			[applyChange],
		);

		// Canvas badge — portalled real DOM node inside the block element.
		// We cannot use ::after because Gutenberg already uses [data-block]::after
		// for the selection outline (top:0 left:0 right:0 bottom:0). Injecting our
		// own ::after via <style> causes the two rules to merge in the cascade,
		// making the background fill the entire block (the "dark overlay" bug).
		// A real child element portalled into the block node has no such conflict.
		const presetLabel = getPresetLabel(preset);
		const [blockNode, setBlockNode] = useState(null);
		const showBadges = getShowListViewBadges();
		const wantsBadge = enabled && showBadges;

		useEffect(() => {
			// The badge renders only for enabled blocks with badges on: do not
			// look for the node (or keep a MutationObserver on the whole body)
			// for every other block in the editor.
			if (!wantsBadge) return;

			const node = document.querySelector(`[data-block="${clientId}"]`);
			if (node) {
				setBlockNode(node);
				return;
			}

			// Fallback: observe DOM until the block node appears (e.g. first editor load).
			const observer = new MutationObserver(() => {
				const n = document.querySelector(`[data-block="${clientId}"]`);
				if (n) {
					setBlockNode(n);
					observer.disconnect();
				}
			});
			observer.observe(document.body, { childList: true, subtree: true });
			return () => observer.disconnect();
		}, [clientId, wantsBadge]);

		const canvasBadge =
			enabled && blockNode && showBadges
				? createPortal(
						<div className="wp-inview-canvas-badge" aria-hidden="true" data-preset={preset}>
							{presetLabel}
							{cascade ? " ≋" : ""}
						</div>,
						blockNode,
				  )
				: null;

		return (
			<Fragment>
				{canvasBadge}
				<BlockEdit {...props} />

				{/* Toolbar button — popup mode only */}
				{mode === "popup" && isSelected && (
					<BlockControls group="other">
						<ToolbarGroup>
							<ToolbarButton label={__("WP InView — animation settings", "wp-inview")} showTooltip isActive={isOpen || enabled} className={"wp-inview-toolbar-btn" + (enabled ? " is-on" : "")} icon={<InViewIcon enabled={enabled} />} onClick={() => setIsOpen((v) => !v)} />
						</ToolbarGroup>
					</BlockControls>
				)}

				{/* Floating panel — popup mode */}
				{mode === "popup" && isSelected && isOpen && <FloatingPanel blockName={name} value={wpInView} enabled={enabled} preset={preset} presetLabel={presetLabel} onClose={() => setIsOpen(false)} onChange={handleChange} clientId={clientId} />}

				{/* Sidebar panel — sidebar mode */}
				{mode === "sidebar" && isSelected && <SidebarPanel blockName={name} value={wpInView} enabled={enabled} preset={preset} onChange={handleChange} clientId={clientId} />}
			</Fragment>
		);
	};
}, "withWPInViewControls");

export default withControls;
