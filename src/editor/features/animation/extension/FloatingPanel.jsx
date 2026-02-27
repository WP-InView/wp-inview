import { useState, useRef, useCallback, useEffect } from "@wordpress/element";
import { createPortal } from "react-dom";
import { __ } from "@wordpress/i18n";
import AnimationPanel from "../panel/AnimationPanel";
import imgLogo from "../../../../../assets/img/inview_logo.svg";
// Panel position/size persistence

const STORAGE_KEY = "wp-inview-panel-state";
const PANEL_MIN_WIDTH = 260;
const PANEL_MIN_HEIGHT = 200;
const PANEL_DEF_WIDTH = 300;
const PANEL_DEF_HEIGHT = 500;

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

// Icons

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

// Mini toggle in the float header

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

// FloatingPanel

export function FloatingPanel({ blockName, value, onChange, onClose, enabled, preset, presetLabel, clientId }) {
	const [state, setState] = useState(() => loadState());
	const panelRef = useRef(null);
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

	// Drag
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
			saveState(stateRef.current);
			window.removeEventListener("mousemove", onMove);
			window.removeEventListener("mouseup", onUp);
		}
		window.addEventListener("mousemove", onMove);
		window.addEventListener("mouseup", onUp);
	}, []);

	// Resize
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
	}, []);

	const panel = (
		<div ref={panelRef} className="wp-inview-float" style={{ left: state.x, top: state.y, width: state.width, height: state.height }} onClick={(e) => e.stopPropagation()}>
			{/* ── Handle ── */}
			<div className="wp-inview-float__handle" onMouseDown={startDrag}>
				<span className="wp-inview-float__grip" aria-hidden="true">
					<GripIcon />
				</span>
				<span className="wp-inview-float__title">
					<img width={64} src={imgLogo} alt="WP InView" />
				</span>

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

			{/* ── Body ── */}
			<div className="wp-inview-float__body">
				{enabled ? (
					<AnimationPanel blockName={blockName} value={value} onChange={onChange} clientId={clientId} hideEnableToggle />
				) : (
					<button type="button" className="iv-disabled-body" onClick={() => onChange({ enabled: true })}>
						<span className="iv-disabled-body__icon" aria-hidden="true">
							✦
						</span>
						<span className="iv-disabled-body__label">{__("Click to enable animation", "wp-inview")}</span>
					</button>
				)}
			</div>

			{/* ── Resize handles ── */}
			<div className="wp-inview-float__resize wp-inview-float__resize--e" onMouseDown={(e) => startResize(e, "e")} aria-hidden="true" />
			<div className="wp-inview-float__resize wp-inview-float__resize--w" onMouseDown={(e) => startResize(e, "w")} aria-hidden="true" />
			<div className="wp-inview-float__resize wp-inview-float__resize--s" onMouseDown={(e) => startResize(e, "s")} aria-hidden="true" />
			<div className="wp-inview-float__resize wp-inview-float__resize--se" onMouseDown={(e) => startResize(e, "se")} aria-hidden="true" />
			<div className="wp-inview-float__resize wp-inview-float__resize--sw" onMouseDown={(e) => startResize(e, "sw")} aria-hidden="true" />
		</div>
	);

	return createPortal(panel, document.body);
}
