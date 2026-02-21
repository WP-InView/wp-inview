import { createHigherOrderComponent } from "@wordpress/compose";
import { BlockControls, InspectorControls } from "@wordpress/block-editor";
import { Fragment, useState, useRef, useCallback, useEffect } from "@wordpress/element";
import { createPortal } from "react-dom";
import { ToolbarGroup, ToolbarButton, PanelBody } from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import AnimationPanel from "../panel/AnimationPanel";

// ─────────────────────────────────────────────────────────────────────────────
// Config
// ─────────────────────────────────────────────────────────────────────────────

const STORAGE_KEY = "wp-inview-panel-state";
const PANEL_MIN_WIDTH = 260;
const PANEL_MIN_HEIGHT = 200;
const PANEL_DEF_WIDTH = 300;
const PANEL_DEF_HEIGHT = 500;

function getPanelMode() {
	try {
		return window.WP_INVIEW_GLOBALS?.ui?.editorPanelMode === "sidebar" ? "sidebar" : "popup";
	} catch (_) {
		return "popup";
	}
}

function getShowListViewBadges() {
	try {
		// Default true — badges are on unless explicitly disabled in Settings.
		const val = window.WP_INVIEW_GLOBALS?.ui?.showListViewBadges;
		return val !== false;
	} catch (_) {
		return true;
	}
}

function defaultState() {
	const vw = window.innerWidth || 1200;
	const vh = window.innerHeight || 800;
	return {
		x: Math.max(16, vw - 280 - PANEL_DEF_WIDTH - 24),
		y: Math.max(16, Math.round((vh - PANEL_DEF_HEIGHT) / 2)),
		width: PANEL_DEF_WIDTH,
		height: PANEL_DEF_HEIGHT,
	};
}

function loadState() {
	try {
		const raw = localStorage.getItem(STORAGE_KEY);
		if (raw) {
			const s = JSON.parse(raw);
			if (typeof s.x === "number" && typeof s.y === "number") {
				const width = Math.max(PANEL_MIN_WIDTH, s.width || PANEL_DEF_WIDTH);
				const height = Math.max(PANEL_MIN_HEIGHT, s.height || PANEL_DEF_HEIGHT);
				return {
					x: Math.min(Math.max(8, s.x), window.innerWidth - width - 8),
					y: Math.min(Math.max(8, s.y), window.innerHeight - 60),
					width,
					height,
				};
			}
		}
	} catch (_) {}
	return defaultState();
}

function saveState(state) {
	try {
		localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
	} catch (_) {}
}

// ─────────────────────────────────────────────────────────────────────────────
// Icons
// ─────────────────────────────────────────────────────────────────────────────

const InViewIcon = () => (
	<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
		<circle cx="10" cy="10" r="7" stroke="currentColor" strokeWidth="1.5" />
		<path d="M7 10.5L10 7l3 3.5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
		<line x1="10" y1="7" x2="10" y2="13.5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" />
	</svg>
);

const GripIcon = () => (
	<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
		<circle cx="4" cy="4" r="1.2" fill="currentColor" />
		<circle cx="10" cy="4" r="1.2" fill="currentColor" />
		<circle cx="4" cy="7" r="1.2" fill="currentColor" />
		<circle cx="10" cy="7" r="1.2" fill="currentColor" />
		<circle cx="4" cy="10" r="1.2" fill="currentColor" />
		<circle cx="10" cy="10" r="1.2" fill="currentColor" />
	</svg>
);

const CloseIcon = () => (
	<svg width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true">
		<line x1="1.5" y1="1.5" x2="10.5" y2="10.5" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
		<line x1="10.5" y1="1.5" x2="1.5" y2="10.5" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
	</svg>
);

// ─────────────────────────────────────────────────────────────────────────────
// PRESET_LABEL — translated preset names used in header badge and canvas badge.
// Defined as a function so __() is called after wp.i18n is loaded (not at
// module parse time, which can precede script l10n injection in some setups).
// ─────────────────────────────────────────────────────────────────────────────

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

// ─────────────────────────────────────────────────────────────────────────────
// Mini toggle in the float header
// ─────────────────────────────────────────────────────────────────────────────

function HeaderToggle({ checked, onChange }) {
	return (
		<button
			type="button"
			role="switch"
			aria-checked={checked}
			className={"iv-header-toggle" + (checked ? " iv-header-toggle--on" : "")}
			onClick={(e) => {
				e.stopPropagation();
				onChange(!checked);
			}}
			onMouseDown={(e) => e.stopPropagation()}
			title={checked ? __("Disable animation", "wp-inview") : __("Enable animation", "wp-inview")}
		>
			<span className="iv-header-toggle__thumb" />
		</button>
	);
}

// ─────────────────────────────────────────────────────────────────────────────
// FloatingPanel
// ─────────────────────────────────────────────────────────────────────────────

function FloatingPanel({ blockName, value, onChange, onClose, enabled, preset }) {
	const [state, setState] = useState(() => loadState());
	const panelRef = useRef(null);
	// Keep a ref to current state so drag/resize closures don't go stale.
	const stateRef = useRef(state);
	const dragRef = useRef({ active: false });
	const resizeRef = useRef({ active: false });

	// Keep stateRef in sync
	useEffect(() => {
		stateRef.current = state;
	}, [state]);

	// Clamp on viewport resize
	useEffect(() => {
		function onResize() {
			setState((s) => ({
				...s,
				x: Math.min(Math.max(8, s.x), window.innerWidth - s.width - 8),
				y: Math.min(Math.max(8, s.y), window.innerHeight - 60),
			}));
		}
		window.addEventListener("resize", onResize);
		return () => window.removeEventListener("resize", onResize);
	}, []);

	// ── Drag ───────────────────────────────────────────────────────────────────
	// useCallback with stable [] deps — reads position from stateRef, not closure.
	const startDrag = useCallback((e) => {
		if (e.button !== 0) return;
		e.preventDefault();
		e.stopPropagation();

		const s0 = stateRef.current;
		const orig = { x: s0.x, y: s0.y, mx: e.clientX, my: e.clientY };
		dragRef.current.active = true;
		if (panelRef.current) panelRef.current.style.transition = "none";

		function onMove(ev) {
			if (!dragRef.current.active) return;
			setState((s) => ({
				...s,
				x: Math.min(Math.max(8, orig.x + ev.clientX - orig.mx), window.innerWidth - s.width - 8),
				y: Math.min(Math.max(8, orig.y + ev.clientY - orig.my), window.innerHeight - 60),
			}));
		}
		function onUp() {
			dragRef.current.active = false;
			if (panelRef.current) panelRef.current.style.transition = "";
			// Save to localStorage only once on mouseUp, not on every mousemove.
			saveState(stateRef.current);
			window.removeEventListener("mousemove", onMove);
			window.removeEventListener("mouseup", onUp);
		}
		window.addEventListener("mousemove", onMove);
		window.addEventListener("mouseup", onUp);
	}, []); // stable — reads current state via stateRef

	// ── Resize ─────────────────────────────────────────────────────────────────
	const startResize = useCallback((e, edge) => {
		if (e.button !== 0) return;
		e.preventDefault();
		e.stopPropagation();

		const s0 = stateRef.current;
		const orig = { ...s0, mx: e.clientX, my: e.clientY };
		resizeRef.current.active = true;
		if (panelRef.current) panelRef.current.style.transition = "none";

		function onMove(ev) {
			if (!resizeRef.current.active) return;
			const dx = ev.clientX - orig.mx;
			const dy = ev.clientY - orig.my;
			setState((s) => {
				let { x, y, width, height } = s;
				if (edge === "e" || edge === "se") width = Math.max(PANEL_MIN_WIDTH, orig.width + dx);
				if (edge === "w" || edge === "sw") {
					const nw = Math.max(PANEL_MIN_WIDTH, orig.width - dx);
					x = orig.x + (orig.width - nw);
					width = nw;
				}
				if (edge === "s" || edge === "se" || edge === "sw") height = Math.max(PANEL_MIN_HEIGHT, orig.height + dy);
				return { x, y, width, height };
			});
		}
		function onUp() {
			resizeRef.current.active = false;
			if (panelRef.current) panelRef.current.style.transition = "";
			saveState(stateRef.current);
			window.removeEventListener("mousemove", onMove);
			window.removeEventListener("mouseup", onUp);
		}
		window.addEventListener("mousemove", onMove);
		window.addEventListener("mouseup", onUp);
	}, []); // stable

	const presetLabel = getPresetLabel(preset);

	const panel = (
		<div ref={panelRef} className="wp-inview-float" style={{ left: state.x, top: state.y, width: state.width, height: state.height }} onClick={(e) => e.stopPropagation()}>
			{/* ── Handle ────────────────────────────────────────────────── */}
			<div className="wp-inview-float__handle" onMouseDown={startDrag}>
				<span className="wp-inview-float__grip" aria-hidden="true">
					<GripIcon />
				</span>
				<span className="wp-inview-float__title">WP InView</span>

				<HeaderToggle checked={enabled} onChange={(next) => onChange({ enabled: next })} />

				{enabled && (
					<span className="wp-inview-float__badge" aria-label={__("Active effect", "wp-inview")}>
						{presetLabel}
					</span>
				)}

				<button
					type="button"
					className="wp-inview-float__close"
					onMouseDown={(e) => e.stopPropagation()}
					onClick={(e) => {
						e.stopPropagation();
						onClose();
					}}
					aria-label={__("Close WP InView panel", "wp-inview")}
				>
					<CloseIcon />
				</button>
			</div>

			{/* ── Body ──────────────────────────────────────────────────── */}
			<div className="wp-inview-float__body">
				{enabled ? (
					<AnimationPanel blockName={blockName} value={value} onChange={onChange} hideEnableToggle />
				) : (
					<button type="button" className="iv-disabled-body" onClick={() => onChange({ enabled: true })}>
						<span className="iv-disabled-body__icon" aria-hidden="true">
							✦
						</span>
						<span className="iv-disabled-body__label">{__("Click to enable animation", "wp-inview")}</span>
					</button>
				)}
			</div>

			{/* ── Resize handles ────────────────────────────────────────── */}
			<div className="wp-inview-float__resize wp-inview-float__resize--e" onMouseDown={(e) => startResize(e, "e")} aria-hidden="true" />
			<div className="wp-inview-float__resize wp-inview-float__resize--w" onMouseDown={(e) => startResize(e, "w")} aria-hidden="true" />
			<div className="wp-inview-float__resize wp-inview-float__resize--s" onMouseDown={(e) => startResize(e, "s")} aria-hidden="true" />
			<div className="wp-inview-float__resize wp-inview-float__resize--se" onMouseDown={(e) => startResize(e, "se")} aria-hidden="true" />
			<div className="wp-inview-float__resize wp-inview-float__resize--sw" onMouseDown={(e) => startResize(e, "sw")} aria-hidden="true" />
		</div>
	);

	return createPortal(panel, document.body);
}

// ─────────────────────────────────────────────────────────────────────────────
// SidebarPanel
// ─────────────────────────────────────────────────────────────────────────────
// NOTE: InspectorControls is used intentionally here. The sidebar mode is an
// opt-in alternative to the floating popup (controlled via
// WP_INVIEW_GLOBALS.ui.editorPanelMode). If Kadence or another builder causes
// re-mount issues, users should switch to popup mode via plugin settings.
// ─────────────────────────────────────────────────────────────────────────────

function SidebarPanel({ blockName, value, onChange, enabled, preset }) {
	const presetLabel = getPresetLabel(preset);
	const title = enabled ? `WP InView — ${presetLabel}` : __("WP InView", "wp-inview");

	return (
		<InspectorControls>
			<div className="wp-inview-sidebar">
				<PanelBody title={title} initialOpen={enabled}>
					<AnimationPanel blockName={blockName} value={value} onChange={onChange} />
				</PanelBody>
			</div>
		</InspectorControls>
	);
}

// ─────────────────────────────────────────────────────────────────────────────
// HOC
// ─────────────────────────────────────────────────────────────────────────────

const withControls = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		const { name, attributes, setAttributes, isSelected, clientId } = props;

		const wpInView = attributes.wpInView || {};
		const enabled = !!wpInView.enabled;
		const preset = String(wpInView.preset || "move");
		const mode = getPanelMode();

		const [isOpen, setIsOpen] = useState(false);

		// Close panel when block loses selection.
		// Placed in useEffect to avoid a state update during render.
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

		useEffect(() => {
			// Try immediately — node usually exists by the time effects run.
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
		}, [clientId, enabled]);

		const showBadges = getShowListViewBadges();
		const canvasBadge =
			enabled && blockNode && showBadges
				? createPortal(
						<div className="wp-inview-canvas-badge" aria-hidden="true" data-preset={preset}>
							{presetLabel}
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
							<ToolbarButton label={__("WP InView — animation settings", "wp-inview")} showTooltip isActive={isOpen || enabled} className={"wp-inview-toolbar-btn" + (enabled ? " is-on" : "")} icon={<InViewIcon />} onClick={() => setIsOpen((v) => !v)} />
						</ToolbarGroup>
					</BlockControls>
				)}

				{/* Floating panel — popup mode */}
				{mode === "popup" && isSelected && isOpen && <FloatingPanel blockName={name} value={wpInView} enabled={enabled} preset={preset} onClose={() => setIsOpen(false)} onChange={handleChange} />}

				{/* Sidebar panel — sidebar mode */}
				{mode === "sidebar" && isSelected && <SidebarPanel blockName={name} value={wpInView} enabled={enabled} preset={preset} onChange={handleChange} />}
			</Fragment>
		);
	};
}, "withWPInViewControls");

export default withControls;
