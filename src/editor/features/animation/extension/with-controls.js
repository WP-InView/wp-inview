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
const PANEL_DEFAULT_WIDTH = 300;
const PANEL_DEFAULT_HEIGHT = 500;

function getPanelMode() {
	try {
		return window.WP_INVIEW_GLOBALS?.ui?.editorPanelMode === "sidebar" ? "sidebar" : "popup";
	} catch (_) {
		return "popup";
	}
}

function defaultState() {
	const vw = window.innerWidth || 1200;
	const vh = window.innerHeight || 800;
	return {
		x: Math.max(16, vw - 280 - PANEL_DEFAULT_WIDTH - 24),
		y: Math.max(16, Math.round((vh - PANEL_DEFAULT_HEIGHT) / 2)),
		width: PANEL_DEFAULT_WIDTH,
		height: PANEL_DEFAULT_HEIGHT,
	};
}

function loadState() {
	try {
		const raw = localStorage.getItem(STORAGE_KEY);
		if (raw) {
			const s = JSON.parse(raw);
			if (typeof s.x === "number" && typeof s.y === "number") {
				const width = Math.max(PANEL_MIN_WIDTH, s.width || PANEL_DEFAULT_WIDTH);
				const height = Math.max(PANEL_MIN_HEIGHT, s.height || PANEL_DEFAULT_HEIGHT);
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
//<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
//	<circle cx="10" cy="10" r="7" stroke="currentColor" strokeWidth="1.5" />
//	<path d="M7 10.5L10 7l3 3.5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
//	<line x1="10" y1="7" x2="10" y2="13.5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" />
//</svg>
const InViewIcon = () => <>inView</>;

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

const PRESET_LABEL = {
	move: "Move",
	fade: "Fade",
	zoom: "Zoom",
	blur: "Blur",
	mask: "Mask",
};

// ─────────────────────────────────────────────────────────────────────────────
// Mini toggle — used in the float header (not WP ToggleControl)
// ─────────────────────────────────────────────────────────────────────────────

function HeaderToggle({ checked, onChange, id }) {
	return (
		<button
			role="switch"
			aria-checked={checked}
			id={id}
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
	const dragRef = useRef({ active: false });
	const resizeRef = useRef({ active: false });

	useEffect(() => {
		saveState(state);
	}, [state]);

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

	// Drag
	const startDrag = useCallback(
		(e) => {
			if (e.button !== 0) return;
			e.preventDefault();
			e.stopPropagation();
			const orig = { x: state.x, y: state.y, mx: e.clientX, my: e.clientY };
			dragRef.current.active = true;
			if (panelRef.current) panelRef.current.style.transition = "none";

			const onMove = (ev) => {
				if (!dragRef.current.active) return;
				setState((s) => ({
					...s,
					x: Math.min(Math.max(8, orig.x + ev.clientX - orig.mx), window.innerWidth - s.width - 8),
					y: Math.min(Math.max(8, orig.y + ev.clientY - orig.my), window.innerHeight - 60),
				}));
			};
			const onUp = () => {
				dragRef.current.active = false;
				if (panelRef.current) panelRef.current.style.transition = "";
				window.removeEventListener("mousemove", onMove);
				window.removeEventListener("mouseup", onUp);
			};
			window.addEventListener("mousemove", onMove);
			window.addEventListener("mouseup", onUp);
		},
		[state.x, state.y],
	);

	// Resize
	const startResize = useCallback(
		(e, edge) => {
			if (e.button !== 0) return;
			e.preventDefault();
			e.stopPropagation();
			const orig = { ...state, mx: e.clientX, my: e.clientY };
			resizeRef.current.active = true;
			if (panelRef.current) panelRef.current.style.transition = "none";

			const onMove = (ev) => {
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
			};
			const onUp = () => {
				resizeRef.current.active = false;
				if (panelRef.current) panelRef.current.style.transition = "";
				window.removeEventListener("mousemove", onMove);
				window.removeEventListener("mouseup", onUp);
			};
			window.addEventListener("mousemove", onMove);
			window.addEventListener("mouseup", onUp);
		},
		[state],
	);

	const panel = (
		<div ref={panelRef} className="wp-inview-float" style={{ left: state.x, top: state.y, width: state.width, height: state.height }} onClick={(e) => e.stopPropagation()}>
			{/* ── Handle ─────────────────────────────────────────────────── */}
			<div className="wp-inview-float__handle" onMouseDown={startDrag}>
				<span className="wp-inview-float__grip">
					<GripIcon />
				</span>
				<span className="wp-inview-float__title">WP InView</span>

				{/* Enable/disable toggle IN the header */}
				<HeaderToggle id="iv-enable-toggle" checked={enabled} onChange={(next) => onChange({ enabled: next })} />

				{/* Preset badge — only when enabled */}
				{enabled && <span className="wp-inview-float__badge">{PRESET_LABEL[preset] || preset}</span>}

				<button
					className="wp-inview-float__close"
					onMouseDown={(e) => e.stopPropagation()}
					onClick={(e) => {
						e.stopPropagation();
						onClose();
					}}
					aria-label={__("Close panel", "wp-inview")}
				>
					<CloseIcon />
				</button>
			</div>

			{/* ── Body ───────────────────────────────────────────────────── */}
			<div className="wp-inview-float__body">
				{enabled ? (
					<AnimationPanel blockName={blockName} value={value} onChange={onChange} hideEnableToggle />
				) : (
					/* Disabled state — click anywhere to enable */
					<button className="iv-disabled-body" onClick={() => onChange({ enabled: true })}>
						<span className="iv-disabled-body__icon">✦</span>
						<span className="iv-disabled-body__label">{__("Click to enable animation", "wp-inview")}</span>
					</button>
				)}
			</div>

			{/* ── Resize handles ─────────────────────────────────────────── */}
			<div className="wp-inview-float__resize wp-inview-float__resize--e" onMouseDown={(e) => startResize(e, "e")} />
			<div className="wp-inview-float__resize wp-inview-float__resize--w" onMouseDown={(e) => startResize(e, "w")} />
			<div className="wp-inview-float__resize wp-inview-float__resize--s" onMouseDown={(e) => startResize(e, "s")} />
			<div className="wp-inview-float__resize wp-inview-float__resize--se" onMouseDown={(e) => startResize(e, "se")} />
			<div className="wp-inview-float__resize wp-inview-float__resize--sw" onMouseDown={(e) => startResize(e, "sw")} />
		</div>
	);

	return createPortal(panel, document.body);
}

// ─────────────────────────────────────────────────────────────────────────────
// SidebarPanel
// ─────────────────────────────────────────────────────────────────────────────

function SidebarPanel({ blockName, value, onChange, enabled, preset }) {
	const title = enabled ? `WP InView — ${PRESET_LABEL[preset] || preset}` : __("WP InView", "wp-inview");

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
		if (!isSelected && isOpen) setIsOpen(false);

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

		// Canvas badge
		const badgeText = (PRESET_LABEL[preset] || "Animate").replace(/"/g, "'");
		const badgeStyle = enabled
			? `[data-block="${clientId}"]::after {
				content: "${badgeText}";
				position: absolute; bottom: 6px; right: 6px;
				padding: 2px 8px; border-radius: 3px;
				font-size: 10px; font-family: -apple-system, sans-serif;
				font-weight: 600; line-height: 1.6;
				color: #fff; background: #1a1a1a; opacity: .72;
				pointer-events: none; z-index: 10;
			}`
			: "";

		return (
			<Fragment>
				{enabled && <style>{badgeStyle}</style>}
				<BlockEdit {...props} />

				{mode === "popup" && isSelected && (
					<BlockControls group="other">
						<ToolbarGroup>
							<ToolbarButton label={__("WP InView — animation settings", "wp-inview")} showTooltip isActive={isOpen || enabled} className={"wp-inview-toolbar-btn" + (enabled ? " is-on" : "")} icon={<InViewIcon />} onClick={() => setIsOpen((v) => !v)} />
						</ToolbarGroup>
					</BlockControls>
				)}

				{mode === "popup" && isSelected && isOpen && <FloatingPanel blockName={name} value={wpInView} enabled={enabled} preset={preset} onClose={() => setIsOpen(false)} onChange={handleChange} />}

				{mode === "sidebar" && isSelected && <SidebarPanel blockName={name} value={wpInView} enabled={enabled} preset={preset} onChange={handleChange} />}
			</Fragment>
		);
	};
}, "withWPInViewControls");

export default withControls;
